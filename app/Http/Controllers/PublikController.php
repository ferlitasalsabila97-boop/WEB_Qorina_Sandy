<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Guru;
use App\Models\Kegiatan;
use App\Models\KelompokUsia;
use App\Models\Konten;
use App\Models\Pengaturan;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublikController extends Controller
{
    private function tahunAjaran(): string
    {
        return (string) Pengaturan::get('tahun_ajaran_aktif', '2026/2027');
    }

    public function beranda(): View
    {
        $tahunAjaran = $this->tahunAjaran();

        return view('publik.beranda', [
            'tahunAjaran' => $tahunAjaran,
            'dibuka' => Pengaturan::boolean('pendaftaran_dibuka', true),
            'kelompok' => KelompokUsia::orderBy('urutan')->get(),
            'kegiatan' => Kegiatan::with('media')->latest('tanggal')->limit(6)->get(),
            'pengumuman' => Pengumuman::tampil()->latest('id_pengumuman')->get(),
            'heroJudul' => Konten::ambil('beranda_hero_judul', 'Tumbuh Kembang Ceria Bersama Qorina KB/RA Al-Jihad'),
            'heroSubjudul' => Konten::ambil('beranda_hero_subjudul'),
            'akreditasi' => Konten::ambil('beranda_akreditasi', 'KB & RA'),
            'sambutan' => Konten::ambil('sambutan_kepala_sekolah'),
        ]);
    }

    public function profil(): View
    {
        return view('publik.profil', [
            'sejarah' => Konten::ambil('profil_sejarah'),
            'visi' => Konten::ambil('profil_visi'),
            'misi' => preg_split('/\r\n|\r|\n/', (string) Konten::ambil('profil_misi'), -1, PREG_SPLIT_NO_EMPTY),
            'legalitas' => Konten::ambil('profil_legalitas'),
            'naunganDisdik' => Konten::ambil(
                'profil_naungan_disdik',
                'Kelompok Bermain (KB) berada di bawah pembinaan dan pengawasan Dinas Pendidikan sesuai ketentuan penyelenggaraan Pendidikan Anak Usia Dini (PAUD). Pembinaan mencakup aspek penyelenggaraan layanan, kurikulum, pendidik dan tenaga kependidikan, serta sarana dan prasarana pembelajaran.'
            ),
            'naunganKemenag' => Konten::ambil(
                'profil_naungan_kemenag',
                'Raudhatul Athfal (RA) A dan RA B berada di bawah pembinaan dan pengawasan Kementerian Agama Republik Indonesia. Pembinaan meliputi penyelenggaraan pendidikan RA, penerapan kurikulum, serta pembentukan karakter dan nilai-nilai keagamaan pada anak usia dini.'
            ),
            'guru' => Guru::where('tampil', true)->orderBy('urutan')->get(),
        ]);
    }

    public function program(): View
    {
        $jadwal = collect(preg_split('/\r\n|\r|\n/', (string) Konten::ambil('program_jadwal'), -1, PREG_SPLIT_NO_EMPTY))
            ->map(function (string $baris) {
                preg_match('/^\[(.+?)\]\s*(.*)$/', $baris, $m);

                return ['jam' => $m[1] ?? '', 'kegiatan' => $m[2] ?? $baris];
            });

        return view('publik.program', [
            'tahunAjaran' => $this->tahunAjaran(),
            'kelompok' => KelompokUsia::orderBy('urutan')->get(),
            'deskripsi' => [
                'KB' => Konten::ambil('program_kb'),
                'RA A' => Konten::ambil('program_ra_a'),
                'RA B' => Konten::ambil('program_ra_b'),
            ],
            'kurikulum' => Konten::ambil('program_kurikulum'),
            'jadwal' => $jadwal,
        ]);
    }

    public function galeri(Request $request): View
    {
        $kategori = $request->query('kategori');

        $kegiatan = Kegiatan::with('media')
            ->when($kategori && $kategori !== 'Semua', fn ($q) => $q->where('kategori', $kategori))
            ->latest('tanggal')
            ->paginate(9)
            ->withQueryString();

        return view('publik.galeri', [
            'kegiatan' => $kegiatan,
            'kategori' => $kategori ?: 'Semua',
            'daftarKategori' => ['Semua', 'Belajar', 'Bermain', 'Seni'],
        ]);
    }

    public function galeriDetail(Kegiatan $kegiatan): View
    {
        $kegiatan->load('media');

        return view('publik.galeri-detail', [
            'kegiatan' => $kegiatan,
            'lainnya' => Kegiatan::with('media')
                ->whereKeyNot($kegiatan->getKey())
                ->latest('tanggal')
                ->limit(3)
                ->get(),
        ]);
    }

    public function infoPendaftaran(): View
    {
        $tahunAjaran = $this->tahunAjaran();

        $rincianUangPangkal = collect(preg_split('/\r\n|\r|\n/', (string) Konten::ambil('info_rincian_uang_pangkal'), -1, PREG_SPLIT_NO_EMPTY))
            ->map(function (string $baris): array {
                $nama = trim($baris);
                $nominal = 0;

                if (preg_match('/^(.*?)[=:|]\s*([\d\.\,]+)\s*$/u', $baris, $m)) {
                    $nama = trim($m[1]);
                    $nominal = (int) preg_replace('/\D/', '', $m[2]);
                }

                return ['nama' => $nama, 'nominal' => $nominal];
            })
            ->filter(fn (array $item): bool => $item['nama'] !== '')
            ->values();

        return view('publik.info-pendaftaran', [
            'tahunAjaran' => $tahunAjaran,
            'dibuka' => Pengaturan::boolean('pendaftaran_dibuka', true),
            'tanggalBuka' => Pengaturan::get('tanggal_buka'),
            'tanggalTutup' => Pengaturan::get('tanggal_tutup'),
            'kelompok' => KelompokUsia::orderBy('urutan')->get(),
            'biayaFormulir' => Pengaturan::angka('biaya_formulir', 20000),
            'biayaUangPangkal' => Pengaturan::angka('biaya_uang_pangkal', 2685000),
            'maksCicilan' => Pengaturan::angka('maks_cicilan', 6),
            'persyaratan' => preg_split('/\r\n|\r|\n/', (string) Konten::ambil('info_persyaratan'), -1, PREG_SPLIT_NO_EMPTY),
            'berkasFisik' => preg_split('/\r\n|\r|\n/', (string) Konten::ambil('info_berkas_fisik'), -1, PREG_SPLIT_NO_EMPTY),
            'rincianUangPangkal' => $rincianUangPangkal,
            'totalRincianUangPangkal' => (int) $rincianUangPangkal->sum('nominal'),
        ]);
    }

    public function kontak(): View
    {
        return view('publik.kontak', [
            'alamat' => Pengaturan::get('alamat'),
            'telepon' => Pengaturan::get('telepon'),
            'email' => Pengaturan::get('email'),
            'jamLayanan' => Pengaturan::get('jam_layanan'),
            'petaEmbed' => Pengaturan::get('peta_embed'),
        ]);
    }

    public function faq(): View
    {
        return view('publik.faq', [
            'faq' => Faq::where('tampil', true)->orderBy('urutan')->get()->groupBy('kategori'),
        ]);
    }
}
