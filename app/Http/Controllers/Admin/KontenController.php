<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Faq;
use App\Models\Guru;
use App\Models\Konten;
use App\Models\Pengumuman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KontenController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'teks');

        return view('admin.konten.index', [
            'tab' => $tab,
            'konten' => Konten::all()->keyBy('slug'),
            'guru' => Guru::orderBy('urutan')->get(),
            'faq' => Faq::orderBy('urutan')->get(),
            'pengumuman' => Pengumuman::latest('id_pengumuman')->get(),
        ]);
    }

    public function simpanTeks(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'konten' => ['required', 'array'],
            'konten.*' => ['nullable', 'string'],
        ]);

        foreach ($data['konten'] as $slug => $isi) {
            Konten::updateOrCreate(
                ['slug' => $slug],
                ['isi' => $isi, 'updated_by' => $request->user()->id_user]
            );
        }

        AuditLog::catat('perbarui_konten_teks', null, 'Memperbarui konten teks publik website.');

        return redirect()->route('admin.konten', ['tab' => 'teks'])
            ->with('sukses', 'Konten teks berhasil disimpan.');
    }

    /* Tim Guru */
    public function simpanGuru(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_guru' => ['nullable', 'exists:guru,id_guru'],
            'nama' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:100'],
            'urutan' => ['required', 'integer', 'min:1'],
            'foto' => ['nullable', 'file', 'image', 'max:2048'],
        ]);

        $guru = $data['id_guru'] ? Guru::findOrFail($data['id_guru']) : new Guru();
        $guru->nama = $data['nama'];
        $guru->jabatan = $data['jabatan'];
        $guru->urutan = (int) $data['urutan'];
        $guru->tampil = $request->boolean('tampil', true);

        if ($request->hasFile('foto')) {
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }
            $guru->foto = $request->file('foto')->store('guru', 'public');
        }

        $guru->save();

        AuditLog::catat('simpan_guru', $guru, 'Menyimpan data pengajar '.$guru->nama);

        return redirect()->route('admin.konten', ['tab' => 'guru'])
            ->with('sukses', 'Data pengajar '.$guru->nama.' berhasil disimpan.');
    }

    public function hapusGuru(Guru $guru): RedirectResponse
    {
        if ($guru->foto) {
            Storage::disk('public')->delete($guru->foto);
        }
        $nama = $guru->nama;
        $guru->delete();

        return redirect()->route('admin.konten', ['tab' => 'guru'])
            ->with('sukses', 'Data pengajar '.$nama.' berhasil dihapus.');
    }

    /* FAQ */
    public function simpanFaq(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_faq' => ['nullable', 'exists:faq,id_faq'],
            'kategori' => ['required', 'string', 'max:40'],
            'pertanyaan' => ['required', 'string', 'max:255'],
            'jawaban' => ['required', 'string', 'max:2000'],
            'urutan' => ['required', 'integer', 'min:1'],
        ]);

        $faq = $data['id_faq'] ? Faq::findOrFail($data['id_faq']) : new Faq();
        $faq->fill([
            'kategori' => $data['kategori'],
            'pertanyaan' => $data['pertanyaan'],
            'jawaban' => $data['jawaban'],
            'urutan' => (int) $data['urutan'],
            'tampil' => $request->boolean('tampil', true),
        ]);
        $faq->save();

        return redirect()->route('admin.konten', ['tab' => 'faq'])
            ->with('sukses', 'Pertanyaan FAQ berhasil disimpan.');
    }

    public function hapusFaq(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.konten', ['tab' => 'faq'])
            ->with('sukses', 'Pertanyaan FAQ berhasil dihapus.');
    }

    /* Pengumuman */
    public function simpanPengumuman(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_pengumuman' => ['nullable', 'exists:pengumuman,id_pengumuman'],
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['nullable', 'string', 'max:1000'],
            'mulai' => ['nullable', 'date'],
            'selesai' => ['nullable', 'date'],
        ]);

        $p = $data['id_pengumuman'] ? Pengumuman::findOrFail($data['id_pengumuman']) : new Pengumuman();
        $p->fill([
            'judul' => $data['judul'],
            'isi' => $data['isi'] ?? null,
            'mulai' => $data['mulai'] ?? null,
            'selesai' => $data['selesai'] ?? null,
            'aktif' => $request->boolean('aktif', true),
        ]);
        $p->save();

        return redirect()->route('admin.konten', ['tab' => 'pengumuman'])
            ->with('sukses', 'Pengumuman berhasil disimpan.');
    }

    public function hapusPengumuman(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()->route('admin.konten', ['tab' => 'pengumuman'])
            ->with('sukses', 'Pengumuman berhasil dihapus.');
    }
}
