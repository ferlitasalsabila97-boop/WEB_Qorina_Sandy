<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Kegiatan;
use App\Models\KegiatanMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari'));

        $kegiatan = Kegiatan::query()
            ->with('media')
            ->when($cari !== '', fn ($q) => $q->where('judul', 'like', "%{$cari}%"))
            ->latest('tanggal')
            ->paginate(12)
            ->withQueryString();

        return view('admin.kegiatan.index', [
            'kegiatan' => $kegiatan,
            'cari' => $cari,
        ]);
    }

    public function create(): View
    {
        return view('admin.kegiatan.form', [
            'kegiatan' => new Kegiatan(['tanggal' => now()->toDateString(), 'kategori' => 'Belajar']),
            'daftarKategori' => ['Belajar', 'Bermain', 'Seni', 'Lainnya'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:40'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'foto.*' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'judul.required' => 'Judul kegiatan wajib diisi.',
            'tanggal.required' => 'Tanggal kegiatan wajib diisi.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
        ]);

        $kegiatan = Kegiatan::create([
            'id_admin' => $request->user()->id_user,
            'judul' => $data['judul'],
            'tanggal' => $data['tanggal'],
            'kategori' => $data['kategori'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $idx => $file) {
                $path = $file->store('kegiatan', 'public');
                KegiatanMedia::create([
                    'id_kegiatan' => $kegiatan->id_kegiatan,
                    'tipe' => 'foto',
                    'file_url' => $path,
                    'urutan' => $idx + 1,
                ]);
            }
        }

        AuditLog::catat('tambah_kegiatan', $kegiatan, 'Menambah kegiatan galeri '.$kegiatan->judul);

        return redirect()->route('admin.kegiatan')
            ->with('sukses', 'Kegiatan '.$kegiatan->judul.' berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan): View
    {
        $kegiatan->load('media');

        return view('admin.kegiatan.form', [
            'kegiatan' => $kegiatan,
            'daftarKategori' => ['Belajar', 'Bermain', 'Seni', 'Lainnya'],
        ]);
    }

    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:40'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'foto.*' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $kegiatan->update([
            'judul' => $data['judul'],
            'tanggal' => $data['tanggal'],
            'kategori' => $data['kategori'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        if ($request->hasFile('foto')) {
            $urutanAwal = (int) $kegiatan->media()->max('urutan');
            foreach ($request->file('foto') as $idx => $file) {
                $path = $file->store('kegiatan', 'public');
                KegiatanMedia::create([
                    'id_kegiatan' => $kegiatan->id_kegiatan,
                    'tipe' => 'foto',
                    'file_url' => $path,
                    'urutan' => $urutanAwal + $idx + 1,
                ]);
            }
        }

        AuditLog::catat('perbarui_kegiatan', $kegiatan, 'Memperbarui kegiatan '.$kegiatan->judul);

        return redirect()->route('admin.kegiatan')
            ->with('sukses', 'Kegiatan '.$kegiatan->judul.' berhasil diperbarui.');
    }

    public function hapusMedia(KegiatanMedia $media): RedirectResponse
    {
        if (! str_starts_with($media->file_url, 'http')) {
            Storage::disk('public')->delete($media->file_url);
        }

        $idKegiatan = $media->id_kegiatan;
        $media->delete();

        return redirect()->route('admin.kegiatan.edit', $idKegiatan)
            ->with('sukses', 'Foto berhasil dihapus.');
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        foreach ($kegiatan->media as $m) {
            if (! str_starts_with($m->file_url, 'http')) {
                Storage::disk('public')->delete($m->file_url);
            }
        }

        $judul = $kegiatan->judul;
        $kegiatan->delete();

        AuditLog::catat('hapus_kegiatan', null, 'Menghapus kegiatan '.$judul);

        return redirect()->route('admin.kegiatan')
            ->with('sukses', 'Kegiatan '.$judul.' berhasil dihapus.');
    }
}
