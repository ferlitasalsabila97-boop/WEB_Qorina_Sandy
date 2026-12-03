@props(['judul' => null, 'judulHalaman' => null])

@php
    $menuDesktop = [
        ['route' => 'ortu.beranda', 'label' => 'Beranda', 'aktif' => 'ortu.beranda'],
        ['route' => 'ortu.pendaftaran', 'label' => 'Pendaftaran', 'aktif' => 'ortu.pendaftaran*'],
        ['route' => 'ortu.daftar-ulang', 'label' => 'Daftar Ulang', 'aktif' => 'ortu.daftar-ulang*'],
        ['route' => 'ortu.pembayaran', 'label' => 'Pembayaran', 'aktif' => 'ortu.pembayaran*'],
    ];

    $menuBawah = [
        ['route' => 'ortu.beranda', 'label' => 'Beranda', 'ikon' => 'home', 'aktif' => 'ortu.beranda'],
        ['route' => 'ortu.pendaftaran', 'label' => 'Pendaftaran', 'ikon' => 'document', 'aktif' => 'ortu.pendaftaran*'],
        ['route' => 'ortu.daftar-ulang', 'label' => 'Daftar Ulang', 'ikon' => 'refresh', 'aktif' => 'ortu.daftar-ulang*'],
        ['route' => 'ortu.pembayaran', 'label' => 'Pembayaran', 'ikon' => 'wallet', 'aktif' => 'ortu.pembayaran*'],
        ['route' => 'ortu.akun', 'label' => 'Akun', 'ikon' => 'user', 'aktif' => 'ortu.akun*'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul ? $judul.' · ' : '' }}{{ config('app.name') }}</title>
    <meta name="robots" content="noindex">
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

    <header class="sticky top-0 z-40 border-b border-line bg-canvas/95 backdrop-blur" x-data="{ menuInfo: false, menuAkun: false }">
        <div class="mx-auto flex h-16 max-w-ortu items-center justify-between gap-3 px-4 sm:px-6">
            <a href="{{ route('ortu.beranda') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('logo-yayasan.jpeg') }}" alt="Logo Yayasan Qorina KB/RA Al-Jihad" class="h-10 w-10 rounded-md object-cover">
                <span class="leading-tight">
                    <span class="block font-heading text-body font-semibold text-ink">Qorina KB/RA Al-Jihad</span>
                    <span class="hidden text-caption text-ink-muted wide:block">Area Orang Tua/Wali</span>
                </span>
            </a>

            {{-- Desktop --}}
            <nav class="hidden items-center gap-4 desktop:flex" aria-label="Navigasi orang tua">
                @foreach ($menuDesktop as $item)
                    <a href="{{ route($item['route']) }}"
                       @class(['nav-link !text-small', 'nav-link-active' => request()->routeIs($item['aktif'])])>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="relative" @click.outside="menuInfo = false">
                    <button type="button" class="nav-link inline-flex items-center gap-1.5" @click="menuInfo = !menuInfo" :aria-expanded="menuInfo">
                        Informasi
                        <x-icon name="chevron-down" :size="16" />
                    </button>
                    <div x-show="menuInfo" x-cloak x-transition.opacity
                         class="absolute right-0 mt-2 w-56 rounded-md border border-line bg-surface py-1.5 shadow-card">
                        @foreach ([
                            ['route' => 'profil', 'label' => 'Profil Yayasan'],
                            ['route' => 'program', 'label' => 'Program'],
                            ['route' => 'galeri', 'label' => 'Galeri Kegiatan'],
                            ['route' => 'info-pendaftaran', 'label' => 'Info Pendaftaran'],
                            ['route' => 'kontak', 'label' => 'Kontak'],
                            ['route' => 'faq', 'label' => 'Pertanyaan Umum'],
                        ] as $item)
                            <a href="{{ route($item['route']) }}" class="block px-4 py-2.5 text-small hover:bg-primary-50">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </nav>

            <div class="hidden items-center gap-2 desktop:flex">
                <div class="relative" @click.outside="menuAkun = false">
                    <button type="button" class="btn-secondary btn-sm" @click="menuAkun = !menuAkun" :aria-expanded="menuAkun">
                        <x-icon name="user" :size="18" />
                        {{ auth()->user()->sapaan() }}
                        <x-icon name="chevron-down" :size="14" />
                    </button>
                    <div x-show="menuAkun" x-cloak x-transition.opacity
                         class="absolute right-0 mt-2 w-56 rounded-md border border-line bg-surface py-1.5 shadow-card">
                        <a href="{{ route('ortu.akun') }}" class="block px-4 py-2.5 text-small hover:bg-primary-50">Akun dan Bantuan</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-small text-danger-600 hover:bg-danger-50">
                                <x-icon name="logout" :size="16" /> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Mobile: bantuan WhatsApp --}}
            <div class="flex items-center gap-2 desktop:hidden">
                <x-wa-button label="Bantuan" class="btn-sm px-3" />
            </div>
        </div>

        @if ($judulHalaman)
            <div class="border-t border-line bg-surface desktop:hidden">
                <div class="mx-auto max-w-ortu px-4 py-3">
                    <h1 class="text-h4 text-ink">{{ $judulHalaman }}</h1>
                </div>
            </div>
        @endif
    </header>

    <main id="konten-utama" class="mx-auto max-w-ortu px-4 pb-28 pt-6 sm:px-6 desktop:pb-12">
        @if (! $judulHalaman)
            <h1 class="mb-5 text-h2 desktop:text-h2-lg">{{ $judul }}</h1>
        @else
            <h1 class="mb-5 hidden text-h2 desktop:block desktop:text-h2-lg">{{ $judul }}</h1>
        @endif

        {{ $slot }}
    </main>

    {{-- Bilah bawah (mobile) --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-surface desktop:hidden"
         aria-label="Navigasi bawah">
        <div class="mx-auto flex max-w-ortu items-stretch justify-between px-1">
            @foreach ($menuBawah as $item)
                @php $aktif = request()->routeIs($item['aktif']); @endphp
                <a href="{{ route($item['route']) }}"
                   @class([
                       'flex min-w-0 flex-1 flex-col items-center justify-center gap-1 px-0.5 py-2 text-center text-[11px] font-semibold leading-tight',
                       'text-primary-700' => $aktif,
                       'text-ink-muted' => ! $aktif,
                   ])
                   @if ($aktif) aria-current="page" @endif>
                    <span @class([
                        'flex h-8 w-10 shrink-0 items-center justify-center rounded-pill',
                        'bg-primary-50' => $aktif,
                    ])>
                        <x-icon :name="$item['ikon']" :size="20" />
                    </span>
                    <span class="w-full leading-tight">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>

    @include('partials.flash-toast')
    @stack('skrip')
</body>
</html>
