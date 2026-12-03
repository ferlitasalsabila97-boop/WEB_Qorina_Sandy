<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Pendaftaran;
use App\Models\Pengaturan;
use App\Services\AlurPendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DaftarUlangController extends Controller
{
    public function __construct(private AlurPendaftaran $alur) {}

    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari'));
        $tahunAjaran = (string) Pengaturan::get('tahun_ajaran_daftar_ulang', $this->alur->tahunAjaran());

        $daftarUlang = Pendaftaran::query()
            ->with(['siswa.orangTua', 'kelompok'])
            ->where('jenis', 'daftar_ulang')
            ->where('tahun_ajaran', $tahunAjaran)
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($p) use ($cari) {
                    $p->where('nomor_registrasi', 'like', "%{$cari}%")
                        ->orWhereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$cari}%"));
                });
            })
            ->latest('id_pendaftaran')
            ->paginate(15)
            ->withQueryString();

        $jumlahMenunggu = Pendaftaran::where('jenis', 'daftar_ulang')
            ->where('tahun_ajaran', $tahunAjaran)
            ->where('status', StatusPendaftaran::MenungguVerifikasi)
            ->count();

        $jumlahDisetujui = Pendaftaran::where('jenis', 'daftar_ulang')
            ->where('tahun_ajaran', $tahunAjaran)
            ->where('status', StatusPendaftaran::Diterima)
            ->count();

        return view('admin.daftar-ulang.index', [
            'daftarUlang' => $daftarUlang,
            'cari' => $cari,
            'tahunAjaran' => $tahunAjaran,
            'jumlahMenunggu' => $jumlahMenunggu,
            'jumlahDisetujui' => $jumlahDisetujui,
        ]);
    }

    public function verifikasi(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        abort_unless($pendaftaran->jenis === 'daftar_ulang', 404);

        $pendaftaran->update([
            'status' => StatusPendaftaran::Diterima,
            'diverifikasi_oleh' => $request->user()->id_user,
            'diverifikasi_pada' => now(),
        ]);

        AuditLog::catat('verifikasi_daftar_ulang', $pendaftaran, 'Daftar ulang disetujui.');

        return redirect()->route('admin.daftar-ulang')
            ->with('sukses', 'Daftar ulang '.$pendaftaran->siswa?->nama.' disetujui.');
    }
}
