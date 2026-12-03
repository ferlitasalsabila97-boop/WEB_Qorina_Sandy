@props(['judul' => null])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul ? $judul.' · ' : '' }}{{ config('app.name') }}</title>
    <meta name="description" content="Pendaftaran online dan informasi Yayasan Qorina KB/RA Al-Jihad Samarinda.">
    <link rel="icon" type="image/jpeg" href="{{ asset('logo-yayasan.jpeg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700|nunito-sans:400,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink antialiased">
    <a href="#konten-utama"
       class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-primary-600 focus:px-4 focus:py-2 focus:text-white">
        Lompat ke konten utama
    </a>

    <header class="sticky top-0 z-40 border-b border-line bg-canvas/95 backdrop-blur"
            x-data="{ buka: false }">
        <div class="mx-auto flex min-h-16 max-w-public items-center justify-between gap-4 px-4 py-2 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex min-w-0 items-center gap-2.5">
                <img src="{{ asset('logo-yayasan.jpeg') }}" alt="Logo Yayasan Qorina KB/RA Al-Jihad" class="h-10 w-10 shrink-0 rounded-md object-cover">
                <span class="min-w-0 leading-tight">
                    <span class="block font-heading text-small font-semibold leading-snug text-ink sm:text-body">Qorina KB/RA Al-Jihad</span>
                    <span class="block text-caption text-ink-muted">Samarinda</span>
                </span>
            </a>

            <nav class="hidden items-center gap-6 desktop:flex" aria-label="Navigasi utama">
                @foreach ([
                    ['route' => 'beranda', 'label' => 'Beranda'],
                    ['route' => 'profil', 'label' => 'Profil'],
                    ['route' => 'program', 'label' => 'Program'],
                    ['route' => 'galeri', 'label' => 'Galeri Kegiatan'],
                    ['route' => 'info-pendaftaran', 'label' => 'Info Pendaftaran'],
                    ['route' => 'kontak', 'label' => 'Kontak'],
                ] as $item)
                    <a href="{{ route($item['route']) }}"
                       @class(['nav-link', 'nav-link-active' => request()->routeIs($item['route'].'*')])>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-2 desktop:flex">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('ortu.beranda') }}"
                       class="btn-secondary btn-sm">Buka Akun Saya</a>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary btn-sm">Daftar Sekarang</a>
                @endauth
            </div>

            <div class="flex shrink-0 items-center gap-2 desktop:hidden">
                <a href="{{ route('register') }}" class="btn-primary btn-sm">Daftar</a>
                <button type="button" class="btn-secondary btn-sm px-2.5"
                        @click="buka = !buka" :aria-expanded="buka" aria-controls="menu-seluler">
                    <span class="sr-only">Buka menu</span>
                    <x-icon name="menu" x-show="!buka" />
                    <x-icon name="close" x-show="buka" x-cloak />
                </button>
            </div>
        </div>

        {{-- Menu seluler --}}
        <div id="menu-seluler" x-show="buka" x-cloak x-transition.opacity class="border-t border-line bg-surface desktop:hidden">
            <nav class="mx-auto grid max-w-public gap-1 px-4 py-4" aria-label="Navigasi seluler">
                @foreach ([
                    ['route' => 'beranda', 'label' => 'Beranda'],
                    ['route' => 'profil', 'label' => 'Profil'],
                    ['route' => 'program', 'label' => 'Program'],
                    ['route' => 'galeri', 'label' => 'Galeri Kegiatan'],
                    ['route' => 'info-pendaftaran', 'label' => 'Info Pendaftaran'],
                    ['route' => 'kontak', 'label' => 'Kontak'],
                    ['route' => 'faq', 'label' => 'FAQ'],
                ] as $item)
                    <a href="{{ route($item['route']) }}" class="rounded-md px-3 py-3 text-body hover:bg-primary-50">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="mt-2 grid gap-2 border-t border-line pt-3">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('ortu.beranda') }}" class="btn-primary">Buka Akun Saya</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-primary">Daftar Sekarang</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main id="konten-utama" class="min-h-[60vh]">
        {{ $slot }}
    </main>

    <footer class="mt-12 border-t border-line bg-surface">
        <div class="mx-auto grid max-w-public gap-8 px-4 py-10 sm:px-6 tablet:grid-cols-3">
            <div class="space-y-3">
                <p class="font-heading text-h4 text-ink">Yayasan Qorina KB/RA Al-Jihad</p>
                <p class="text-small text-ink-muted">{{ \App\Models\Pengaturan::get('alamat') }}</p>
                <p class="text-small text-ink-muted">Jam layanan: {{ \App\Models\Pengaturan::get('jam_layanan') }}</p>
            </div>

            <div>
                <p class="mb-3 text-small font-semibold uppercase tracking-wide text-ink-muted">Tautan</p>
                <ul class="grid gap-2 text-small">
                    <li><a class="link" href="{{ route('profil') }}">Profil Yayasan</a></li>
                    <li><a class="link" href="{{ route('info-pendaftaran') }}">Info Pendaftaran</a></li>
                    <li><a class="link" href="{{ route('faq') }}">Pertanyaan Umum</a></li>
                    <li><a class="link" href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>

            <div class="space-y-3">
                <p class="mb-3 text-small font-semibold uppercase tracking-wide text-ink-muted">Hubungi Kami</p>
                <div class="flex flex-wrap gap-2">
                    <x-wa-button label="Chat WhatsApp" />
                    @if (\App\Models\Pengaturan::get('telepon'))
                        <a href="tel:{{ \App\Models\Pengaturan::get('telepon') }}" class="btn-secondary">
                            <x-icon name="phone" :size="18" /> Telepon
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <div class="border-t border-line py-4 text-center text-caption text-ink-muted">
            &copy; {{ now()->year }} Yayasan Qorina KB/RA Al-Jihad · Samarinda
        </div>
    </footer>

    @include('partials.flash-toast')
</body>
</html>
