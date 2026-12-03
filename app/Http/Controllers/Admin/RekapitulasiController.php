<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisDokumen;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\KelompokUsia;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Siswa;
use App\Services\AlurPendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapitulasiController extends Controller
{
    public function __construct(private AlurPendaftaran $alur) {}

    public function index(Request $request): View
    {
        $laporan = $request->query('laporan', 'pendaftaran');
        $tahunAjaran = $request->query('tahun_ajaran', $this->alur->tahunAjaran());
        $idKelompok = $request->query('kelompok');

        $preview = collect();

        if ($laporan === 'pendaftaran') {
            $preview = Pendaftaran::with(['siswa', 'kelompok'])
                ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
                ->when($idKelompok, fn ($q) => $q->where('id_kelompok', $idKelompok))
                ->latest('id_pendaftaran')
                ->limit(10)
                ->get();
        } elseif ($laporan === 'siswa') {
            $preview = $this->querySiswaRekap($tahunAjaran, $idKelompok)
                ->limit(10)
                ->get();
        } elseif ($laporan === 'pembayaran') {
            $preview = Pembayaran::with(['pendaftaran.siswa', 'diverifikasiOleh'])
                ->latest('id_bayar')
                ->limit(10)
                ->get();
        }

        return view('admin.rekapitulasi.index', [
            'laporan' => $laporan,
            'tahunAjaran' => $tahunAjaran,
            'idKelompok' => $idKelompok,
            'kelompok' => KelompokUsia::orderBy('urutan')->get(),
            'preview' => $preview,
        ]);
    }

    public function ekspor(Request $request): StreamedResponse
    {
        $laporan = $request->query('laporan', 'pendaftaran');
        $tahunAjaran = $request->query('tahun_ajaran', $this->alur->tahunAjaran());
        $idKelompok = $request->query('kelompok');

        $namaFile = "rekap_{$laporan}_".date('Y-m-d_His').'.csv';

        AuditLog::catat('ekspor_rekapitulasi', null, "Mengekspor laporan {$laporan} format CSV/Excel.");

        return response()->streamDownload(function () use ($laporan, $tahunAjaran, $idKelompok) {
            $output = fopen('php://output', 'w');
            // Add UTF-8 BOM so Excel opens Indonesian accents/symbols properly
            fwrite($output, "\xEF\xBB\xBF");

            if ($laporan === 'pendaftaran') {
                fputcsv($output, ['No. Registrasi', 'Nama Calon Murid', 'Jenis', 'Kelompok', 'Tahun Ajaran', 'Status Pendaftaran', 'Berkas Fisik', 'Tanggal Dikirim']);

                Pendaftaran::with(['siswa', 'kelompok'])
                    ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
                    ->when($idKelompok, fn ($q) => $q->where('id_kelompok', $idKelompok))
                    ->latest('id_pendaftaran')
                    ->chunk(100, function ($rows) use ($output) {
                        foreach ($rows as $p) {
                            fputcsv($output, [
                                $p->nomor_registrasi,
                                $p->siswa?->nama ?? '',
                                $p->jenis === 'daftar_ulang' ? 'Daftar Ulang' : 'Murid Baru',
                                $p->kelompok?->nama ?? '',
                                $p->tahun_ajaran,
                                $p->status->label(),
                                $p->status_berkas_fisik === 'sudah' ? 'Sudah Diserahkan' : 'Belum Diserahkan',
                                $p->dikirim_pada?->format('Y-m-d H:i') ?? '',
                            ]);
                        }
                    });
            } elseif ($laporan === 'siswa') {
                fputcsv($output, $this->headerSiswaExport());

                $this->querySiswaRekap($tahunAjaran, $idKelompok)
                    ->chunk(100, function ($rows) use ($output) {
                        foreach ($rows as $s) {
                            $pAcuan = $s->pendaftaran->first();
                            if (! $pAcuan) {
                                continue;
                            }
                            fputcsv($output, $this->barisSiswaExport($s, $pAcuan));
                        }
                    });
            } else { // pembayaran
                fputcsv($output, ['ID Pembayaran', 'No. Registrasi', 'Nama Murid', 'Jenis Pembayaran', 'Cicilan Ke', 'Nominal', 'Metode', 'Status Pembayaran', 'Tanggal Transaksi', 'Diverifikasi Oleh']);

                Pembayaran::with(['pendaftaran.siswa', 'diverifikasiOleh'])
                    ->latest('id_bayar')
                    ->chunk(100, function ($rows) use ($output) {
                        foreach ($rows as $b) {
                            fputcsv($output, [
                                $b->id_bayar,
                                $b->pendaftaran?->nomor_registrasi ?? '',
                                $b->pendaftaran?->siswa?->nama ?? '',
                                $b->jenis->label(),
                                $b->cicilan_ke ?? '-',
                                $b->nominal,
                                $b->metode->label(),
                                $b->status->label(),
                                $b->created_at?->format('Y-m-d H:i') ?? '',
                                $b->diverifikasiOleh?->nama ?? '',
                            ]);
                        }
                    });
            }

            fclose($output);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function querySiswaRekap(?string $tahunAjaran, $idKelompok)
    {
        return Siswa::query()
            ->with([
                'orangTua',
                'pendaftaran' => function ($q) use ($tahunAjaran, $idKelompok) {
                    $q->where('status', StatusPendaftaran::Diterima->value)
                        ->when($tahunAjaran !== null && $tahunAjaran !== '', fn ($qq) => $qq->where('tahun_ajaran', $tahunAjaran))
                        ->when($idKelompok, fn ($qq) => $qq->where('id_kelompok', $idKelompok))
                        ->with(['kelompok', 'keluarga', 'dokumen'])
                        ->latest('id_pendaftaran');
                },
            ])
            ->whereHas('pendaftaran', function ($q) use ($tahunAjaran, $idKelompok) {
                $q->where('status', StatusPendaftaran::Diterima->value)
                    ->when($tahunAjaran !== null && $tahunAjaran !== '', fn ($qq) => $qq->where('tahun_ajaran', $tahunAjaran))
                    ->when($idKelompok, fn ($qq) => $qq->where('id_kelompok', $idKelompok));
            })
            ->latest('id_siswa');
    }

    private function headerSiswaExport(): array
    {
        $header = [
            'No. Registrasi',
            'Tahun Ajaran',
            'Kelompok',
            'Jenis Pendaftaran',
            'Status Pendaftaran',
            'Status Berkas Fisik',
            'Tanggal Dikirim',
            'NIS',
            'Nama Lengkap',
            'Nama Panggilan',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Anak ke-',
            'Dari Jumlah Bersaudara',
            'Keadaan',
            'Berkebutuhan Khusus',
            'Agama',
            'Warga Negara',
            'Bahasa Sehari-hari',
            'Golongan Darah',
            'Riwayat Penyakit',
            'Imunisasi',
            'Tinggal Bersama',
            'Asal Sekolah',
            'Alamat Sekolah Asal',
            'Alamat Tempat Tinggal',
        ];

        foreach ([
            'Ayah' => ['hubungan_murid' => 'Hubungan Murid'],
            'Ibu' => ['hubungan_murid' => 'Hubungan Murid'],
            'Wali' => ['hubungan' => 'Hubungan dengan Murid'],
        ] as $label => $khusus) {
            $header = array_merge($header, $this->headerKeluarga($label, $khusus));
        }

        foreach (JenisDokumen::semua() as $jenis) {
            $header[] = 'Dokumen - '.$jenis->label();
        }

        $header = array_merge($header, [
            'Angket - Sumber Informasi',
            'Angket - Kesan terhadap Sekolah',
            'Angket - Alasan Memilih',
            'Angket - Harapan',
            'Angket - Pendapat tentang Biaya',
            'Angket - Kebutuhan Antar-jemput',
            'Angket - Saran',
            'Pernyataan Data Benar',
            'Pernyataan Kesanggupan',
        ]);

        return $header;
    }

    private function headerKeluarga(string $label, array $khusus): array
    {
        $kolom = [
            "{$label} - Nama Lengkap",
            "{$label} - Nomor WhatsApp/Telepon",
        ];
        foreach ($khusus as $judul) {
            $kolom[] = "{$label} - {$judul}";
        }
        $kolom = array_merge($kolom, [
            "{$label} - Tempat Lahir",
            "{$label} - Tanggal Lahir",
            "{$label} - Tempat & Tanggal Lahir (lama)",
            "{$label} - Alamat",
            "{$label} - Warga Negara",
            "{$label} - Agama",
            "{$label} - Pendidikan Terakhir",
            "{$label} - Jurusan",
            "{$label} - Pekerjaan",
            "{$label} - Status Pekerjaan",
            "{$label} - Jabatan",
            "{$label} - Pangkat/Golongan",
            "{$label} - Nama Instansi",
            "{$label} - Alamat Instansi",
            "{$label} - Penghasilan per Bulan",
            "{$label} - Jumlah Tanggungan",
        ]);

        return $kolom;
    }

    private function barisSiswaExport($siswa, $pendaftaran): array
    {
        $tambahan = $siswa->data_tambahan ?? [];
        $angket = $pendaftaran->angket ?? [];

        $baris = [
            $pendaftaran->nomor_registrasi,
            $pendaftaran->tahun_ajaran,
            $pendaftaran->kelompok?->nama ?? '',
            $pendaftaran->jenis === 'daftar_ulang' ? 'Daftar Ulang' : 'Murid Baru',
            $pendaftaran->status->label(),
            $pendaftaran->status_berkas_fisik === 'sudah' ? 'Sudah Diserahkan' : 'Belum Diserahkan',
            $this->formatTanggal($pendaftaran->dikirim_pada, 'Y-m-d H:i'),
            $siswa->nis ?? '',
            $siswa->nama,
            $siswa->nama_panggilan ?? '',
            $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : ($siswa->jenis_kelamin === 'P' ? 'Perempuan' : ''),
            $siswa->tempat_lahir ?? '',
            $this->formatTanggal($siswa->tanggal_lahir, 'Y-m-d'),
            $tambahan['anak_ke'] ?? '',
            $tambahan['dari_bersaudara'] ?? '',
            $tambahan['keadaan'] ?? '',
            $siswa->kebutuhan_khusus ? 'Ya' : 'Tidak',
            $tambahan['agama'] ?? '',
            $tambahan['warga_negara'] ?? '',
            $tambahan['bahasa'] ?? '',
            $tambahan['golongan_darah'] ?? '',
            $tambahan['riwayat_penyakit'] ?? '',
            $tambahan['imunisasi'] ?? '',
            $tambahan['tinggal_bersama'] ?? '',
            $tambahan['asal_sekolah'] ?? '',
            $tambahan['alamat_sekolah_asal'] ?? '',
            $siswa->alamat ?? '',
        ];

        $keluarga = $pendaftaran->keluarga ?? collect();
        foreach ([
            'ayah' => ['hubungan_murid'],
            'ibu' => ['hubungan_murid'],
            'wali' => ['hubungan'],
        ] as $peran => $kunciKhusus) {
            $anggota = $keluarga->firstWhere('peran', $peran);
            $baris = array_merge($baris, $this->barisKeluarga($anggota, $kunciKhusus));
        }

        foreach (JenisDokumen::semua() as $jenis) {
            $dok = ($pendaftaran->dokumen ?? collect())->first(fn ($d) => $d->jenis_dokumen === $jenis || $d->jenis_dokumen?->value === $jenis->value);
            $baris[] = $this->statusDokumen($dok);
        }

        $baris = array_merge($baris, [
            $angket['sumber_informasi'] ?? '',
            $angket['kesan'] ?? '',
            $angket['alasan_memilih'] ?? '',
            $angket['harapan'] ?? '',
            $angket['pendapat_biaya'] ?? '',
            $angket['antar_jemput'] ?? '',
            $angket['saran'] ?? '',
            $pendaftaran->setuju_data_benar ? 'Ya' : 'Belum',
            $pendaftaran->setuju_kesanggupan ? 'Ya' : 'Belum',
        ]);

        return $baris;
    }

    private function barisKeluarga($anggota, array $kunciKhusus): array
    {
        $data = $anggota?->data ?? [];

        $baris = [
            $data['nama'] ?? $anggota?->nama ?? '',
            $data['telepon'] ?? '',
        ];

        foreach ($kunciKhusus as $kunci) {
            $baris[] = $data[$kunci] ?? '';
        }

        $baris = array_merge($baris, [
            $data['tempat_lahir'] ?? '',
            $this->formatTanggal($data['tanggal_lahir'] ?? null, 'Y-m-d'),
            $data['tempat_tanggal_lahir'] ?? '',
            $data['alamat'] ?? '',
            $data['warga_negara'] ?? '',
            $data['agama'] ?? '',
            $data['pendidikan'] ?? '',
            $data['jurusan'] ?? '',
            $data['pekerjaan'] ?? '',
            $data['status_pekerjaan'] ?? '',
            $data['jabatan'] ?? '',
            $data['pangkat'] ?? '',
            $data['instansi'] ?? '',
            $data['instansi_alamat'] ?? '',
            $data['penghasilan'] ?? '',
            $data['tanggungan'] ?? '',
        ]);

        return $baris;
    }

    private function statusDokumen($dok): string
    {
        if (! $dok) {
            return 'Belum diunggah';
        }

        $tgl = $this->formatTanggal($dok->diverifikasi_pada ?? null, 'Y-m-d');
        if ($tgl !== '') {
            return 'Terverifikasi ('.$tgl.')';
        }

        return 'Sudah diunggah';
    }

    private function formatTanggal($nilai, string $format): string
    {
        if (! filled($nilai)) {
            return '';
        }

        try {
            if ($nilai instanceof Carbon) {
                return $nilai->format($format);
            }

            return Carbon::parse($nilai)->format($format);
        } catch (\Throwable $e) {
            return (string) $nilai;
        }
    }
}
