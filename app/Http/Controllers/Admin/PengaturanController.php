<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\KelompokUsia;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        return view('admin.pengaturan.index', [
            'kelompok' => KelompokUsia::orderBy('urutan')->get(),
            'pengaturan' => [
                'tahun_ajaran_aktif' => Pengaturan::get('tahun_ajaran_aktif', '2026/2027'),
                'pendaftaran_dibuka' => Pengaturan::boolean('pendaftaran_dibuka', true),
                'daftar_ulang_dibuka' => Pengaturan::boolean('daftar_ulang_dibuka', false),
                'tahun_ajaran_daftar_ulang' => Pengaturan::get('tahun_ajaran_daftar_ulang', $this->tahunAjaranBerikutnya(Pengaturan::get('tahun_ajaran_aktif', '2026/2027'))),
                'tanggal_buka' => Pengaturan::get('tanggal_buka'),
                'tanggal_tutup' => Pengaturan::get('tanggal_tutup'),
                'ambang_kuota_menipis' => Pengaturan::angka('ambang_kuota_menipis', 5),
                'biaya_formulir' => Pengaturan::angka('biaya_formulir', 20000),
                'biaya_uang_pangkal' => Pengaturan::angka('biaya_uang_pangkal', 2685000),
                'maks_cicilan' => Pengaturan::angka('maks_cicilan', 6),
                'rekening_bank' => Pengaturan::get('rekening_bank', 'Bank Kaltimtara'),
                'rekening_nomor' => Pengaturan::get('rekening_nomor', '1234567890'),
                'rekening_nama' => Pengaturan::get('rekening_nama', 'Yayasan Qorina Al-Jihad'),
                'alamat' => Pengaturan::get('alamat'),
                'telepon' => Pengaturan::get('telepon'),
                'email' => Pengaturan::get('email'),
                'nomor_whatsapp' => Pengaturan::get('nomor_whatsapp'),
                'jam_layanan' => Pengaturan::get('jam_layanan'),
                'angket_aktif' => Pengaturan::boolean('angket_aktif', true),
            ],
        ]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tahun_ajaran_aktif' => ['required', 'string', 'max:20'],
            'tahun_ajaran_daftar_ulang' => ['required', 'string', 'max:20'],
            'tanggal_buka' => ['nullable', 'date'],
            'tanggal_tutup' => ['nullable', 'date'],
            'ambang_kuota_menipis' => ['required', 'integer', 'min:1'],
            'biaya_formulir' => ['required', 'integer', 'min:0'],
            'biaya_uang_pangkal' => ['required', 'integer', 'min:0'],
            'maks_cicilan' => ['required', 'integer', 'min:1', 'max:12'],
            'rekening_bank' => ['required', 'string', 'max:50'],
            'rekening_nomor' => ['required', 'string', 'max:50'],
            'rekening_nama' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'nomor_whatsapp' => ['required', 'string', 'max:30'],
            'jam_layanan' => ['nullable', 'string', 'max:100'],
            'kuota' => ['required', 'array'],
            'kuota.*' => ['required', 'integer', 'min:0'],
        ]);

        $teks = static function ($nilai): string {
            $nilai = (string) ($nilai ?? '');

            if ($nilai === '' || mb_check_encoding($nilai, 'UTF-8')) {
                return $nilai;
            }

            return mb_convert_encoding($nilai, 'UTF-8', 'Windows-1252,ISO-8859-1,UTF-8');
        };

        // Simpan pengaturan key-value
        Pengaturan::set('tahun_ajaran_aktif', $teks($data['tahun_ajaran_aktif']));
        Pengaturan::set('pendaftaran_dibuka', $request->boolean('pendaftaran_dibuka') ? '1' : '0');
        Pengaturan::set('daftar_ulang_dibuka', $request->boolean('daftar_ulang_dibuka') ? '1' : '0');
        Pengaturan::set('tahun_ajaran_daftar_ulang', $teks($data['tahun_ajaran_daftar_ulang']));
        Pengaturan::set('tanggal_buka', $teks($data['tanggal_buka'] ?? ''));
        Pengaturan::set('tanggal_tutup', $teks($data['tanggal_tutup'] ?? ''));
        Pengaturan::set('ambang_kuota_menipis', (string) $data['ambang_kuota_menipis']);
        Pengaturan::set('biaya_formulir', (string) $data['biaya_formulir']);
        Pengaturan::set('biaya_uang_pangkal', (string) $data['biaya_uang_pangkal']);
        Pengaturan::set('maks_cicilan', (string) $data['maks_cicilan']);
        Pengaturan::set('rekening_bank', $teks($data['rekening_bank']));
        Pengaturan::set('rekening_nomor', $teks($data['rekening_nomor']));
        Pengaturan::set('rekening_nama', $teks($data['rekening_nama']));
        Pengaturan::set('alamat', $teks($data['alamat'] ?? ''));
        Pengaturan::set('telepon', $teks($data['telepon'] ?? ''));
        Pengaturan::set('email', $teks($data['email'] ?? ''));
        Pengaturan::set('nomor_whatsapp', $teks($data['nomor_whatsapp']));
        Pengaturan::set('jam_layanan', $teks($data['jam_layanan'] ?? ''));
        Pengaturan::set('angket_aktif', $request->boolean('angket_aktif') ? '1' : '0');

        // Simpan kuota per kelompok
        foreach ($data['kuota'] as $idKelompok => $kuotaValue) {
            KelompokUsia::whereKey($idKelompok)->update(['kuota' => (int) $kuotaValue]);
        }

        AuditLog::catat('perbarui_pengaturan', null, 'Memperbarui pengaturan sistem dan kuota kelompok.');

        return redirect()->route('admin.pengaturan')
            ->with('sukses', 'Pengaturan sistem berhasil diperbarui.');
    }

    private function tahunAjaranBerikutnya(string $tahunAjaran): string
    {
        if (preg_match('/^(\d{4})\s*[\/\-]\s*(\d{4})$/', trim($tahunAjaran), $m)) {
            return ((int) $m[1] + 1).'/'.((int) $m[2] + 1);
        }

        return $tahunAjaran;
    }
}
