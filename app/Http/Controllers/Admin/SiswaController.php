<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\KelompokUsia;
use App\Models\Siswa;
use App\Services\AlurPendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function __construct(private AlurPendaftaran $alur) {}

    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari'));
        $idKelompok = $request->query('kelompok');
        $kebutuhan = $request->query('kebutuhan_khusus');

        $siswa = Siswa::query()
            ->with(['orangTua.user', 'pendaftaran.kelompok'])
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($s) use ($cari) {
                    $s->where('nama', 'like', "%{$cari}%")
                        ->orWhere('nis', 'like', "%{$cari}%")
                        ->orWhereHas('orangTua', function ($o) use ($cari) {
                            $o->where('nama_ibu', 'like', "%{$cari}%")
                                ->orWhere('nama_ayah', 'like', "%{$cari}%")
                                ->orWhere('telp', 'like', "%{$cari}%");
                        });
                });
            })
            ->when($idKelompok, function ($q) use ($idKelompok) {
                $q->whereHas('pendaftaran', fn ($p) => $p->where('id_kelompok', $idKelompok));
            })
            ->when($kebutuhan !== null && $kebutuhan !== '', function ($q) use ($kebutuhan) {
                $q->where('kebutuhan_khusus', filter_var($kebutuhan, FILTER_VALIDATE_BOOLEAN));
            })
            ->latest('id_siswa')
            ->paginate(15)
            ->withQueryString();

        return view('admin.siswa.index', [
            'siswa' => $siswa,
            'cari' => $cari,
            'idKelompok' => $idKelompok,
            'kebutuhan' => $kebutuhan,
            'kelompok' => KelompokUsia::orderBy('urutan')->get(),
            'tahunAjaran' => $this->alur->tahunAjaran(),
        ]);
    }

    public function show(Siswa $siswa): View
    {
        $siswa->load([
            'orangTua.user',
            'pendaftaran.kelompok',
            'pendaftaran.dokumen',
            'pendaftaran.pembayaran.dicatatOleh',
            'pendaftaran.pembayaran.diverifikasiOleh',
        ]);

        return view('admin.siswa.show', [
            'siswa' => $siswa,
            'tahunAjaran' => $this->alur->tahunAjaran(),
        ]);
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $data = $request->validate([
            'nis' => ['nullable', 'string', 'max:20', Rule::unique('siswa', 'nis')->ignore($siswa->id_siswa, 'id_siswa')],
            'nama' => ['required', 'string', 'max:100'],
            'nama_panggilan' => ['nullable', 'string', 'max:50'],
            'tempat_lahir' => ['nullable', 'string', 'max:50'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'kebutuhan_khusus' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama lengkap murid wajib diisi.',
            'nis.unique' => 'NIS ini sudah digunakan oleh siswa lain.',
        ]);

        $siswa->update([
            'nis' => $data['nis'] ?: null,
            'nama' => $data['nama'],
            'nama_panggilan' => $data['nama_panggilan'] ?? null,
            'tempat_lahir' => $data['tempat_lahir'] ?? null,
            'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
            'alamat' => $data['alamat'] ?? null,
            'kebutuhan_khusus' => $request->boolean('kebutuhan_khusus'),
        ]);

        AuditLog::catat('perbarui_siswa', $siswa, 'Memperbarui data profil dan NIS siswa.');

        return redirect()->route('admin.siswa.show', $siswa)
            ->with('sukses', 'Data siswa '.$siswa->nama.' berhasil diperbarui.');
    }
}
