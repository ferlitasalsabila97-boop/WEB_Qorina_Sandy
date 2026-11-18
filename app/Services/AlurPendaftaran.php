<?php

namespace App\Services;

use App\Enums\JenisPembayaran;
use App\Enums\JenisDokumen;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPendaftaran;
use App\Models\DokumenPersyaratan;
use App\Models\DrafPendaftaran;
use App\Models\KelompokUsia;
use App\Models\OrangTua;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Pengaturan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Satu sumber kebenaran untuk alur pendaftaran orang tua.
 * Tahap: 1 bayar formulir, 2 isi formulir, 3 status, 4 uang pangkal.
 */
class AlurPendaftaran
{
    public function tahunAjaran(): string
    {
        return (string) Pengaturan::get('tahun_ajaran_aktif', '2026/2027');
    }

    public function pendaftaranDibuka(): bool
    {
        return Pengaturan::boolean('pendaftaran_dibuka', true);
    }

    /** Pendaftaran terbaru milik orang tua pada tahun ajaran aktif. */
    public function pendaftaranAktif(User $user): ?Pendaftaran
    {
        $ortu = $user->orangTua;

        if (! $ortu) {
            return null;
        }

        return Pendaftaran::with(['siswa', 'kelompok', 'pembayaran', 'dokumen', 'keluarga', 'catatanPerbaikan'])
            ->whereIn('id_siswa', $ortu->siswa()->select('id_siswa'))
            ->where('tahun_ajaran', $this->tahunAjaran())
            ->latest('id_pendaftaran')
            ->first();
    }

    public function orangTua(User $user): OrangTua
    {
        return $user->orangTua()->firstOrCreate(
            ['id_user' => $user->id_user],
            ['nama_ibu' => $user->nama, 'telp' => $user->no_whatsapp]
        );
    }

    /**
     * Mulai pendaftaran baru. Anak (siswa) dibuat sebagai wadah sementara
     * dan dilengkapi pada langkah 1 formulir.
     */
    public function mulai(User $user, ?int $idKelompok = null): Pendaftaran
    {
        return DB::transaction(function () use ($user, $idKelompok) {
            $ortu = $this->orangTua($user);

            $siswa = Siswa::create([
                'id_ortu' => $ortu->id_ortu,
                'nama' => 'Calon Murid',
            ]);

            $kelompok = $idKelompok
                ? KelompokUsia::find($idKelompok)
                : KelompokUsia::orderBy('urutan')->first();

            return Pendaftaran::create([
                'nomor_registrasi' => $this->nomorRegistrasiBaru(),
                'id_siswa' => $siswa->id_siswa,
                'id_kelompok' => $kelompok?->id_kelompok,
                'tahun_ajaran' => $this->tahunAjaran(),
                'jenis' => 'baru',
                'status' => StatusPendaftaran::MenungguPembayaranFormulir,
            ]);
        });
    }

    public function nomorRegistrasiBaru(): string
    {
        $tahun = now()->year;
        $urut = (int) Pendaftaran::where('nomor_registrasi', 'like', "REG-{$tahun}-%")->count() + 1;

        do {
            $nomor = sprintf('REG-%d-%04d', $tahun, $urut++);
        } while (Pendaftaran::where('nomor_registrasi', $nomor)->exists());

        return $nomor;
    }

    public function pembayaranFormulir(Pendaftaran $pendaftaran): ?Pembayaran
    {
        return $pendaftaran->pembayaran()
            ->where('jenis', JenisPembayaran::Formulir)
            ->latest('id_bayar')
            ->first();
    }

    public function formulirTerbuka(Pendaftaran $pendaftaran): bool
    {
        $bayar = $this->pembayaranFormulir($pendaftaran);

        return $bayar !== null && $bayar->status === StatusPembayaran::Terverifikasi;
    }

    public function perluPerbaikan(Pendaftaran $pendaftaran): bool
    {
        return $pendaftaran->status === StatusPendaftaran::PerluPerbaikan;
    }

    public function sudahDikirim(Pendaftaran $pendaftaran): bool
    {
        return $pendaftaran->dikirim_pada !== null;
    }

