<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\KelompokUsia;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Siswa;
use App\Services\AlurPendaftaran;
use Illuminate\Http\Request;

use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class RekapitulasiController extends Controller
{
    public function __construct(private AlurPendaftaran $alur) {}

    public function index(Request $request): View
    {
        $laporan = $request->query('laporan', 'pendaftaran');
        $tahunAjaran = $request->query('tahun_ajaran', $this->alur->tahunAjaran());
        $idKelompok = $request->query('kelompok');

        $preview = collect();

        if ($laporan === 'pendaftaran') {
            $preview = Pendaftaran::with(['siswa', 'kelompok'])
                ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
                ->when($idKelompok, fn ($q) => $q->where('id_kelompok', $idKelompok))
                ->latest('id_pendaftaran')
                ->limit(10)
                ->get();
        } elseif ($laporan === 'siswa') {
            $preview = Siswa::with(['orangTua', 'pendaftaran.kelompok'])
                ->latest('id_siswa')
                ->limit(10)
                ->get();
        } elseif ($laporan === 'pembayaran') {
            $preview = Pembayaran::with(['pendaftaran.siswa', 'diverifikasiOleh'])
                ->latest('id_bayar')
                ->limit(10)
                ->get();
        }

        return view('admin.rekapitulasi.index', [
            'laporan' => $laporan,
            'tahunAjaran' => $tahunAjaran,
            'idKelompok' => $idKelompok,
            'kelompok' => KelompokUsia::orderBy('urutan')->get(),
            'preview' => $preview,
        ]);
    }

    public function ekspor(Request $request): StreamedResponse
    {
        $laporan = $request->query('laporan', 'pendaftaran');
        $tahunAjaran = $request->query('tahun_ajaran', $this->alur->tahunAjaran());
        $idKelompok = $request->query('kelompok');

        $namaFile = "rekap_{$laporan}_" . date('Y-m-d_His') . ".csv";

        AuditLog::catat('ekspor_rekapitulasi', null, "Mengekspor laporan {$laporan} format CSV/Excel.");

        return response()->streamDownload(function () use ($laporan, $tahunAjaran, $idKelompok) {
            $output = fopen('php://output', 'w');
            // Add UTF-8 BOM so Excel opens Indonesian accents/symbols properly
            fputs($output, "\xEF\xBB\xBF");

            if ($laporan === 'pendaftaran') {
                fputcsv($output, ['No. Registrasi', 'Nama Calon Murid', 'Jenis', 'Kelompok', 'Tahun Ajaran', 'Status Pendaftaran', 'Berkas Fisik', 'Tanggal Dikirim']);

                Pendaftaran::with(['siswa', 'kelompok'])
                    ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
                    ->when($idKelompok, fn ($q) => $q->where('id_kelompok', $idKelompok))
                    ->latest('id_pendaftaran')
                    ->chunk(100, function ($rows) use ($output) {
                        foreach ($rows as $p) {
                            fputcsv($output, [
                                $p->nomor_registrasi,
                                $p->siswa?->nama ?? '',
                                $p->jenis === 'daftar_ulang' ? 'Daftar Ulang' : 'Murid Baru',
                                $p->kelompok?->nama ?? '',
                                $p->tahun_ajaran,
                                $p->status->label(),
                                $p->status_berkas_fisik === 'sudah' ? 'Sudah Diserahkan' : 'Belum Diserahkan',
                                $p->dikirim_pada?->format('Y-m-d H:i') ?? '',
                            ]);
                        }
                    });
            } elseif ($laporan === 'siswa') {
                fputcsv($output, ['NIS', 'Nama Lengkap Murid', 'Nama Panggilan', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Pendampingan Khusus', 'Nama Ibu', 'Nama Ayah', 'No. WhatsApp', 'Alamat']);

                Siswa::with('orangTua')
                    ->latest('id_siswa')
                    ->chunk(100, function ($rows) use ($output) {
                        foreach ($rows as $s) {
                            fputcsv($output, [
                                $s->nis ?? '',
                                $s->nama,
                                $s->nama_panggilan ?? '',
                                $s->jenis_kelamin === 'L' ? 'Laki-laki' : ($s->jenis_kelamin === 'P' ? 'Perempuan' : ''),
                                $s->tempat_lahir ?? '',
                                $s->tanggal_lahir?->format('Y-m-d') ?? '',
                                $s->kebutuhan_khusus ? 'Ya' : 'Tidak',
                                $s->orangTua?->nama_ibu ?? '',
                                $s->orangTua?->nama_ayah ?? '',
                                $s->orangTua?->telp ?? '',
                                $s->alamat ?? '',
                            ]);
                        }
                    });
            } else { // pembayaran
                fputcsv($output, ['ID Pembayaran', 'No. Registrasi', 'Nama Murid', 'Jenis Pembayaran', 'Cicilan Ke', 'Nominal', 'Metode', 'Status Pembayaran', 'Tanggal Transaksi', 'Diverifikasi Oleh']);

                Pembayaran::with(['pendaftaran.siswa', 'diverifikasiOleh'])
                    ->latest('id_bayar')
                    ->chunk(100, function ($rows) use ($output) {
                        foreach ($rows as $b) {
                            fputcsv($output, [
                                $b->id_bayar,
                                $b->pendaftaran?->nomor_registrasi ?? '',
                                $b->pendaftaran?->siswa?->nama ?? '',
                                $b->jenis->label(),
                                $b->cicilan_ke ?? '-',
                                $b->nominal,
                                $b->metode->label(),
                                $b->status->label(),
                                $b->created_at?->format('Y-m-d H:i') ?? '',
                                $b->diverifikasiOleh?->nama ?? '',
                            ]);
                        }
                    });
            }

            fclose($output);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
