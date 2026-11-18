@php
    $chip = fn (string $label) => route('galeri', $label === 'Semua' ? [] : ['kategori' => $label]);
@endphp

<x-layouts.public judul="Galeri Kegiatan">
    <div class="mx-auto max-w-public px-4 py-10 sm:px-6 desktop:py-14">
        <header class="max-w-3xl">
            <p class="text-small font-semibold uppercase tracking-wide text-primary-700">Galeri</p>
            <h1 class="mt-2 text-h1 desktop:text-h1-lg">Kegiatan Anak-Anak Kami</h1>
            <p class="mt-3 text-body-lg text-ink-muted">Cuplikan kegiatan belajar, bermain, dan berkarya di Qorina KB/RA Al-Jihad.</p>
        </header>

        <nav class="mt-6 flex flex-wrap gap-2" aria-label="Filter kategori">
            @foreach ($daftarKategori as $label)
                <a href="{{ $chip($label) }}"
                   @class([
                       'rounded-pill border px-4 py-2 text-small font-semibold',
                       'border-primary-600 bg-primary-600 text-white' => $kategori === $label,
                       'border-line-strong bg-surface text-ink hover:border-primary-600' => $kategori !== $label,
                   ])
                   @if ($kategori === $label) aria-current="page" @endif>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        @if ($kegiatan->isEmpty())
            <div class="mt-8">
                <x-empty-state judul="Belum ada kegiatan" ikon="image"
                               pesan="Kegiatan yang dipublikasikan sekolah akan tampil di halaman ini.">
                </x-empty-state>
            </div>
        @else
            <div class="mt-6 grid gap-5 tablet:grid-cols-2 desktop:grid-cols-3">
                @foreach ($kegiatan as $item)
                    @php
                        $foto = $item->fotoUtama();
                        $punyaVideo = $item->media->contains('tipe', 'video');
                    @endphp
                    <article class="card overflow-hidden">
                        <a href="{{ route('galeri.detail', $item) }}" class="block">
                            <div class="relative aspect-[4/3] bg-primary-50">
                                @if ($foto)
                                    <img src="{{ $foto->url() }}" alt="{{ $item->judul }}"
                                         loading="lazy" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full items-center justify-center text-primary-700">
                                        <x-icon name="image" :size="40" />
                                    </div>
                                @endif
                                @if ($punyaVideo)
                                    <span class="absolute right-2.5 top-2.5 flex items-center gap-1 rounded-pill bg-ink/75 px-2 py-1 text-caption font-semibold text-white">
                                        <x-icon name="video" :size="14" /> Video
                                    </span>
                                @endif
                            </div>
                        </a>
                        <div class="p-4">
                            <span class="badge-neutral text-caption">{{ $item->kategori }}</span>
                            <h2 class="mt-2 text-h4 text-ink">
                                <a href="{{ route('galeri.detail', $item) }}" class="hover:text-primary-700">{{ $item->judul }}</a>
                            </h2>
                            <p class="mt-1 text-small text-ink-muted">{{ $item->tanggal->translatedFormat('j F Y') }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $kegiatan->links() }}
            </div>
        @endif
    </div>
</x-layouts.public>