    public function dokumenLengkap(Pendaftaran $pendaftaran): bool
    {
        return $pendaftaran->dokumen()
            ->whereIn('jenis_dokumen', array_map(fn (JenisDokumen $j) => $j->value, JenisDokumen::semua()))
            ->distinct()
            ->count('jenis_dokumen') === count(JenisDokumen::semua());
    }

    /** Nomor tahap makro aktif (1–4). */
    public function tahap(Pendaftaran $pendaftaran): int
    {
        if (! $this->formulirTerbuka($pendaftaran)) {
            return 1;
        }

        if (! $this->sudahDikirim($pendaftaran)) {
            return 2;
        }

        if ($pendaftaran->status !== StatusPendaftaran::Diterima) {
            return 3;
        }

        return 4;
    }

    /**
     * Ringkasan keadaan untuk kartu status di Beranda Saya.
     *
     * @return array{kunci: string, judul: string, pesan: string, badge: string, ikon: string, tombol: array{label: string, url: string}|null}
     */
    public function kondisi(?Pendaftaran $pendaftaran): array
    {
        if (! $pendaftaran) {
            return [
                'kunci' => 'belum_mulai',
                'judul' => 'Belum memulai pendaftaran',
                'pesan' => 'Mulai dengan membayar biaya formulir, lalu lengkapi data calon murid.',
                'badge' => 'badge-neutral',
                'ikon' => 'info',
                'tombol' => ['label' => 'Mulai Pendaftaran', 'url' => route('ortu.pendaftaran')],
            ];
        }

        $bayar = $this->pembayaranFormulir($pendaftaran);

        if (! $bayar || $bayar->status === StatusPembayaran::BelumBayar) {
            return [
                'kunci' => 'menunggu_bayar',
                'judul' => 'Menunggu Pembayaran Formulir',
                'pesan' => 'Silakan bayar biaya formulir untuk mulai mengisi pendaftaran.',
                'badge' => 'badge-warning',
                'ikon' => 'wallet',
                'tombol' => ['label' => 'Bayar Biaya Formulir', 'url' => route('ortu.pendaftaran.bayar')],
            ];
        }

        if ($bayar->status === StatusPembayaran::MenungguVerifikasi) {
            return [
                'kunci' => 'menunggu_verifikasi_bayar',
                'judul' => 'Menunggu Verifikasi Pembayaran',
                'pesan' => 'Pembayaran Bapak/Ibu sedang kami periksa. Perkiraan sampai 24 jam pada hari kerja.',
                'badge' => 'badge-warning',
                'ikon' => 'clock',
                'tombol' => ['label' => 'Lihat Bukti Saya', 'url' => route('ortu.pendaftaran.status')],
            ];
        }

        if ($bayar->status === StatusPembayaran::Ditolak) {
            return [
                'kunci' => 'ditolak_bayar',
                'judul' => 'Bukti Pembayaran Perlu Diunggah Ulang',
                'pesan' => $bayar->catatan ?: 'Bukti pembayaran belum sesuai. Mohon unggah ulang bukti yang jelas.',
                'badge' => 'badge-danger',
                'ikon' => 'alert',
                'tombol' => ['label' => 'Unggah Ulang Bukti', 'url' => route('ortu.pendaftaran.bayar')],
            ];
        }

        // Pembayaran terverifikasi.
        if (! $this->sudahDikirim($pendaftaran)) {
            return [
                'kunci' => 'isi_formulir',
                'judul' => 'Pembayaran Diterima',
                'pesan' => 'Silakan lengkapi formulir pendaftaran dan unggah dokumen.',
                'badge' => 'badge-primary',
                'ikon' => 'check-circle',
                'tombol' => ['label' => 'Isi Formulir', 'url' => route('ortu.pendaftaran.formulir')],
            ];
        }

        if ($pendaftaran->status === StatusPendaftaran::MenungguVerifikasi) {
            return [
                'kunci' => 'menunggu_verifikasi',
                'judul' => 'Menunggu Verifikasi Data',
                'pesan' => 'Data pendaftaran sedang diperiksa oleh sekolah.',
                'badge' => 'badge-warning',
                'ikon' => 'clock',
                'tombol' => ['label' => 'Lihat Status Pendaftaran', 'url' => route('ortu.pendaftaran.status')],
            ];
        }

        if ($pendaftaran->status === StatusPendaftaran::PerluPerbaikan) {
            return [
                'kunci' => 'perlu_perbaikan',
                'judul' => 'Perlu Perbaikan',
                'pesan' => 'Ada data yang perlu diperbaiki. Lihat catatan dari sekolah.',
                'badge' => 'badge-warning',
                'ikon' => 'pencil',
                'tombol' => ['label' => 'Perbaiki Data', 'url' => route('ortu.pendaftaran.status')],
            ];
        }

        if ($pendaftaran->status === StatusPendaftaran::Diterima) {
            $lunas = $this->totalTagihanUangPangkal($pendaftaran) > 0
                && $this->totalDibayarUangPangkal($pendaftaran) >= $this->totalTagihanUangPangkal($pendaftaran);

            return [
                'kunci' => $lunas ? 'lunas' : 'diterima',
                'judul' => $lunas ? 'Pembayaran Lunas' : 'Selamat, Anak Bapak/Ibu Diterima',
                'pesan' => $lunas
                    ? 'Seluruh uang pangkal sudah lunas. Terima kasih.'
                    : 'Langkah berikutnya: serahkan berkas fisik dan pilih pembayaran uang pangkal.',
                'badge' => 'badge-primary',
                'ikon' => 'check-circle',
                'tombol' => [
                    'label' => $lunas ? 'Lihat Riwayat Pembayaran' : 'Pilih Pembayaran',
                    'url' => route('ortu.pembayaran'),
                ],
            ];
        }

        return [
            'kunci' => 'tidak_diterima',
            'judul' => 'Tidak Diterima (Kuota Penuh)',
            'pesan' => 'Mohon maaf, kuota kelompok ini sudah penuh. Silakan hubungi sekolah untuk informasi lebih lanjut.',
            'badge' => 'badge-neutral',
            'ikon' => 'info',
            'tombol' => ['label' => 'Hubungi Sekolah', 'url' => 'https://wa.me/'.preg_replace('/\D/', '', (string) Pengaturan::get('nomor_whatsapp', ''))],
        ];
    }

