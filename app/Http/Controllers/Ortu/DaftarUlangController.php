<?php

namespace App\Http\Controllers\Ortu;

use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\KelompokUsia;
use App\Models\Pendaftaran;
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

        // Cari pendaftaran sebelumnya yang sudah Diterima
        $pLama = Pendaftaran::with(['siswa', 'kelompok'])
            ->whereIn('id_siswa', $ortu->siswa()->select('id_siswa'))
            ->where('status', StatusPendaftaran::Diterima)
            ->latest('id_pendaftaran')
            ->first();

        if (! $pLama) {
            return view('ortu.daftar-ulang-belum-ada');
        }

        // Cek apakah sudah membuat pendaftaran daftar_ulang untuk tahun ajaran aktif
        $tahunAktif = $this->alur->tahunAjaran();
        $pDaftarUlang = Pendaftaran::where('id_siswa', $pLama->id_siswa)
            ->where('jenis', 'daftar_ulang')
            ->where('tahun_ajaran', $tahunAktif)
            ->first();

        // Saran kelompok berikutnya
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
            'tahunAjaran' => $tahunAktif,
        ]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $user = $request->user();
        $ortu = $user->orangTua;

        abort_unless($ortu !== null, 403);

        $pLama = Pendaftaran::whereIn('id_siswa', $ortu->siswa()->select('id_siswa'))
            ->where('status', StatusPendaftaran::Diterima)
            ->latest('id_pendaftaran')
            ->firstOrFail();

        $data = $request->validate([
            'id_kelompok' => ['required', 'exists:kelompok_usia,id_kelompok'],
            'perubahan_data' => ['nullable', 'string', 'max:500'],
            'setuju_data_benar' => ['accepted'],
        ], [
            'id_kelompok.required' => 'Pilih kelompok usia yang dituju.',
            'setuju_data_benar.accepted' => 'Centang pernyataan kebenaran data.',
        ]);

        $tahunAktif = $this->alur->tahunAjaran();

        Pendaftaran::updateOrCreate(
            [
                'id_siswa' => $pLama->id_siswa,
                'jenis' => 'daftar_ulang',
                'tahun_ajaran' => $tahunAktif,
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
}
