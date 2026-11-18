<x-layouts.admin judul="Kegiatan dan Galeri"
    deskripsi="Kelola dokumentasi foto dan kegiatan anak untuk ditampilkan pada galeri publik.">
    <x-slot:aksi>
        <a href="{{ route('admin.kegiatan.create') }}" class="btn-primary btn-sm">
            <x-icon name="plus" :size="16" /> Tambah Kegiatan
        </a>
    </x-slot:aksi>

    <div class="card card-pad">
        <form method="GET" action="{{ route('admin.kegiatan') }}" class="flex gap-2 sm:max-w-md">
            <label for="cari" class="sr-only">Cari judul kegiatan</label>
            <input id="cari" type="search" name="cari" value="{{ $cari }}" class="input"
                   placeholder="Cari judul kegiatan…">
            <button type="submit" class="btn-secondary btn-sm shrink-0">Cari</button>
        </form>
    </div>

    @if ($kegiatan->isEmpty())
        <div class="mt-4 card p-6">
            <x-empty-state judul="Belum ada kegiatan" ikon="image"
                           pesan="Tambahkan kegiatan pertama untuk menghiasi galeri publik sekolah.">
                <a href="{{ route('admin.kegiatan.create') }}" class="btn-primary mt-2">Tambah Kegiatan Baru</a>
            </x-empty-state>
        </div>
    @else
        <div class="mt-4 grid gap-4 sm:grid-cols-2 desktop:grid-cols-3">
            @foreach ($kegiatan as $k)
                @php $foto = $k->fotoUtama(); @endphp
                <div class="card overflow-hidden flex flex-col">
                    <div class="aspect-video w-full bg-canvas relative">
                        @if ($foto)
                            <img src="{{ $foto->url() }}" alt="{{ $k->judul }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-ink-muted">
                                <x-icon name="image" :size="32" />
                            </div>
                        @endif
                        <span class="absolute top-2 right-2 rounded-pill bg-ink/70 px-2.5 py-1 text-caption text-white backdrop-blur">
                            {{ $k->media->count() }} foto
                        </span>
                    </div>

                    <div class="card-pad flex-1 flex flex-col justify-between">
                        <div>
                            <span class="badge-neutral text-caption">{{ $k->kategori }}</span>
                            <h3 class="mt-2 font-heading text-h4 text-ink">{{ $k->judul }}</h3>
                            <p class="mt-1 text-caption text-ink-muted">{{ $k->tanggal?->translatedFormat('j F Y') }}</p>
                            @if ($k->deskripsi)
                                <p class="mt-2 text-small text-ink-muted line-clamp-2">{{ $k->deskripsi }}</p>
                            @endif
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-line pt-3">
                            <a href="{{ route('admin.kegiatan.edit', $k) }}" class="btn-secondary btn-sm">
                                <x-icon name="pencil" :size="14" /> Ubah
                            </a>
                            <form method="POST" action="{{ route('admin.kegiatan.destroy', $k) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus kegiatan {{ $k->judul }}? Foto terkait juga akan dihapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger btn-sm">
                                    <x-icon name="trash" :size="14" /> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $kegiatan->links() }}
        </div>
    @endif
</x-layouts.admin>
