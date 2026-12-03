@props(['judul' => null, 'deskripsi' => null, 'aksi' => null, 'lencana' => []])

@php
    $menu = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'ikon' => 'home', 'aktif' => 'admin.dashboard', 'kunci' => 'dashboard'],
        ['label' => 'Pendaftaran', 'route' => 'admin.pendaftaran', 'ikon' => 'document', 'aktif' => 'admin.pendaftaran*', 'kunci' => 'pendaftaran', 'sub' => [
            ['label' => 'Verifikasi Pembayaran Formulir', 'route' => 'admin.pembayaran-formulir', 'aktif' => 'admin.pembayaran-formulir', 'kunci' => 'pembayaran_formulir'],
            ['label' => 'Daftar Pendaftaran', 'route' => 'admin.pendaftaran', 'aktif' => 'admin.pendaftaran', 'kunci' => 'pendaftaran'],
            ['label' => 'Belum Melengkapi Formulir', 'route' => 'admin.belum-melengkapi', 'aktif' => 'admin.belum-melengkapi', 'kunci' => 'belum_lengkap'],
        ]],
        ['label' => 'Pembayaran', 'route' => 'admin.pembayaran', 'ikon' => 'wallet', 'aktif' => 'admin.pembayaran*', 'kunci' => 'pembayaran'],
        ['label' => 'Data Siswa', 'route' => 'admin.siswa', 'ikon' => 'users', 'aktif' => 'admin.siswa*', 'kunci' => 'siswa'],
        ['label' => 'Daftar Ulang', 'route' => 'admin.daftar-ulang', 'ikon' => 'refresh', 'aktif' => 'admin.daftar-ulang*', 'kunci' => 'daftar_ulang'],
        ['label' => 'Kegiatan dan Galeri', 'route' => 'admin.kegiatan', 'ikon' => 'image', 'aktif' => 'admin.kegiatan*', 'kunci' => 'kegiatan'],
        ['label' => 'Konten Website', 'route' => 'admin.konten', 'ikon' => 'pencil', 'aktif' => 'admin.konten*', 'kunci' => 'konten'],
        ['label' => 'Analisis Data', 'route' => 'admin.analisis', 'ikon' => 'chart', 'aktif' => 'admin.analisis*', 'kunci' => 'analisis'],
        ['label' => 'Rekapitulasi', 'route' => 'admin.rekapitulasi', 'ikon' => 'download', 'aktif' => 'admin.rekapitulasi*', 'kunci' => 'rekapitulasi'],
        ['label' => 'Pengaturan', 'route' => 'admin.pengaturan', 'ikon' => 'settings', 'aktif' => 'admin.pengaturan*', 'kunci' => 'pengaturan'],
        ['label' => 'Akun Admin', 'route' => 'admin.akun', 'ikon' => 'user', 'aktif' => 'admin.akun*', 'kunci' => 'akun'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul ? $judul.' · ' : '' }}Admin · {{ config('app.name') }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" type="image/jpeg" href="{{ asset('logo-yayasan.jpeg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700|nunito-sans:400,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink antialiased" x-data="{ sidebar: false }">
    <a href="#konten-utama"
       class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-primary-600 focus:px-4 focus:py-2 focus:text-white">
        Lompat ke konten utama
    </a>

    {{-- Lapisan gelap untuk sidebar seluler --}}
    <div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false"
         class="fixed inset-0 z-40 bg-ink/40 desktop:hidden"></div>

    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-[260px] -translate-x-full flex-col border-r border-line bg-surface transition-transform desktop:translate-x-0"
           :class="sidebar ? 'translate-x-0' : '-translate-x-full desktop:translate-x-0'">
        <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-line px-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('logo-yayasan.jpeg') }}" alt="Logo Yayasan Qorina KB/RA Al-Jihad" class="h-9 w-9 rounded-md object-cover">
                <span class="leading-tight">
                    <span class="block font-heading text-small font-semibold text-ink">Qorina Al-Jihad</span>
                    <span class="block text-caption text-ink-muted">Panel Admin</span>
                </span>
            </a>
            <button type="button" class="text-ink-muted desktop:hidden" @click="sidebar = false">
                <span class="sr-only">Tutup menu</span>
                <x-icon name="close" :size="20" />
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-2.5 py-4" aria-label="Navigasi admin">
            <ul class="space-y-1">
                @foreach ($menu as $item)
                    @php $aktif = request()->routeIs($item['aktif']); @endphp
                    <li>
                        <a href="{{ route($item['route']) }}"
                           @class([
                               'flex items-center gap-2.5 rounded-md px-3 py-2.5 text-small font-medium',
                               'bg-primary-50 text-primary-700' => $aktif,
                               'text-ink hover:bg-canvas' => ! $aktif,
                           ])>
                            <x-icon :name="$item['ikon']" :size="18" />
                            <span class="flex-1">{{ $item['label'] }}</span>
                            @if (! empty($lencana[$item['kunci']]))
                                <span class="flex h-5 min-w-5 items-center justify-center rounded-pill bg-danger-600 px-1.5 text-caption font-bold text-white">
                                    {{ $lencana[$item['kunci']] }}
                                </span>
                            @endif
                        </a>

                        @if (! empty($item['sub']) && $aktif)
                            <ul class="mb-1 ml-4 mt-1 space-y-0.5 border-l border-line pl-3">
                                @foreach ($item['sub'] as $sub)
                                    <li>
                                        <a href="{{ route($sub['route']) }}"
                                           @class([
                                               'flex items-center gap-2 rounded-md px-2.5 py-2 text-small',
                                               'font-semibold text-primary-700' => request()->routeIs($sub['aktif']),
                                               'text-ink-muted hover:text-ink' => ! request()->routeIs($sub['aktif']),
                                           ])>
                                            <span class="flex-1">{{ $sub['label'] }}</span>
                                            @if (! empty($lencana[$sub['kunci']]))
                                                <span class="flex h-5 min-w-5 items-center justify-center rounded-pill bg-danger-600 px-1.5 text-caption font-bold text-white">
                                                    {{ $lencana[$sub['kunci']] }}
                                                </span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="shrink-0 border-t border-line p-3">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2 rounded-md px-3 py-2 text-small text-ink-muted hover:bg-canvas">
                <x-icon name="external" :size="16" /> Lihat Situs Publik
            </a>
        </div>
    </aside>

    <div class="desktop:pl-[260px]">
        {{-- Bilah atas --}}
        <header class="sticky top-0 z-30 border-b border-line bg-canvas/95 backdrop-blur" x-data="{ menuUser: false }">
            <div class="flex h-16 items-center gap-3 px-4 sm:px-6">
                <button type="button" class="btn-secondary btn-sm px-2.5 desktop:hidden" @click="sidebar = true">
                    <span class="sr-only">Buka menu</span>
                    <x-icon name="menu" :size="20" />
                </button>

                <form method="GET" action="{{ route('admin.pendaftaran') }}" class="hidden max-w-sm flex-1 sm:block">
                    <label for="cari-atas" class="sr-only">Cari pendaftar</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted">
                            <x-icon name="search" :size="18" />
                        </span>
                        <input id="cari-atas" type="search" name="cari" value="{{ request('cari') }}"
                               placeholder="Cari nama atau nomor registrasi…" class="input pl-10">
                    </div>
                </form>

                <div class="ml-auto flex items-center gap-2">
                    <a href="{{ route('admin.pembayaran.tunai') }}" class="btn-primary btn-sm">
                        <x-icon name="plus" :size="16" />
                        <span class="hidden sm:inline">Catat Pembayaran Tunai</span>
                        <span class="sm:hidden">Tunai</span>
                    </a>

                    <div class="relative" @click.outside="menuUser = false">
                        <button type="button" class="flex items-center gap-2 rounded-md px-2 py-1.5 hover:bg-surface" @click="menuUser = !menuUser" :aria-expanded="menuUser">
                            <span class="flex h-9 w-9 items-center justify-center rounded-pill bg-primary-100 font-semibold text-primary-700">
                                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                            </span>
                            <span class="hidden text-left leading-tight sm:block">
                                <span class="block text-small font-semibold text-ink">{{ auth()->user()->sapaan() }}</span>
                                <span class="block text-caption text-ink-muted">{{ auth()->user()->jabatan_label ?? 'Admin' }}</span>
                            </span>
                            <x-icon name="chevron-down" :size="14" class="text-ink-muted" />
                        </button>
                        <div x-show="menuUser" x-cloak x-transition.opacity
                             class="absolute right-0 mt-2 w-56 rounded-md border border-line bg-surface py-1.5 shadow-card">
                            <a href="{{ route('admin.profil') }}" class="block px-4 py-2.5 text-small hover:bg-primary-50">Profil Saya</a>
                            <a href="{{ route('admin.akun') }}" class="block px-4 py-2.5 text-small hover:bg-primary-50">Akun Admin</a>
                            <div class="my-1 border-t border-line"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-small text-danger-600 hover:bg-danger-50">
                                    <x-icon name="logout" :size="16" /> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main id="konten-utama" class="px-4 py-6 sm:px-6 desktop:px-8">
            <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0 flex-1">
                    @if (! empty($remah))
                        {{ $remah }}
                    @endif
                    <h1 class="break-words text-h2">{{ $judul }}</h1>
                    @if ($deskripsi)
                        <p class="mt-1 max-w-2xl text-body text-ink-muted">{{ $deskripsi }}</p>
                    @endif
                </div>
                @if ($aksi)
                    <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">{{ $aksi }}</div>
                @endif
            </div>

            {{ $slot }}
        </main>
    </div>

    @include('partials.flash-toast')
    @stack('skrip')
</body>
</html>
