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
            'nama_panggilan' => ['required', 'string', 'max:60'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'alamat' => ['required', 'string', 'max:500'],
            'id_kelompok' => ['required', 'exists:kelompok_usia,id_kelompok'],
            'kebutuhan_khusus' => ['required', Rule::in(['0', '1'])],
            'anak_ke' => ['required', 'integer', 'min:1', 'max:20'],
            'dari_bersaudara' => ['required', 'integer', 'min:0', 'max:20'],
            'keadaan' => ['required', Rule::in(['Lengkap', 'Yatim', 'Piatu', 'Yatim Piatu'])],
            'warga_negara' => ['nullable', 'string', 'max:40'],
            'agama' => ['required', 'string', 'max:30'],
            'bahasa' => ['nullable', 'string', 'max:40'],
            'golongan_darah' => ['required', 'string', 'max:20'],
            'riwayat_penyakit' => ['required', 'string', 'max:255'],
            'imunisasi' => ['required', 'string', 'max:120'],
            'tinggal_bersama' => ['required', 'string', 'max:40'],
            'asal_sekolah' => ['nullable', 'string', 'max:150'],
            'alamat_sekolah_asal' => ['nullable', 'string', 'max:255'],
        ], [
            'nama.required' => 'Nama lengkap calon murid belum diisi.',
            'nama_panggilan.required' => 'Nama panggilan belum diisi. Isi "-" jika tidak ada.',
            'jenis_kelamin.required' => 'Jenis kelamin belum dipilih.',
            'tempat_lahir.required' => 'Tempat lahir belum diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir belum diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir belum sesuai.',
            'alamat.required' => 'Alamat belum diisi.',
            'id_kelompok.required' => 'Kelompok pendaftaran belum dipilih.',
            'kebutuhan_khusus.required' => 'Pilihan pendampingan khusus belum diisi.',
            'anak_ke.required' => 'Anak ke- belum diisi.',
            'anak_ke.integer' => 'Anak ke- harus berupa angka.',
            'anak_ke.min' => 'Anak ke- minimal 1.',
            'anak_ke.max' => 'Anak ke- maksimal 20.',
            'dari_bersaudara.required' => 'Jumlah bersaudara belum diisi.',
            'dari_bersaudara.integer' => 'Jumlah saudara harus berupa angka.',
            'dari_bersaudara.min' => 'Jumlah saudara tidak boleh kurang dari 0.',
            'dari_bersaudara.max' => 'Jumlah saudara maksimal 20.',
            'keadaan.required' => 'Keadaan anak belum dipilih.',
            'keadaan.in' => 'Pilihan keadaan anak tidak valid.',
            'agama.required' => 'Agama belum dipilih.',
            'golongan_darah.required' => 'Golongan darah belum dipilih.',
            'riwayat_penyakit.required' => 'Riwayat penyakit belum diisi. Isi "Tidak ada" atau "-" jika tidak ada.',
            'imunisasi.required' => 'Imunisasi belum diisi. Isi "-" jika tidak diketahui.',
            'tinggal_bersama.required' => 'Tinggal bersama belum dipilih.',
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
        $peranDipilih = $request->input('peran');

        $opsiStatusPekerjaan = ['PNS', 'TNI', 'Polri', 'Pegawai Swasta', 'Pensiun', 'Wiraswasta'];
        $opsiStatusPekerjaanIbu = [...$opsiStatusPekerjaan, 'IRT/Lainnya'];
        $opsiHubunganAyah = ['Ayah Kandung', 'Ayah Tiri', 'Ayah Angkat/Asuh'];
        $opsiHubunganIbu = ['Ibu Kandung', 'Ibu Tiri', 'Ibu Angkat/Asuh'];

        $aturanWajib = fn (string $peran, array $tambahan = []) => array_merge([
            $peran.'.nama' => ['required', 'string', 'max:255'],
            $peran.'.telepon' => ['required', 'string', 'max:30'],
            $peran.'.tempat_lahir' => ['required', 'string', 'max:100'],
            $peran.'.tanggal_lahir' => ['required', 'date'],
            $peran.'.alamat' => ['required', 'string', 'max:500'],
            $peran.'.warga_negara' => ['required', 'string', 'max:40'],
            $peran.'.agama' => ['required', 'string', 'max:30'],
            $peran.'.pendidikan' => ['required', 'string', 'max:60'],
            $peran.'.jurusan' => ['required', 'string', 'max:100'],
            $peran.'.pekerjaan' => ['required', 'string', 'max:100'],
            $peran.'.status_pekerjaan' => ['required', Rule::in($opsiStatusPekerjaan)],
            $peran.'.jabatan' => ['required', 'string', 'max:100'],
            $peran.'.pangkat' => ['required', 'string', 'max:100'],
            $peran.'.instansi' => ['required', 'string', 'max:150'],
            $peran.'.instansi_alamat' => ['required', 'string', 'max:255'],
            $peran.'.penghasilan' => ['required', 'string', 'max:60'],
            $peran.'.tanggungan' => ['required', 'integer', 'min:0'],
        ], $tambahan);

        $aturanNullable = fn (string $peran, array $tambahan = []) => array_merge([
            $peran.'.nama' => ['nullable', 'string', 'max:255'],
            $peran.'.telepon' => ['nullable', 'string', 'max:30'],
            $peran.'.tempat_lahir' => ['nullable', 'string', 'max:100'],
            $peran.'.tanggal_lahir' => ['nullable', 'date'],
            $peran.'.alamat' => ['nullable', 'string', 'max:500'],
            $peran.'.warga_negara' => ['nullable', 'string', 'max:40'],
            $peran.'.agama' => ['nullable', 'string', 'max:30'],
            $peran.'.pendidikan' => ['nullable', 'string', 'max:60'],
            $peran.'.jurusan' => ['nullable', 'string', 'max:100'],
            $peran.'.pekerjaan' => ['nullable', 'string', 'max:100'],
            $peran.'.status_pekerjaan' => ['nullable', Rule::in($opsiStatusPekerjaan)],
            $peran.'.jabatan' => ['nullable', 'string', 'max:100'],
            $peran.'.pangkat' => ['nullable', 'string', 'max:100'],
            $peran.'.instansi' => ['nullable', 'string', 'max:150'],
            $peran.'.instansi_alamat' => ['nullable', 'string', 'max:255'],
            $peran.'.penghasilan' => ['nullable', 'string', 'max:60'],
            $peran.'.tanggungan' => ['nullable', 'integer', 'min:0'],
        ], $tambahan);

        $aturan = array_merge(
            ['peran' => ['required', Rule::in(['ayah', 'ibu', 'wali'])]],
            $aturanWajib('ayah', ['ayah.hubungan_murid' => ['required', Rule::in($opsiHubunganAyah)]]),
            $aturanWajib('ibu', [
                'ibu.hubungan_murid' => ['required', Rule::in($opsiHubunganIbu)],
                'ibu.status_pekerjaan' => ['required', Rule::in($opsiStatusPekerjaanIbu)],
            ]),
            $peranDipilih === 'wali'
                ? $aturanWajib('wali', ['wali.hubungan' => ['required', 'string', 'max:60']])
                : $aturanNullable('wali', ['wali.hubungan' => ['nullable', 'string', 'max:60']]),
        );

        $pesan = [
            'peran.required' => 'Pilih siapa yang mendaftarkan anak.',
        ];

        foreach (['ayah', 'ibu', 'wali'] as $peran) {
            $label = ucfirst($peran);
            $pesan = array_merge($pesan, [
                $peran.'.nama.required' => "Nama $label belum diisi.",
                $peran.'.telepon.required' => "Nomor WhatsApp/telepon $label belum diisi.",
                $peran.'.tempat_lahir.required' => "Tempat lahir $label belum diisi.",
                $peran.'.tanggal_lahir.required' => "Tanggal lahir $label belum diisi.",
                $peran.'.tanggal_lahir.date' => "Tanggal lahir $label belum sesuai.",
                $peran.'.alamat.required' => "Alamat $label belum diisi.",
                $peran.'.warga_negara.required' => "Warga negara $label belum diisi.",
                $peran.'.agama.required' => "Agama $label belum dipilih.",
                $peran.'.pendidikan.required' => "Pendidikan terakhir $label belum dipilih.",
                $peran.'.jurusan.required' => "Jurusan $label belum diisi. Isi '-' jika tidak ada.",
                $peran.'.pekerjaan.required' => "Pekerjaan $label belum diisi. Isi '-' jika tidak ada.",
                $peran.'.status_pekerjaan.required' => "Status pekerjaan $label belum dipilih.",
                $peran.'.status_pekerjaan.in' => "Pilihan status pekerjaan $label tidak valid.",
                $peran.'.jabatan.required' => "Jabatan $label belum diisi. Isi '-' jika tidak ada.",
                $peran.'.pangkat.required' => "Pangkat/golongan $label belum diisi. Isi '-' jika tidak ada.",
                $peran.'.instansi.required' => "Nama instansi $label belum diisi. Isi '-' jika tidak ada.",
                $peran.'.instansi_alamat.required' => "Alamat instansi $label belum diisi. Isi '-' jika tidak ada.",
                $peran.'.penghasilan.required' => "Penghasilan per bulan $label belum dipilih.",
                $peran.'.tanggungan.required' => "Jumlah tanggungan $label belum diisi.",
                $peran.'.tanggungan.integer' => "Jumlah tanggungan $label harus berupa angka.",
                $peran.'.tanggungan.min' => "Jumlah tanggungan $label tidak boleh kurang dari 0.",
            ]);
        }
        $pesan['ayah.hubungan_murid.required'] = 'Hubungan murid (Ayah) belum dipilih.';
        $pesan['ayah.hubungan_murid.in'] = 'Pilihan hubungan murid (Ayah) tidak valid.';
        $pesan['ibu.hubungan_murid.required'] = 'Hubungan murid (Ibu) belum dipilih.';
        $pesan['ibu.hubungan_murid.in'] = 'Pilihan hubungan murid (Ibu) tidak valid.';
        $pesan['wali.hubungan.required'] = 'Hubungan wali dengan murid belum diisi.';

        $request->validate($aturan, $pesan);

        foreach (['ayah', 'ibu', 'wali'] as $peran) {
            if ($peran === 'wali' && $peranDipilih !== 'wali') {
                continue;
            }

            $data = $request->input($peran, []);

            $pendaftaran->keluarga()->updateOrCreate(
                ['peran' => $peran],
                ['nama' => $data['nama'] ?? null, 'data' => $data]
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

        $pendaftaran->load('pembayaran');

        return view('ortu.pendaftaran.uang-pangkal', [
            'pendaftaran' => $pendaftaran,
            'total' => (int) Pengaturan::angka('biaya_uang_pangkal', 2685000),
            'sudahDibayar' => $pendaftaran->totalDibayar(),
            'sisa' => $pendaftaran->sisaUangPangkal(),
            'riwayat' => $pendaftaran->pembayaran()
                ->where('jenis', JenisPembayaran::UangPangkal)
                ->orderByDesc('id_bayar')
                ->get(),
            'maksCicilan' => Pengaturan::angka('maks_cicilan', 6),
            'bank' => Pengaturan::get('rekening_bank'),
            'nomorRekening' => Pengaturan::get('rekening_nomor'),
            'namaRekening' => Pengaturan::get('rekening_nama'),
        ]);
    }

    public function kirimPembayaranUangPangkal(Request $request): RedirectResponse
    {
        $pendaftaran = $this->pendaftaran($request);

        if (! $pendaftaran) {
            return redirect()->route('ortu.pendaftaran');
        }

        if ($pendaftaran->status !== StatusPendaftaran::Diterima) {
            return redirect()->route('ortu.pendaftaran.status');
        }

        $idBayar = $request->input('id_bayar');
        $pembayaranLama = null;
        $maksNominal = max(1000, $pendaftaran->sisaUangPangkal());

        if ($idBayar) {
            $pembayaranLama = $pendaftaran->pembayaran()
                ->where('jenis', JenisPembayaran::UangPangkal)
                ->whereKey($idBayar)
                ->firstOrFail();

            abort_unless(in_array($pembayaranLama->status, [StatusPembayaran::BelumBayar, StatusPembayaran::Ditolak, StatusPembayaran::MenungguKonfirmasi], true), 422);
            // Nominal lama yang belum terkonfirmasi tidak mengurangi sisa, jadi batas tetap sisa saat ini.
        }

        if (! $pembayaranLama && $maksNominal < 1000) {
            return redirect()->route('ortu.pendaftaran.uang-pangkal')
                ->with('info', 'Uang pangkal sudah lunas.');
        }

        $request->validate([
            'nominal' => ['required', 'integer', 'min:1000', 'max:'.$maksNominal],
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'nominal.required' => 'Nominal yang dibayarkan belum diisi.',
            'nominal.min' => 'Nominal terlalu kecil. Periksa kembali jumlah yang dibayarkan.',
            'nominal.max' => 'Nominal melebihi sisa uang pangkal (Rp'.number_format($maksNominal, 0, ',', '.').').',
            'bukti.required' => 'Bukti pembayaran belum dipilih.',
            'bukti.mimes' => 'Format berkas harus JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        $path = $request->file('bukti')->store('bukti-bayar/'.$pendaftaran->id_pendaftaran, 'local');

        if ($pembayaranLama) {
            if ($pembayaranLama->bukti_bayar) {
                Storage::disk('local')->delete($pembayaranLama->bukti_bayar);
            }
            $pembayaranLama->update([
                'nominal' => (int) $request->input('nominal'),
                'bukti_bayar' => $path,
                'status' => StatusPembayaran::MenungguKonfirmasi,
                'catatan' => null,
                'diverifikasi_oleh' => null,
                'diverifikasi_pada' => null,
            ]);
        } else {
            $ke = $pendaftaran->pembayaran()->where('jenis', JenisPembayaran::UangPangkal)->count() + 1;
            Pembayaran::create([
                'id_pendaftaran' => $pendaftaran->id_pendaftaran,
                'jenis' => JenisPembayaran::UangPangkal,
                'nominal' => (int) $request->input('nominal'),
                'cicilan_ke' => $ke,
                'periode_tagihan' => now()->format('Y-m'),
                'jatuh_tempo' => null,
                'metode' => 'transfer',
                'bukti_bayar' => $path,
                'status' => StatusPembayaran::MenungguKonfirmasi,
            ]);
        }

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
