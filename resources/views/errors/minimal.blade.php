<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:500,600,700|nunito-sans:400,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-canvas text-ink antialiased">
    <main class="mx-auto flex min-h-screen max-w-xl flex-col justify-center px-4 py-12 sm:px-6">
        <a href="{{ url('/') }}" class="mb-8 flex items-center gap-2.5">
            <span class="flex h-10 w-10 items-center justify-center rounded-md bg-primary-600 font-heading text-body font-semibold text-white">AJ</span>
            <span class="leading-tight">
                <span class="block font-heading text-body font-semibold text-ink">Qorina KB/RA Al-Jihad</span>
                <span class="block text-caption text-ink-muted">Samarinda</span>
            </span>
        </a>

        <div class="card card-pad">
            <p class="font-heading text-h1-lg text-primary-700">@yield('kode')</p>
            <h1 class="mt-2 text-h2">@yield('judul')</h1>
            <div class="mt-3 space-y-2 text-body text-ink-muted">
                @yield('pesan')
            </div>

            <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                @yield('aksi')
                <a href="{{ url('/') }}" class="btn-secondary sm:w-auto">Kembali ke Beranda</a>
            </div>
        </div>

        <p class="mt-6 text-center text-caption text-ink-muted">
            Butuh bantuan? Hubungi sekolah pada jam layanan.
        </p>
    </main>
</body>
</html>
