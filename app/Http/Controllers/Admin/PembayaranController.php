<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisPembayaran;
use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public const STATUS_FILTER = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'cicilan_berjalan' => 'Cicilan Berjalan',
        'lunas' => 'Lunas',
        'belum_bayar' => 'Belum Bayar',
        'ditolak' => 'Ditolak',
        'semua' => 'Semua',
    ];

    public function index(Request $request): View
    {
        $status = $request->query('status', 'menunggu_konfirmasi');
        $cari = trim((string) $request->query('cari'));

        $pembayaran = Pembayaran::query()
            ->with(['pendaftaran.siswa', 'pendaftaran.kelompok', 'pendaftaran.pembayaran'])
            ->where('jenis', JenisPembayaran::UangPangkal)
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

        $jumlah = Pembayaran::where('jenis', JenisPembayaran::UangPangkal)
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('admin.pembayaran.index', [
            'pembayaran' => $pembayaran,
            'status' => $status,
            'cari' => $cari,
            'jumlah' => $jumlah,
        ]);
    }

    public function show(Pembayaran $pembayaran): View
    {
        abort_unless($pembayaran->jenis === JenisPembayaran::UangPangkal, 404);

        $pembayaran->load(['pendaftaran.siswa', 'pendaftaran.kelompok', 'diverifikasiOleh', 'dicatatOleh']);

        $pendaftaran = $pembayaran->pendaftaran;

        return view('admin.pembayaran.show', [
            'pembayaran' => $pembayaran,
            'pendaftaran' => $pendaftaran,
            'tagihan' => $pendaftaran->pembayaran()
                ->where('jenis', JenisPembayaran::UangPangkal)
                ->orderBy('id_bayar')
                ->get(),
            'total' => (int) Pengaturan::angka('biaya_uang_pangkal', 2685000),
            'dibayar' => $pendaftaran->totalDibayar(),
            'sisa' => $pendaftaran->sisaUangPangkal(),
        ]);
    }

    public function konfirmasi(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        abort_unless($pembayaran->status === StatusPembayaran::MenungguKonfirmasi, 422, 'Pembayaran ini sudah diproses.');

        $target = (int) Pengaturan::angka('biaya_uang_pangkal', 2685000);
        $sudahDibayarLain = $pembayaran->pendaftaran->totalDibayar();

        $data = $request->validate([
            'sesuai_mutasi' => ['accepted'],
            'nominal' => ['required', 'integer', 'min:1000', 'max:'.max(1000, $target - $sudahDibayarLain + 100000000)],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'sesuai_mutasi.accepted' => 'Centang pernyataan pencocokan mutasi rekening sebelum mengonfirmasi.',
            'nominal.required' => 'Nominal yang dikonfirmasi belum diisi.',
            'nominal.min' => 'Nominal terlalu kecil. Periksa kembali jumlah yang diterima.',
        ]);

        DB::transaction(function () use ($request, $pembayaran, $data) {
            $pembayaran->update([
                'nominal' => (int) $data['nominal'],
                'status' => StatusPembayaran::CicilanBerjalan,
                'diverifikasi_oleh' => $request->user()->id_user,
                'diverifikasi_pada' => now(),
                'catatan' => $data['catatan'] ?? null,
            ]);

            $this->perbaruiStatus($pembayaran->pendaftaran);
        });

        AuditLog::catat('konfirmasi_uang_pangkal', $pembayaran, 'Pembayaran uang pangkal dikonfirmasi sebesar Rp'.number_format((int) $data['nominal'], 0, ',', '.'));

        return redirect()->route('admin.pembayaran.show', $pembayaran)
            ->with('sukses', 'Pembayaran dikonfirmasi. Sisa uang pangkal diperbarui otomatis.');
    }

    public function tolak(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        abort_unless($pembayaran->status === StatusPembayaran::MenungguKonfirmasi, 422, 'Pembayaran ini sudah diproses.');

        $data = $request->validate([
            'catatan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'catatan.required' => 'Catatan alasan penolakan wajib diisi.',
            'catatan.min' => 'Catatan terlalu singkat. Jelaskan apa yang perlu diperbaiki.',
        ]);

        $pembayaran->update([
            'status' => StatusPembayaran::Ditolak,
            'catatan' => $data['catatan'],
            'diverifikasi_oleh' => $request->user()->id_user,
            'diverifikasi_pada' => now(),
        ]);

        AuditLog::catat('tolak_uang_pangkal', $pembayaran, $data['catatan']);

        return redirect()->route('admin.pembayaran.show', $pembayaran)
            ->with('sukses', 'Pembayaran ditolak. Orang tua dapat menghubungi sekolah atau mengunggah ulang.');
    }

    public function tunai(Request $request): View
    {
        $cari = trim((string) $request->query('cari'));
        $idPendaftaran = $request->query('pendaftaran');

        $daftar = collect();
        if ($cari !== '') {
            $daftar = Pendaftaran::with(['siswa', 'kelompok'])
                ->whereIn('status', [StatusPendaftaran::Diterima, StatusPendaftaran::MenungguVerifikasi])
                ->where(function ($q) use ($cari) {
                    $q->where('nomor_registrasi', 'like', "%{$cari}%")
                        ->orWhereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$cari}%")->orWhere('nis', 'like', "%{$cari}%"));
                })
                ->latest('id_pendaftaran')
                ->limit(10)
                ->get();
        }

        $dipilih = $idPendaftaran
            ? Pendaftaran::with(['siswa', 'kelompok', 'pembayaran'])->find($idPendaftaran)
            : null;

        return view('admin.pembayaran.tunai', [
            'cari' => $cari,
            'daftar' => $daftar,
            'dipilih' => $dipilih,
        ]);
    }

    public function simpanTunai(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_pendaftaran' => ['required', 'exists:pendaftaran,id_pendaftaran'],
            'jenis' => ['required', 'in:formulir,uang_pangkal'],
            'nominal' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'id_bayar' => ['nullable', 'integer', 'exists:pembayaran,id_bayar'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'nominal.required' => 'Nominal yang diterima belum diisi.',
            'nominal.min' => 'Nominal terlalu kecil. Periksa kembali jumlah uang yang diterima.',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($data['id_pendaftaran']);

        DB::transaction(function () use ($request, $data, $pendaftaran) {
            if ($data['jenis'] === JenisPembayaran::Formulir->value) {
                $formulir = $pendaftaran->pembayaran()
                    ->where('jenis', JenisPembayaran::Formulir)
                    ->latest('id_bayar')
                    ->first();

                $atribut = [
                    'nominal' => $data['nominal'],
                    'metode' => MetodePembayaran::Tunai,
                    'status' => StatusPembayaran::Terverifikasi,
                    'dicatat_oleh' => $request->user()->id_user,
                    'diverifikasi_oleh' => $request->user()->id_user,
                    'diverifikasi_pada' => now(),
                    'catatan' => $data['catatan'] ?: 'Dibayar tunai di sekolah.',
                ];

                if ($formulir && $formulir->status !== StatusPembayaran::Terverifikasi) {
                    $formulir->update($atribut);
                } else {
                    $pendaftaran->pembayaran()->create($atribut + ['jenis' => JenisPembayaran::Formulir]);
                }

                return;
            }

            $tagihan = null;
            if (! empty($data['id_bayar'])) {
                $tagihan = $pendaftaran->pembayaran()
                    ->where('jenis', JenisPembayaran::UangPangkal)
                    ->whereKey($data['id_bayar'])
                    ->first();
            }

            $atribut = [
                'nominal' => $data['nominal'],
                'metode' => MetodePembayaran::Tunai,
                'status' => StatusPembayaran::CicilanBerjalan,
                'dicatat_oleh' => $request->user()->id_user,
                'diverifikasi_oleh' => $request->user()->id_user,
                'diverifikasi_pada' => now(),
                'catatan' => $data['catatan'] ?: 'Dibayar tunai di sekolah.',
            ];

            if ($tagihan) {
                $tagihan->update($atribut);
            } else {
                $tagihan = $pendaftaran->pembayaran()->create($atribut + [
                    'jenis' => JenisPembayaran::UangPangkal,
                    'cicilan_ke' => $pendaftaran->pembayaran()->where('jenis', JenisPembayaran::UangPangkal)->count() + 1,
                    'periode_tagihan' => now()->format('Y-m'),
                    'jatuh_tempo' => now()->toDateString(),
                ]);
            }

            $this->perbaruiStatus($pendaftaran);
        });

        AuditLog::catat('catat_pembayaran_tunai', $pendaftaran, 'Nominal Rp'.number_format($data['nominal'], 0, ',', '.'));

        return redirect()->route('admin.pembayaran.tunai', ['pendaftaran' => $pendaftaran->id_pendaftaran])
            ->with('sukses', 'Pembayaran tunai tercatat atas nama '.$pendaftaran->siswa?->nama.'.');
    }

    /** Hitung ulang status baris uang pangkal: Cicilan Berjalan atau Lunas. */
    private function perbaruiStatus(Pendaftaran $pendaftaran): void
    {
        $tagihan = $pendaftaran->pembayaran()
            ->where('jenis', JenisPembayaran::UangPangkal)
            ->get();

        if ($tagihan->isEmpty()) {
            return;
        }

        $totalTarget = (int) Pengaturan::angka('biaya_uang_pangkal', 2685000);
        $dikonfirmasi = [
            StatusPembayaran::Terverifikasi->value,
            StatusPembayaran::CicilanBerjalan->value,
            StatusPembayaran::Lunas->value,
        ];
        $dibayar = (int) $tagihan
            ->filter(fn (Pembayaran $baris) => in_array($baris->status->value, $dikonfirmasi, true))
            ->sum('nominal');

        $statusBaru = ($totalTarget > 0 && $dibayar >= $totalTarget)
            ? StatusPembayaran::Lunas
            : StatusPembayaran::CicilanBerjalan;

        foreach ($tagihan as $baris) {
            if (in_array($baris->status->value, $dikonfirmasi, true)) {
                $baris->update(['status' => $statusBaru]);
            }
        }
    }
}
