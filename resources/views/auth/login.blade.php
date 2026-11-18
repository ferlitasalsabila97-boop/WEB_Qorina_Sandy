<x-layouts.auth judul="Masuk">
    <div class="mb-6">
        <h1 class="text-h2">Masuk ke Akun</h1>
        <p class="mt-1 text-body text-ink-muted">Silakan masuk untuk melanjutkan pendaftaran putra-putri Bapak/Ibu.</p>
    </div>

    {{-- Tab --}}
    <div class="mb-6 grid grid-cols-2 gap-1 rounded-md bg-disabled p-1" role="tablist">
        <a href="{{ route('login') }}" role="tab" aria-selected="true"
           class="rounded-md bg-surface px-4 py-2.5 text-center text-small font-semibold text-primary-700 shadow-soft">
            Masuk
        </a>
        <a href="{{ route('register') }}" role="tab" aria-selected="false"
           class="rounded-md px-4 py-2.5 text-center text-small font-semibold text-ink-muted hover:text-ink">
            Daftar Akun
        </a>
    </div>

    @if (session('status'))
        <div class="mb-4">
            <x-banner type="success">{{ session('status') }}</x-banner>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{ lihat: false }">
        @csrf

        <x-field name="email" label="Email" type="email" required autocomplete="username"
                 placeholder="nama@contoh.com" hint="Gunakan email yang Bapak/Ibu daftarkan." />

        <div>
            <label for="password" class="field-label">Kata sandi</label>
            <div class="relative">
                <input id="password" name="password" :type="lihat ? 'text' : 'password'" required
                       autocomplete="current-password"
                       @class(['input pr-24', 'input-error' => $errors->has('password')])>
                <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2.5 py-1.5 text-small font-semibold text-primary-700 hover:bg-primary-50"
                        @click="lihat = !lihat" :aria-label="lihat ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                    <span x-text="lihat ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
                </button>
            </div>
            @error('password')
                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
            @enderror
        </div>

        <div class="flex items-center justify-between gap-3">
            <label class="flex items-center gap-2 text-small text-ink-muted">
                <input type="checkbox" name="remember" class="rounded border-line-strong text-primary-600 focus:ring-primary-600">
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}" class="text-small link">Lupa kata sandi?</a>
        </div>

        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>

    <p class="mt-6 text-center text-small text-ink-muted">
        Belum punya akun?
        <a href="{{ route('register') }}" class="link">Daftar Akun</a>
    </p>
</x-layouts.auth>