    public function draf(User $user): ?DrafPendaftaran
    {
        return DrafPendaftaran::where('id_user', $user->id_user)->first();
    }

    public function simpanLangkah(User $user, int $langkah, array $data = []): void
    {
        $draf = DrafPendaftaran::firstOrNew(['id_user' => $user->id_user]);
        $draf->langkah = $langkah;
        $draf->data = array_merge($draf->data ?? [], $data);
        $draf->save();
    }

    public function hapusDraf(User $user): void
    {
        DrafPendaftaran::where('id_user', $user->id_user)->delete();
    }

    /** Langkah formulir yang harus dibuka saat pengguna kembali. */
    public function langkahTerakhir(User $user): int
    {
        return (int) ($this->draf($user)?->langkah ?? 1);
    }

    public function totalTagihanUangPangkal(Pendaftaran $pendaftaran): int
    {
        return (int) $pendaftaran->pembayaran()
            ->where('jenis', JenisPembayaran::UangPangkal)
            ->sum('nominal');
    }

    public function totalDibayarUangPangkal(Pendaftaran $pendaftaran): int
    {
        return (int) $pendaftaran->pembayaran()
            ->where('jenis', JenisPembayaran::UangPangkal)
            ->whereIn('status', [
                StatusPembayaran::Terverifikasi->value,
                StatusPembayaran::Lunas->value,
                StatusPembayaran::CicilanBerjalan->value,
            ])
            ->sum('nominal');
    }

    public function isiDokumen(Pendaftaran $pendaftaran, JenisDokumen $jenis, string $path): DokumenPersyaratan
    {
        return DokumenPersyaratan::updateOrCreate(
            ['id_pendaftaran' => $pendaftaran->id_pendaftaran, 'jenis_dokumen' => $jenis->value],
            ['file_path' => $path, 'status' => 'menunggu']
        );
    }
}
