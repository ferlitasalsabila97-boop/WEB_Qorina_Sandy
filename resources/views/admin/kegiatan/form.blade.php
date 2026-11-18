<x-layouts.admin :judul="$kegiatan->exists ? 'Ubah Kegiatan' : 'Tambah Kegiatan Baru'">
    <x-slot:aksi>
        <a href="{{ route('admin.kegiatan') }}" class="btn-secondary btn-sm">
            <x-icon name="arrow-left" :size="16" /> Batal & Kembali
        </a>
    </x-slot:aksi>

    <div class="card card-pad max-w-3xl">
        <x-banner type="info" class="mb-4">
            Pastikan sudah mendapat izin dari orang tua/wali siswa sebelum memublikasikan foto anak di galeri publik.
        </x-banner>

        <form method="POST"
              action="{{ $kegiatan->exists ? route('admin.kegiatan.update', $kegiatan) : route('admin.kegiatan.store') }}"
              enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($kegiatan->exists)
                @method('PUT')
            @endif

            <x-field name="judul" label="Judul Kegiatan" :value="old('judul', $kegiatan->judul)" required placeholder="Contoh: Menggambar dan Mewarnai Bersama" />

            <div class="grid gap-3 sm:grid-cols-2">
                <x-field name="tanggal" label="Tanggal Kegiatan" type="date" :value="old('tanggal', $kegiatan->tanggal?->toDateString())" required />

                <div>
                    <label for="kategori" class="field-label">Kategori</label>
                    <select id="kategori" name="kategori" class="input" required>
                        @foreach ($daftarKategori as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori', $kegiatan->kategori) === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="deskripsi" class="field-label">Deskripsi Kegiatan (Opsional)</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="input"
                          placeholder="Jelaskan ringkasan aktivitas anak pada kegiatan ini…">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
            </div>

            @if ($kegiatan->exists && $kegiatan->media->isNotEmpty())
                <div>
                    <label class="field-label">Foto yang Sudah Diunggah</label>
                    <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($kegiatan->media as $m)
                            <div class="relative group rounded-md border border-line overflow-hidden aspect-square bg-canvas">
                                <img src="{{ $m->url() }}" alt="Foto kegiatan" class="h-full w-full object-cover">
                                <div class="absolute inset-0 bg-ink/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <form method="POST" action="{{ route('admin.kegiatan.media.destroy', $m) }}"
                                          onsubmit="return confirm('Hapus foto ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger btn-sm p-1.5" title="Hapus foto">
                                            <x-icon name="trash" :size="16" />
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label for="foto" class="field-label">{{ $kegiatan->exists ? 'Tambah Foto Baru' : 'Unggah Foto Kegiatan' }}</label>
                <input id="foto" name="foto[]" type="file" multiple accept="image/*" class="input p-2">
                <p class="field-hint">Format JPG, PNG, atau WEBP. Maksimal 5 MB per foto. Dapat memilih beberapa foto sekaligus.</p>
                @error('foto.*')
                    <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                @enderror
            </div>

            <div class="flex items-center gap-2 border-t border-line pt-4">
                <button type="submit" class="btn-primary">
                    <x-icon name="check-circle" :size="18" /> Simpan Kegiatan
                </button>
                <a href="{{ route('admin.kegiatan') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
