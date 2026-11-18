<x-layouts.auth judul="Lupa Kata Sandi">
    <div class="mb-6">
        <h1 class="text-h2">Lupa Kata Sandi</h1>
        <p class="mt-1 text-body text-ink-muted">
            Masukkan email yang Bapak/Ibu pakai saat mendaftar. Kami akan mengirim tautan untuk mengatur kata sandi baru.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-4">
            <x-banner type="success">{{ session('status') }}</x-banner>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-field name="email" label="Email" type="email" required autocomplete="username" autofocus
                 placeholder="nama@contoh.com" />

        <button type="submit" class="btn-primary w-full">Kirim Tautan Atur Ulang</button>
    </form>

    <div class="mt-4 flex flex-col gap-1 text-center text-small text-ink-muted">
        <a href="{{ route('login') }}" class="link">Kembali ke Masuk</a>
        <a href="{{ route('kontak') }}" class="link">Atau hubungi admin lewat WhatsApp</a>
    </div>
</x-layouts.auth>
