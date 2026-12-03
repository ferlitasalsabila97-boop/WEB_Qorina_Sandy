@props(['judul' => null])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul ? $judul.' · ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo-yayasan.jpeg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700|nunito-sans:400,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink antialiased">
    <div class="grid min-h-screen desktop:grid-cols-2">
        {{-- Panel merek --}}
        <aside class="relative hidden flex-col justify-between overflow-hidden bg-primary-700 p-10 text-white desktop:flex">
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-pill bg-white/5"></div>
            <div class="absolute -bottom-24 -left-10 h-72 w-72 rounded-pill bg-white/5"></div>

            <a href="{{ route('beranda') }}" class="relative flex items-center gap-3">
                <img src="{{ asset('logo-yayasan.jpeg') }}" alt="Logo Yayasan Qorina KB/RA Al-Jihad" class="h-11 w-11 rounded-md object-cover">
                <span class="leading-tight">
                    <span class="block font-heading text-body font-semibold">Qorina KB/RA Al-Jihad</span>
                    <span class="block text-caption text-white/70">Samarinda</span>
                </span>
            </a>

            <div class="relative max-w-md">
                <h2 class="font-heading text-h2-lg">Pendaftaran online yang mudah dan jelas.</h2>
                <p class="mt-3 text-body text-white/80">
                    Buat akun, bayar biaya formulir, lengkapi data, dan pantau status pendaftaran putra-putri Bapak/Ibu dari mana saja.
                </p>
                <ul class="mt-6 space-y-3 text-small text-white/85">
                    <li class="flex items-center gap-2.5">
                        <x-icon name="check-circle" :size="18" /> Status pendaftaran selalu terlihat
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-icon name="check-circle" :size="18" /> Formulir dapat disimpan dan dilanjutkan nanti
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-icon name="check-circle" :size="18" /> Bantuan langsung lewat WhatsApp sekolah
                    </li>
                </ul>
            </div>

            <p class="relative text-caption text-white/60">&copy; {{ now()->year }} Yayasan Qorina KB/RA Al-Jihad</p>
        </aside>

        {{-- Formulir --}}
        <main class="flex flex-col px-4 py-8 sm:px-8 desktop:justify-center desktop:px-16">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-6 flex items-center justify-between gap-3 desktop:hidden">
                    <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('logo-yayasan.jpeg') }}" alt="Logo Yayasan Qorina KB/RA Al-Jihad" class="h-10 w-10 rounded-md object-cover">
                        <span class="font-heading text-small font-semibold text-ink">Qorina KB/RA Al-Jihad</span>
                    </a>
                    <a href="{{ route('beranda') }}" class="text-small text-ink-muted hover:text-ink">Beranda</a>
                </div>

                {{ $slot }}

                <p class="mt-8 text-center text-caption text-ink-muted">
                    Butuh bantuan? <a href="{{ route('kontak') }}" class="link">Hubungi sekolah</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>
