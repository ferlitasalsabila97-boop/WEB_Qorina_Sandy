<x-layouts.auth judul="Atur Kata Sandi Baru">
    <div class="mb-6">
        <h1 class="text-h2">Atur Kata Sandi Baru</h1>
        <p class="mt-1 text-body text-ink-muted">Buat kata sandi baru minimal 8 karakter.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4" x-data="{ lihat: false }">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-field name="email" label="Email" type="email" required autocomplete="username"
                 :value="$request->email" />

        <div>
            <label for="password" class="field-label">Kata sandi baru</label>
            <div class="relative">
                <input id="password" name="password" :type="lihat ? 'text' : 'password'" required
                       autocomplete="new-password" minlength="8"
                       @class(['input pr-24', 'input-error' => $errors->has('password')])>
                <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2.5 py-1.5 text-small font-semibold text-primary-700 hover:bg-primary-50"
                        @click="lihat = !lihat">
                    <span x-text="lihat ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
                </button>
            </div>
            @error('password')
                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="field-label">Ulangi kata sandi baru</label>
            <input id="password_confirmation" name="password_confirmation" :type="lihat ? 'text' : 'password'"
                   required autocomplete="new-password" class="input">
        </div>

        <button type="submit" class="btn-primary w-full">Simpan Kata Sandi</button>
    </form>

    <p class="mt-4 text-center text-small text-ink-muted">
        <a href="{{ route('login') }}" class="link">Kembali ke Masuk</a>
    </p>
</x-layouts.auth>
