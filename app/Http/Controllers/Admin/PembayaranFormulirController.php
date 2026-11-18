<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisPembayaran;
use App\Enums\StatusPembayaran;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembayaranFormulirController extends Controller
{
    public const STATUS_FILTER = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
        'semua' => 'Semua',
    ];

    public function index(Request $request): View
    {
        $status = $request->query('status', 'menunggu_verifikasi');
        $cari = trim((string) $request->query('cari'));

        $pembayaran = Pembayaran::query()
            ->with(['pendaftaran.siswa', 'pendaftaran.kelompok'])
            ->where('jenis', JenisPembayaran::Formulir)
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->whereHas('pendaftaran', function ($p) use ($cari) {
                    $p->where('nomor_registrasi', 'like', "%{$cari}%")
                        ->orWhereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$cari}%"));
                });
            })
            ->latest('id_bayar')
            ->paginate(15)
            ->withQueryString();

        $jumlah = Pembayaran::where('jenis', JenisPembayaran::Formulir)
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('admin.pembayaran-formulir.index', [
            'pembayaran' => $pembayaran,
            'status' => $status,
            'cari' => $cari,
            'jumlah' => $jumlah,
        ]);
    }

    public function show(Pembayaran $pembayaran): View
    {
        abort_unless($pembayaran->jenis === JenisPembayaran::Formulir, 404);

        $pembayaran->load(['pendaftaran.siswa', 'pendaftaran.kelompok', 'diverifikasiOleh', 'dicatatOleh']);

        $riwayat = Pembayaran::where('id_pendaftaran', $pembayaran->id_pendaftaran)
            ->where('jenis', JenisPembayaran::Formulir)
            ->oldest('id_bayar')
            ->get();

        return view('admin.pembayaran-formulir.show', compact('pembayaran', 'riwayat'));
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        abort_unless($pembayaran->jenis === JenisPembayaran::Formulir, 404);
        abort_unless($pembayaran->status === StatusPembayaran::MenungguVerifikasi, 422, 'Pembayaran ini sudah diproses.');

        $request->validate([
            'sesuai_mutasi' => ['accepted'],
        ], [
            'sesuai_mutasi.accepted' => 'Centang pernyataan pencocokan mutasi rekening sebelum memverifikasi.',
        ]);

        $pembayaran->update([
            'status' => StatusPembayaran::Terverifikasi,
            'diverifikasi_oleh' => $request->user()->id_user,
            'diverifikasi_pada' => now(),
            'catatan' => $request->input('catatan'),
        ]);

        AuditLog::catat('verifikasi_pembayaran_formulir', $pembayaran, 'Bukti formulir terverifikasi.');

        return redirect()->route('admin.pembayaran-formulir')
            ->with('sukses', 'Pembayaran formulir '.$pembayaran->pendaftaran->nomor_registrasi.' terverifikasi. Formulir pendaftaran kini terbuka.');
    }

    public function tolak(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        abort_unless($pembayaran->jenis === JenisPembayaran::Formulir, 404);
        abort_unless($pembayaran->status === StatusPembayaran::MenungguVerifikasi, 422, 'Pembayaran ini sudah diproses.');

        $data = $request->validate([
            'catatan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'catatan.required' => 'Catatan alasan penolakan wajib diisi agar orang tua dapat memperbaiki.',
            'catatan.min' => 'Catatan terlalu singkat. Jelaskan apa yang perlu diperbaiki.',
        ]);

        $pembayaran->update([
            'status' => StatusPembayaran::Ditolak,
            'catatan' => $data['catatan'],
            'diverifikasi_oleh' => $request->user()->id_user,
            'diverifikasi_pada' => now(),
        ]);

        AuditLog::catat('tolak_pembayaran_formulir', $pembayaran, $data['catatan']);

        return redirect()->route('admin.pembayaran-formulir')
            ->with('sukses', 'Bukti pembayaran ditolak. Orang tua dapat mengunggah ulang.');
    }
}
