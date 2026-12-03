<?php

namespace App\Http\Controllers\Ortu;

use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\KelompokUsia;
use App\Models\Pendaftaran;
use App\Models\Pengaturan;
use App\Services\AlurPendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DaftarUlangController extends Controller
{
    public function __construct(private AlurPendaftaran $alur) {}

    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $ortu = $user->orangTua;

        if (! $ortu) {
            return redirect()->route('ortu.beranda');
        }

        $tahunTarget = $this->tahunTarget();
        $dibuka = Pengaturan::boolean('daftar_ulang_dibuka', false);

        $pLama = $this->pendaftaranEligible($ortu, $tahunTarget);

        if (! $pLama) {
            return view('ortu.daftar-ulang-belum-ada', [
                'tahunAjaran' => $tahunTarget,
                'dibuka' => $dibuka,
            ]);
        }

        $pDaftarUlang = Pendaftaran::where('id_siswa', $pLama->id_siswa)
            ->where('jenis', 'daftar_ulang')
            ->where('tahun_ajaran', $tahunTarget)
            ->first();

        $urutanLama = $pLama->kelompok?->urutan ?? 1;
        $urutanBaru = min($urutanLama + 1, 3);
        $kelompokDisarankan = KelompokUsia::where('urutan', $urutanBaru)->first()
            ?? KelompokUsia::orderBy('urutan')->first();

        $semuaKelompok = KelompokUsia::orderBy('urutan')->get();

        return view('ortu.daftar-ulang', [
            'siswa' => $pLama->siswa,
            'pLama' => $pLama,
            'pDaftarUlang' => $pDaftarUlang,
            'kelompokDisarankan' => $kelompokDisarankan,
            'semuaKelompok' => $semuaKelompok,
            'tahunAjaran' => $tahunTarget,
            'dibuka' => $dibuka,
        ]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $user = $request->user();
        $ortu = $user->orangTua;

        abort_unless($ortu !== null, 403);

        $dibuka = Pengaturan::boolean('daftar_ulang_dibuka', false);
        if (! $dibuka) {
            return redirect()->route('ortu.daftar-ulang')
                ->with('galat', 'Daftar ulang belum dibuka. Silakan tunggu informasi dari sekolah.');
        }

        $tahunTarget = $this->tahunTarget();
        $pLama = $this->pendaftaranEligible($ortu, $tahunTarget);

        if (! $pLama) {
            return redirect()->route('ortu.daftar-ulang')
                ->with('galat', 'Belum ada data siswa yang memenuhi syarat daftar ulang untuk tahun ajaran '.$tahunTarget.'.');
        }

        $data = $request->validate([
            'id_kelompok' => ['required', 'exists:kelompok_usia,id_kelompok'],
            'perubahan_data' => ['nullable', 'string', 'max:500'],
            'setuju_data_benar' => ['accepted'],
        ], [
            'id_kelompok.required' => 'Pilih kelompok usia yang dituju.',
            'setuju_data_benar.accepted' => 'Centang pernyataan kebenaran data.',
        ]);

        Pendaftaran::updateOrCreate(
            [
                'id_siswa' => $pLama->id_siswa,
                'jenis' => 'daftar_ulang',
                'tahun_ajaran' => $tahunTarget,
            ],
            [
                'nomor_registrasi' => $this->alur->nomorRegistrasiBaru(),
                'id_kelompok' => $data['id_kelompok'],
                'status' => StatusPendaftaran::MenungguVerifikasi,
                'catatan' => $data['perubahan_data'] ? 'Catatan ortu: '.$data['perubahan_data'] : null,
                'setuju_data_benar' => true,
                'setuju_kesanggupan' => true,
                'dikirim_pada' => now(),
            ]
        );

        return redirect()->route('ortu.daftar-ulang')
            ->with('sukses', 'Permohonan daftar ulang berhasil dikirim. Menunggu verifikasi admin.');
    }

    private function tahunTarget(): string
    {
        $target = (string) Pengaturan::get('tahun_ajaran_daftar_ulang', '');

        if (trim($target) !== '') {
            return $target;
        }

        $aktif = $this->alur->tahunAjaran();
        if (preg_match('/^(\d{4})\s*[\/\-]\s*(\d{4})$/', trim($aktif), $m)) {
            return ((int) $m[1] + 1).'/'.((int) $m[2] + 1);
        }

        return $aktif;
    }

    private function pendaftaranEligible($ortu, string $tahunTarget): ?Pendaftaran
    {
        $targetAwal = $this->tahunAwal($tahunTarget);

        return Pendaftaran::with(['siswa', 'kelompok'])
            ->whereIn('id_siswa', $ortu->siswa()->select('id_siswa'))
            ->where('status', StatusPendaftaran::Diterima)
            ->get()
            ->filter(fn (Pendaftaran $p) => $this->tahunAwal($p->tahun_ajaran) < $targetAwal)
            ->sortByDesc('id_pendaftaran')
            ->first();
    }

    private function tahunAwal(?string $tahunAjaran): int
    {
        if (preg_match('/(\d{4})/', (string) $tahunAjaran, $m)) {
            return (int) $m[1];
        }

        return 0;
    }
}
