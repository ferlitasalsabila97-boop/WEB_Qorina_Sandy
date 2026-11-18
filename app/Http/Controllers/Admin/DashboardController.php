<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisPembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\KelompokUsia;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Pendaftaran;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $tahunAjaran = (string) Pengaturan::get('tahun_ajaran_aktif', '2026/2027');

        $dasar = Pendaftaran::where('tahun_ajaran', $tahunAjaran);

        $ringkasan = [
            'total' => (clone $dasar)->count(),
            'verifikasi_pembayaran' => Pembayaran::whereHas('pendaftaran', fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
                ->where('jenis', JenisPembayaran::Formulir)
                ->where('status', StatusPembayaran::MenungguVerifikasi)
                ->count(),
            'verifikasi_data' => (clone $dasar)->where('status', StatusPendaftaran::MenungguVerifikasi)->count(),
            'diterima' => (clone $dasar)->where('status', StatusPendaftaran::Diterima)->count(),
            'konfirmasi_uang_pangkal' => Pembayaran::whereHas('pendaftaran', fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
                ->where('jenis', JenisPembayaran::UangPangkal)
                ->where('status', StatusPembayaran::MenungguKonfirmasi)
                ->count(),
            'berkas_belum' => (clone $dasar)->where('status', StatusPendaftaran::Diterima)
                ->where('status_berkas_fisik', 'belum')
                ->count(),
        ];

        $kelompok = KelompokUsia::orderBy('urutan')
            ->get()
            ->map(fn (KelompokUsia $k) => [
                'model' => $k,
                'terisi' => $k->terisi($tahunAjaran),
                'sisa' => $k->sisaKuota($tahunAjaran),
                'penuh' => $k->penuh($tahunAjaran),
                'menipis' => $k->menipis($tahunAjaran),
            ]);

        $terbaru = Pendaftaran::with(['siswa', 'kelompok'])
            ->where('tahun_ajaran', $tahunAjaran)
            ->latest('id_pendaftaran')
            ->limit(5)
            ->get();

        $pembayaran = Pembayaran::whereHas('pendaftaran', fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
            ->where('jenis', JenisPembayaran::UangPangkal)
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('admin.dashboard', compact('tahunAjaran', 'ringkasan', 'kelompok', 'terbaru', 'pembayaran'));
    }
}
