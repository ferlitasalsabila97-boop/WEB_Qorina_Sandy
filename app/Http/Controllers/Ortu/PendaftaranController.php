<?php

namespace App\Http\Controllers\Ortu;

use App\Enums\JenisDokumen;
use App\Enums\JenisPembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\KelompokUsia;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Services\AlurPendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'];
    public const PENDIDIKAN = ['Tidak sekolah', 'SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3'];
    public const PENGHASILAN = ['< Rp1.000.000', 'Rp1.000.000 – Rp3.000.000', 'Rp3.000.000 – Rp5.000.000', 'Rp5.000.000 – Rp10.000.000', '> Rp10.000.000'];
    public const GOLONGAN_DARAH = ['A', 'B', 'AB', 'O', 'Belum tahu'];

    public function __construct(private AlurPendaftaran $alur) {}

    public function index(Request $request): View|RedirectResponse
    {
        $pendaftaran = $this->alur->pendaftaranAktif($request->user());

        if (! $pendaftaran) {
            return view('ortu.pendaftaran.mulai', [
                'tahunAjaran' => $this->alur->tahunAjaran(),
                'biayaFormulir' => Pengaturan::angka('biaya_formulir', 20000),
                'dibuka' => $this->alur->pendaftaranDibuka(),
            ]);
        }

        return redirect()->route($this->ruteTahap($pendaftaran));
    }

    public function mulai(Request $request): RedirectResponse
    {
        if (! $this->alur->pendaftaranDibuka()) {
            return back()->with('galat', 'Pendaftaran sedang ditutup. Silakan hubungi sekolah.');
        }

        if ($this->alur->pendaftaranAktif($request->user())) {
            return redirect()->route('ortu.pendaftaran');
        }

        $this->alur->mulai($request->user());

        return redirect()->route('ortu.pendaftaran.bayar')
            ->with('sukses', 'Pendaftaran dimulai. Silakan unggah bukti pembayaran biaya formulir.');
    }

    public function bayar(Request $request): View|RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran) {
            return redirect()->route('ortu.pendaftaran');
        }

        if ($this->alur->formulirTerbuka($pendaftaran)) {
            return redirect()->route('ortu.pendaftaran.formulir')
                ->with('info', 'Pembayaran formulir sudah terverifikasi. Silakan lanjut mengisi formulir.');
        }

        return view('ortu.pendaftaran.bayar', [
            'pendaftaran' => $pendaftaran,
            'pembayaran' => $this->alur->pembayaranFormulir($pendaftaran),
            'nominal' => Pengaturan::angka('biaya_formulir', 20000),
            'bank' => Pengaturan::get('rekening_bank'),
            'nomorRekening' => Pengaturan::get('rekening_nomor'),
            'namaRekening' => Pengaturan::get('rekening_nama'),
        ]);
    }

    public function unggahBayar(Request $request): RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran) {
            return redirect()->route('ortu.pendaftaran');
        }

        $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'bukti.required' => 'Bukti pembayaran belum dipilih.',
            'bukti.mimes' => 'Format berkas harus JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        $path = $request->file('bukti')->store('bukti-bayar/'.$pendaftaran->id_pendaftaran, 'local');

        $lama = $this->alur->pembayaranFormulir($pendaftaran);

        if ($lama?->bukti_bayar) {
            Storage::disk('local')->delete($lama->bukti_bayar);
        }

        Pembayaran::updateOrCreate(
            ['id_pendaftaran' => $pendaftaran->id_pendaftaran, 'jenis' => JenisPembayaran::Formulir->value, 'cicilan_ke' => null],
            [
                'nominal' => Pengaturan::angka('biaya_formulir', 20000),
                'metode' => 'transfer',
                'bukti_bayar' => $path,
                'status' => StatusPembayaran::MenungguVerifikasi,
            ]
        );

        return redirect()->route('ortu.pendaftaran.status')
            ->with('sukses', 'Bukti pembayaran terkirim. Mohon tunggu verifikasi dari sekolah.');
    }

    public function formulir(Request $request): View|RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran) {
            return redirect()->route('ortu.pendaftaran');
        }

        if (! $this->alur->formulirTerbuka($pendaftaran)) {
            return redirect()->route('ortu.pendaftaran.bayar')
                ->with('info', 'Formulir terbuka setelah pembayaran biaya formulir diverifikasi.');
        }

        if ($this->alur->sudahDikirim($pendaftaran) && ! $this->alur->perluPerbaikan($pendaftaran)) {
            return redirect()->route('ortu.pendaftaran.status');
        }

        $langkah = max(1, min(5, (int) $request->query('langkah', $this->alur->langkahTerakhir($request->user()))));

        $pendaftaran->load(['siswa', 'keluarga', 'dokumen', 'kelompok']);

        return view('ortu.pendaftaran.formulir', [
            'pendaftaran' => $pendaftaran,
            'langkah' => $langkah,
            'kelompok' => KelompokUsia::orderBy('urutan')->get(),
            'keluarga' => $pendaftaran->keluarga->keyBy('peran'),
            'dokumen' => $pendaftaran->dokumen->keyBy(fn ($d) => $d->jenis_dokumen->value),
            'daftarDokumen' => JenisDokumen::semua(),
            'agama' => self::AGAMA,
            'pendidikan' => self::PENDIDIKAN,
            'penghasilan' => self::PENGHASILAN,
            'golonganDarah' => self::GOLONGAN_DARAH,
            'angketAktif' => Pengaturan::boolean('angket_aktif', true),
        ]);
    }

    public function simpanLangkah(Request $request, int $langkah): RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran) {
            return redirect()->route('ortu.pendaftaran');
        }

        if (! $this->alur->formulirTerbuka($pendaftaran)) {
            return redirect()->route('ortu.pendaftaran.bayar');
        }

        match ($langkah) {
            1 => $this->simpanDataSiswa($request, $pendaftaran),
            2 => $this->simpanDataKeluarga($request, $pendaftaran),
            3 => $this->pastikanDokumenLengkap($pendaftaran),
            4 => $this->simpanAngket($request, $pendaftaran),
            default => null,
        };

        $this->alur->simpanLangkah($request->user(), min(5, $langkah + 1));

        if ($request->boolean('simpan_saja')) {
            return redirect()->route('ortu.beranda')
                ->with('sukses', 'Data tersimpan. Bapak/Ibu dapat melanjutkan kapan saja.');
        }

        return redirect()->route('ortu.pendaftaran.formulir', ['langkah' => min(5, $langkah + 1)]);
    }

    private function simpanDataSiswa(Request $request, $pendaftaran): void
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:255'],
            'nama_panggilan' => ['nullable', 'string', 'max:60'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'alamat' => ['required', 'string', 'max:500'],
            'id_kelompok' => ['required', 'exists:kelompok_usia,id_kelompok'],
            'kebutuhan_khusus' => ['required', Rule::in(['0', '1'])],
            'anak_ke' => ['nullable', 'integer', 'min:1', 'max:20'],
            'dari_bersaudara' => ['nullable', 'integer', 'min:1', 'max:20'],
            'keadaan' => ['nullable', 'string', 'max:40'],
            'warga_negara' => ['nullable', 'string', 'max:40'],
            'agama' => ['nullable', 'string', 'max:30'],
            'bahasa' => ['nullable', 'string', 'max:40'],
            'golongan_darah' => ['nullable', 'string', 'max:20'],
            'riwayat_penyakit' => ['nullable', 'string', 'max:255'],
            'imunisasi' => ['nullable', 'string', 'max:120'],
            'tinggal_bersama' => ['nullable', 'string', 'max:40'],
            'asal_sekolah' => ['nullable', 'string', 'max:150'],
            'alamat_sekolah_asal' => ['nullable', 'string', 'max:255'],
        ], [
            'nama.required' => 'Nama lengkap calon murid belum diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin belum dipilih.',
            'tempat_lahir.required' => 'Tempat lahir belum diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir belum diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir belum sesuai.',
            'alamat.required' => 'Alamat belum diisi.',
            'id_kelompok.required' => 'Kelompok pendaftaran belum dipilih.',
            'kebutuhan_khusus.required' => 'Pilihan pendampingan khusus belum diisi.',
        ]);

        $pendaftaran->siswa->update([
            'nama' => $data['nama'],
            'nama_panggilan' => $data['nama_panggilan'] ?? null,
            'jenis_kelamin' => $data['jenis_kelamin'],
            'tempat_lahir' => $data['tempat_lahir'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'alamat' => $data['alamat'],
            'kebutuhan_khusus' => (bool) $data['kebutuhan_khusus'],
            'data_tambahan' => array_merge($pendaftaran->siswa->data_tambahan ?? [], [
                'anak_ke' => $data['anak_ke'] ?? null,
                'dari_bersaudara' => $data['dari_bersaudara'] ?? null,
                'keadaan' => $data['keadaan'] ?? null,
                'warga_negara' => $data['warga_negara'] ?? 'Indonesia',
                'agama' => $data['agama'] ?? null,
                'bahasa' => $data['bahasa'] ?? null,
                'golongan_darah' => $data['golongan_darah'] ?? null,
                'riwayat_penyakit' => $data['riwayat_penyakit'] ?? null,
                'imunisasi' => $data['imunisasi'] ?? null,
                'tinggal_bersama' => $data['tinggal_bersama'] ?? null,
                'asal_sekolah' => $data['asal_sekolah'] ?? null,
                'alamat_sekolah_asal' => $data['alamat_sekolah_asal'] ?? null,
            ]),
        ]);

        $pendaftaran->update(['id_kelompok' => $data['id_kelompok']]);
    }

    private function simpanDataKeluarga(Request $request, $pendaftaran): void
    {
        $aturan = [
            'peran' => ['required', Rule::in(['ayah', 'ibu', 'wali'])],
            'ayah.nama' => ['nullable', 'string', 'max:255'],
            'ayah.telepon' => ['nullable', 'string', 'max:30'],
            'ibu.nama' => ['nullable', 'string', 'max:255'],
            'ibu.telepon' => ['nullable', 'string', 'max:30'],
            'wali.nama' => ['nullable', 'string', 'max:255'],
            'wali.telepon' => ['nullable', 'string', 'max:30'],
            'wali.hubungan' => ['nullable', 'string', 'max:60'],
        ];

        if ($request->input('peran') === 'wali') {
            $aturan['wali.nama'] = ['required', 'string', 'max:255'];
            $aturan['wali.telepon'] = ['required', 'string', 'max:30'];
        } else {
            $aturan['ayah.nama'] = ['required', 'string', 'max:255'];
            $aturan['ayah.telepon'] = ['required', 'string', 'max:30'];
            $aturan['ibu.nama'] = ['required', 'string', 'max:255'];
            $aturan['ibu.telepon'] = ['required', 'string', 'max:30'];
        }

        $request->validate($aturan, [
            'peran.required' => 'Pilih siapa yang mendaftarkan anak.',
            'ayah.nama.required' => 'Nama ayah belum diisi.',
            'ayah.telepon.required' => 'Nomor telepon ayah belum diisi.',
            'ibu.nama.required' => 'Nama ibu belum diisi.',
            'ibu.telepon.required' => 'Nomor telepon ibu belum diisi.',
            'wali.nama.required' => 'Nama wali belum diisi.',
            'wali.telepon.required' => 'Nomor telepon wali belum diisi.',
        ]);

        foreach (['ayah', 'ibu', 'wali'] as $peran) {
            $data = $request->input($peran, []);

            if (blank($data['nama'] ?? null)) {
                continue;
            }

            $pendaftaran->keluarga()->updateOrCreate(
                ['peran' => $peran],
                ['nama' => $data['nama'], 'data' => $data]
            );
        }
    }

    private function pastikanDokumenLengkap($pendaftaran): void
    {
        abort_unless($this->alur->dokumenLengkap($pendaftaran), 422, 'Masih ada dokumen yang belum diunggah.');
    }

    private function simpanAngket(Request $request, $pendaftaran): void
    {
        $data = $request->validate([
            'sumber_informasi' => ['nullable', 'string', 'max:100'],
            'kesan' => ['nullable', 'string', 'max:500'],
            'alasan_memilih' => ['nullable', 'string', 'max:500'],
            'harapan' => ['nullable', 'string', 'max:500'],
            'pendapat_biaya' => ['nullable', 'string', 'max:500'],
            'antar_jemput' => ['nullable', 'string', 'max:100'],
            'saran' => ['nullable', 'string', 'max:1000'],
        ]);

        $pendaftaran->update(['angket' => $data]);
    }

    public function unggahDokumen(Request $request, string $jenis): RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran) {
            return redirect()->route('ortu.pendaftaran');
        }

        $tipe = JenisDokumen::tryFrom($jenis);
        abort_unless($tipe, 404);

        $request->validate([
            'dokumen' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'dokumen.required' => 'Berkas belum dipilih.',
            'dokumen.mimes' => 'Format berkas harus JPG, PNG, atau PDF.',
            'dokumen.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        $lama = $pendaftaran->dokumen()->where('jenis_dokumen', $tipe->value)->first();

        if ($lama?->file_path) {
            Storage::disk('local')->delete($lama->file_path);
        }

        $path = $request->file('dokumen')->store('dokumen/'.$pendaftaran->id_pendaftaran, 'local');
        $this->alur->isiDokumen($pendaftaran, $tipe, $path);

        return back()->with('sukses', $tipe->label().' berhasil diunggah.');
    }

    public function terkirim(Request $request): View|RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran || ! $this->alur->sudahDikirim($pendaftaran)) {
            return redirect()->route('ortu.pendaftaran');
        }

        return view('ortu.pendaftaran.terkirim', compact('pendaftaran'));
    }

    public function kirim(Request $request): RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran) {
            return redirect()->route('ortu.pendaftaran');
        }

        if (! $this->alur->dokumenLengkap($pendaftaran)) {
            return redirect()->route('ortu.pendaftaran.formulir', ['langkah' => 3])
                ->with('galat', 'Masih ada dokumen yang belum diunggah.');
        }

        $request->validate([
            'setuju_data_benar' => ['accepted'],
            'setuju_kesanggupan' => ['accepted'],
        ], [
            'setuju_data_benar.accepted' => 'Bapak/Ibu perlu menyatakan bahwa data yang diberikan benar.',
            'setuju_kesanggupan.accepted' => 'Bapak/Ibu perlu menyatakan kesanggupan mematuhi ketentuan sekolah.',
        ]);

        $pendaftaran->update([
            'status' => StatusPendaftaran::MenungguVerifikasi,
            'setuju_data_benar' => true,
            'setuju_kesanggupan' => true,
            'dikirim_pada' => now(),
        ]);

        $pendaftaran->catatanPerbaikan()->whereNull('selesai_pada')->update(['selesai_pada' => now()]);
        $this->alur->hapusDraf($request->user());

        return redirect()->route('ortu.pendaftaran.terkirim')
            ->with('sukses', 'Pendaftaran berhasil dikirim.');
    }

    public function status(Request $request): View|RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran) {
            return redirect()->route('ortu.pendaftaran');
        }

        $pendaftaran->load(['siswa', 'kelompok', 'pembayaran', 'dokumen', 'catatanPerbaikan']);

        return view('ortu.pendaftaran.status', [
            'pendaftaran' => $pendaftaran,
            'pembayaranFormulir' => $this->alur->pembayaranFormulir($pendaftaran),
        ]);
    }

    public function uangPangkal(Request $request): View|RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran) {
            return redirect()->route('ortu.pendaftaran');
        }

        if ($pendaftaran->status !== StatusPendaftaran::Diterima) {
            return redirect()->route('ortu.pendaftaran.status')
                ->with('info', 'Pembayaran uang pangkal terbuka setelah pendaftaran diterima.');
        }

        return view('ortu.pendaftaran.uang-pangkal', [
            'pendaftaran' => $pendaftaran,
            'total' => Pengaturan::angka('biaya_uang_pangkal', 1500000),
            'sudahDibayar' => $this->alur->totalDibayarUangPangkal($pendaftaran),
            'tagihan' => $pendaftaran->pembayaran()->where('jenis', JenisPembayaran::UangPangkal)->orderBy('cicilan_ke')->get(),
            'maksCicilan' => Pengaturan::angka('maks_cicilan', 6),
            'bank' => Pengaturan::get('rekening_bank'),
            'nomorRekening' => Pengaturan::get('rekening_nomor'),
            'namaRekening' => Pengaturan::get('rekening_nama'),
        ]);
    }

    public function pilihSkema(Request $request): RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran || $pendaftaran->status !== StatusPendaftaran::Diterima) {
            return redirect()->route('ortu.pendaftaran.status');
        }

        $data = $request->validate([
            'skema' => ['required', Rule::in(['lunas', 'cicilan'])],
            'jumlah_cicilan' => ['nullable', 'integer', 'min:2', 'max:'.Pengaturan::angka('maks_cicilan', 6)],
        ], [
            'skema.required' => 'Pilih skema pembayaran.',
            'jumlah_cicilan.max' => 'Jumlah cicilan melebihi batas maksimal.',
        ]);

        $pendaftaran->pembayaran()->where('jenis', JenisPembayaran::UangPangkal)->delete();

        $total = Pengaturan::angka('biaya_uang_pangkal', 1500000);
        $jumlah = $data['skema'] === 'lunas' ? 1 : (int) $data['jumlah_cicilan'];
        $nominal = intdiv($total, $jumlah);
        $sisa = $total;

        for ($i = 1; $i <= $jumlah; $i++) {
            $bagian = $i === $jumlah ? $sisa : $nominal;
            $sisa -= $bagian;

            Pembayaran::create([
                'id_pendaftaran' => $pendaftaran->id_pendaftaran,
                'jenis' => JenisPembayaran::UangPangkal,
                'nominal' => $bagian,
                'cicilan_ke' => $i,
                'periode_tagihan' => now()->addMonths($i - 1)->format('Y-m'),
                'jatuh_tempo' => now()->addMonths($i - 1)->endOfMonth()->toDateString(),
                'metode' => 'transfer',
                'status' => StatusPembayaran::BelumBayar,
            ]);
        }

        return redirect()->route('ortu.pendaftaran.uang-pangkal')
            ->with('sukses', 'Skema pembayaran tersimpan. Silakan unggah bukti pembayaran.');
    }

    public function unggahBuktiUangPangkal(Request $request): RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran) {
            return redirect()->route('ortu.pendaftaran');
        }

        $request->validate([
            'id_bayar' => ['required', 'exists:pembayaran,id_bayar'],
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'bukti.required' => 'Bukti pembayaran belum dipilih.',
            'bukti.mimes' => 'Format berkas harus JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        $pembayaran = $pendaftaran->pembayaran()
            ->where('jenis', JenisPembayaran::UangPangkal)
            ->findOrFail($request->integer('id_bayar'));

        $path = $request->file('bukti')->store('bukti-bayar/'.$pendaftaran->id_pendaftaran, 'local');

        $pembayaran->update([
            'bukti_bayar' => $path,
            'status' => StatusPembayaran::MenungguKonfirmasi,
        ]);

        return redirect()->route('ortu.pendaftaran.uang-pangkal')
            ->with('sukses', 'Bukti pembayaran terkirim. Menunggu konfirmasi admin.');
    }

    private function pendaftaran(Request $request): ?\App\Models\Pendaftaran
    {
        return $this->alur->pendaftaranAktif($request->user());
    }

    private function ruteTahap(\App\Models\Pendaftaran $pendaftaran): string
    {
        return match ($this->alur->tahap($pendaftaran)) {
            1 => 'ortu.pendaftaran.bayar',
            2 => 'ortu.pendaftaran.formulir',
            3 => 'ortu.pendaftaran.status',
            default => 'ortu.pendaftaran.uang-pangkal',
        };
    }
}
