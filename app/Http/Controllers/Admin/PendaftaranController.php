<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPembayaran;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CatatanPerbaikan;
use App\Models\KelompokUsia;
use App\Models\Pendaftaran;
use App\Services\AlurPendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function __construct(private AlurPendaftaran $alur) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', 'semua');
        $cari = trim((string) $request->query('cari'));
        $idKelompok = $request->query('kelompok');

        $pendaftaran = Pendaftaran::query()
            ->with(['siswa', 'kelompok', 'pembayaranFormulir'])
            ->when($status !== 'semua' && $status !== '', fn ($q) => $q->where('status', $status))
            ->when($idKelompok, fn ($q) => $q->where('id_kelompok', $idKelompok))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($p) use ($cari) {
                    $p->where('nomor_registrasi', 'like', "%{$cari}%")
                        ->orWhereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$cari}%")->orWhere('nis', 'like', "%{$cari}%"));
                });
            })
            ->latest('id_pendaftaran')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pendaftaran.index', [
            'pendaftaran' => $pendaftaran,
            'status' => $status,
            'cari' => $cari,
            'idKelompok' => $idKelompok,
            'kelompok' => KelompokUsia::orderBy('urutan')->get(),
            'tahunAjaran' => $this->alur->tahunAjaran(),
        ]);
    }

    public function belumMelengkapi(Request $request): View
    {
        $cari = trim((string) $request->query('cari'));

        $daftar = Pendaftaran::query()
            ->with(['siswa.orangTua.user', 'kelompok', 'pembayaranFormulir'])
            ->whereNull('dikirim_pada')
            ->whereHas('pembayaran', fn ($q) => $q->where('jenis', 'formulir')->where('status', StatusPembayaran::Terverifikasi->value))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($p) use ($cari) {
                    $p->where('nomor_registrasi', 'like', "%{$cari}%")
                        ->orWhereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$cari}%"));
                });
            })
            ->oldest('id_pendaftaran')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pendaftaran.belum-melengkapi', [
            'daftar' => $daftar,
            'cari' => $cari,
            'tahunAjaran' => $this->alur->tahunAjaran(),
        ]);
    }

    public function show(Pendaftaran $pendaftaran): View
    {
        $pendaftaran->load([
            'siswa.orangTua.user',
            'kelompok',
            'keluarga',
            'dokumen',
            'pembayaran.diverifikasiOleh',
            'pembayaran.dicatatOleh',
            'catatanPerbaikan.createdBy',
            'diverifikasiOleh',
        ]);

        return view('admin.pendaftaran.show', [
            'pendaftaran' => $pendaftaran,
            'tahunAjaran' => $this->alur->tahunAjaran(),
            'sisaKuota' => $pendaftaran->kelompok?->sisaKuota($pendaftaran->tahun_ajaran),
            'penuh' => (bool) $pendaftaran->kelompok?->penuh($pendaftaran->tahun_ajaran),
        ]);
    }

    public function terima(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        abort_unless(in_array($pendaftaran->status, [StatusPendaftaran::MenungguVerifikasi, StatusPendaftaran::PerluPerbaikan], true), 422);

        $penuh = (bool) $pendaftaran->kelompok?->penuh($pendaftaran->tahun_ajaran);

        if ($penuh && ! $request->boolean('tetap_terima')) {
            return back()->withErrors([
                'kuota' => 'Kuota kelompok '.$pendaftaran->kelompok?->nama.' sudah penuh. Centang pernyataan untuk tetap menerima, atau tetapkan Tidak Diterima (Kuota Penuh).',
            ]);
        }

        $pendaftaran->update([
            'status' => StatusPendaftaran::Diterima,
            'diverifikasi_oleh' => $request->user()->id_user,
            'diverifikasi_pada' => now(),
            'catatan' => $request->input('catatan'),
            'status_berkas_fisik' => $pendaftaran->status_berkas_fisik ?: 'belum',
        ]);

        $pendaftaran->catatanPerbaikan()->whereNull('selesai_pada')->update(['selesai_pada' => now()]);

        AuditLog::catat('terima_pendaftaran', $pendaftaran, 'Pendaftaran diterima.');

        return redirect()->route('admin.pendaftaran.show', $pendaftaran)
            ->with('sukses', 'Pendaftaran '.$pendaftaran->nomor_registrasi.' ditetapkan Diterima.');
    }

    public function perluPerbaikan(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $data = $request->validate([
            'bagian' => ['required', 'in:murid,orang_tua,dokumen,angket'],
            'catatan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'bagian.required' => 'Pilih bagian formulir yang perlu diperbaiki.',
            'catatan.required' => 'Catatan perbaikan wajib diisi agar orang tua tahu apa yang harus diubah.',
            'catatan.min' => 'Catatan terlalu singkat. Jelaskan bagian yang perlu diperbaiki.',
        ]);

        CatatanPerbaikan::create([
            'id_pendaftaran' => $pendaftaran->id_pendaftaran,
            'bagian' => $data['bagian'],
            'catatan' => $data['catatan'],
            'created_by' => $request->user()->id_user,
        ]);

        $pendaftaran->update([
            'status' => StatusPendaftaran::PerluPerbaikan,
            'diverifikasi_oleh' => $request->user()->id_user,
            'diverifikasi_pada' => now(),
        ]);

        AuditLog::catat('minta_perbaikan', $pendaftaran, $data['catatan']);

        return redirect()->route('admin.pendaftaran.show', $pendaftaran)
            ->with('sukses', 'Pendaftaran dikembalikan untuk diperbaiki. Catatan dapat dilihat orang tua.');
    }

    public function tolakKuota(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $data = $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $pendaftaran->update([
            'status' => StatusPendaftaran::TidakDiterimaKuotaPenuh,
            'diverifikasi_oleh' => $request->user()->id_user,
            'diverifikasi_pada' => now(),
            'catatan' => $data['catatan'] ?? null,
        ]);

        AuditLog::catat('tolak_kuota_penuh', $pendaftaran, $data['catatan'] ?? null);

        return redirect()->route('admin.pendaftaran.show', $pendaftaran)
            ->with('sukses', 'Pendaftaran ditetapkan Tidak Diterima (Kuota Penuh).');
    }

    public function berkasFisik(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $data = $request->validate([
            'status_berkas_fisik' => ['required', 'in:belum,sudah'],
        ]);

        $pendaftaran->update(['status_berkas_fisik' => $data['status_berkas_fisik']]);

        AuditLog::catat('berkas_fisik', $pendaftaran, $data['status_berkas_fisik']);

        return back()->with('sukses', 'Status berkas fisik diperbarui.');
    }
}
