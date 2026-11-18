@php
    $foto = $kegiatan->media->where('tipe', 'foto')->values();
    $video = $kegiatan->media->where('tipe', 'video')->values();
@endphp

<x-layouts.public :judul="$kegiatan->judul">
    <div class="mx-auto max-w-public px-4 py-8 sm:px-6 desktop:py-12">
        <a href="{{ route('galeri') }}" class="btn-text">
            <x-icon name="arrow-left" :size="16" /> Galeri Kegiatan
        </a>

        <header class="mt-4 max-w-3xl">
            <span class="badge-neutral text-caption">{{ $kegiatan->kategori }}</span>
            <h1 class="mt-2 text-h1 desktop:text-h1-lg">{{ $kegiatan->judul }}</h1>
            <p class="mt-1 text-small text-ink-muted">{{ $kegiatan->tanggal->translatedFormat('j F Y') }}</p>
        </header>

        @if ($foto->isEmpty() && $video->isEmpty())
            <div class="mt-6">
                <x-empty-state judul="Media belum tersedia" ikon="image"
                               pesan="Foto atau video kegiatan ini belum diunggah.">
                </x-empty-state>
            </div>
        @else
            <div class="mt-6 grid gap-4" x-data="{ besar: null }">
                @if ($foto->isNotEmpty())
                    <figure class="overflow-hidden rounded-lg border border-line bg-surface">
                        <button type="button" class="block w-full" @click="besar = '{{ $foto->first()->url() }}'">
                            <img src="{{ $foto->first()->url() }}" alt="{{ $kegiatan->judul }}"
                                 class="max-h-[70vh] w-full object-contain">
                        </button>
                    </figure>
                @endif

                @if ($video->isNotEmpty())
                    <div class="grid gap-4 tablet:grid-cols-2">
                        @foreach ($video as $media)
                            @if (str_contains($media->file_url, 'youtube.com') || str_contains($media->file_url, 'youtu.be'))
                                @php
                                    preg_match('/(?:v=|youtu\.be\/)([\w-]{6,})/', $media->file_url, $m);
                                @endphp
                                <div class="aspect-video overflow-hidden rounded-lg border border-line bg-ink">
                                    <iframe class="h-full w-full" src="https://www.youtube.com/embed/{{ $m[1] ?? '' }}"
                                            title="Video {{ $kegiatan->judul }}" loading="lazy" allowfullscreen></iframe>
                                </div>
                            @else
                                <video controls preload="none" class="w-full rounded-lg border border-line bg-ink">
                                    <source src="{{ $media->url() }}">
                                    Peramban Bapak/Ibu tidak mendukung pemutar video.
                                </video>
                            @endif
                        @endforeach
                    </div>
                @endif

                @if ($foto->count() > 1)
                    <div class="grid grid-cols-2 gap-3 tablet:grid-cols-3">
                        @foreach ($foto->skip(1) as $media)
                            <button type="button" class="overflow-hidden rounded-md border border-line" @click="besar = '{{ $media->url() }}'">
                                <img src="{{ $media->url() }}" alt="Foto kegiatan {{ $kegiatan->judul }}"
                                     loading="lazy" class="aspect-[4/3] w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Pemirsa layar penuh --}}
                <div x-show="besar" x-cloak x-transition.opacity
                     class="fixed inset-0 z-50 flex items-center justify-center bg-ink/90 p-4"
                     @keydown.escape.window="besar = null">
                    <button type="button" class="absolute right-4 top-4 rounded-pill bg-surface/90 p-2 text-ink" @click="besar = null">
                        <span class="sr-only">Tutup</span>
                        <x-icon name="close" :size="22" />
                    </button>
                    <img :src="besar" alt="Foto kegiatan diperbesar" class="max-h-full max-w-full rounded-md">
                </div>
            </div>
        @endif

        @if ($kegiatan->deskripsi)
            <div class="mt-6 max-w-3xl">
                <h2 class="text-h3">Tentang Kegiatan</h2>
                <div class="mt-2 space-y-3 text-body text-ink-muted">
                    @foreach (preg_split('/\r\n|\r|\n/', $kegiatan->deskripsi, -1, PREG_SPLIT_NO_EMPTY) as $paragraf)
                        <p>{{ $paragraf }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($lainnya->isNotEmpty())
            <section class="mt-10">
                <h2 class="text-h2">Kegiatan Lainnya</h2>
                <div class="mt-4 grid gap-4 tablet:grid-cols-3">
                    @foreach ($lainnya as $item)
                        <a href="{{ route('galeri.detail', $item) }}" class="card overflow-hidden">
                            <div class="aspect-[4/3] bg-primary-50">
                                @if ($item->fotoUtama())
                                    <img src="{{ $item->fotoUtama()->url() }}" alt="{{ $item->judul }}"
                                         loading="lazy" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full items-center justify-center text-primary-700">
                                        <x-icon name="image" :size="32" />
                                    </div>
                                @endif
                            </div>
                            <div class="p-3">
                                <p class="font-semibold text-ink">{{ $item->judul }}</p>
                                <p class="text-small text-ink-muted">{{ $item->tanggal->translatedFormat('j F Y') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.public>
