<x-layouts.auth judul="Daftar Akun">
    <div class="mb-6">
        <h1 class="text-h2">Daftar Akun</h1>
        <p class="mt-1 text-body text-ink-muted">Satu akun untuk seluruh proses pendaftaran. Gratis, tanpa verifikasi email.</p>
    </div>

    {{-- Tab --}}
    <div class="mb-6 grid grid-cols-2 gap-1 rounded-md bg-disabled p-1" role="tablist">
        <a href="{{ route('login') }}" role="tab" aria-selected="false"
           class="rounded-md px-4 py-2.5 text-center text-small font-semibold text-ink-muted hover:text-ink">
            Masuk
        </a>
        <a href="{{ route('register') }}" role="tab" aria-selected="true"
           class="rounded-md bg-surface px-4 py-2.5 text-center text-small font-semibold text-primary-700 shadow-soft">
            Daftar Akun
        </a>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4"
          x-data="{ lihat: false, sandi: '' }">
        @csrf

        <x-field name="nama" label="Nama lengkap" required autocomplete="name"
                 placeholder="Contoh: Ibu Siti Aminah" />

        <x-field name="no_whatsapp" label="Nomor WhatsApp" type="tel" inputmode="tel" required
                 autocomplete="tel" placeholder="0812xxxxxxxx"
                 hint="Nomor ini dipakai sekolah untuk menghubungi Bapak/Ibu. Boleh nomor yang sama dengan pasangan." />

        <x-field name="email" label="Email" type="email" required autocomplete="username"
                 placeholder="nama@contoh.com"
                 hint="Email dipakai untuk masuk ke akun." />

        <div>
            <label for="password" class="field-label">Kata sandi</label>
            <div class="relative">
                <input id="password" name="password" x-model="sandi" :type="lihat ? 'text' : 'password'"
                       required autocomplete="new-password" minlength="8"
                       @class(['input pr-24', 'input-error' => $errors->has('password')])>
                <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2.5 py-1.5 text-small font-semibold text-primary-700 hover:bg-primary-50"
                        @click="lihat = !lihat" aria-label="Tampilkan atau sembunyikan kata sandi">
                    <span x-text="lihat ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
                </button>
            </div>

            {{-- Indikator kekuatan sederhana --}}
            <div class="mt-2 flex items-center gap-2" x-show="sandi.length > 0" x-cloak>
                <div class="h-1.5 flex-1 overflow-hidden rounded-pill bg-disabled">
                    <div class="h-full rounded-pill transition-all"
                         :class="sandi.length < 8 ? 'bg-danger-600 w-1/4' : (sandi.length < 12 ? 'bg-warning-700 w-2/4' : 'bg-primary-600 w-full')"></div>
                </div>
                <span class="text-caption text-ink-muted"
                      x-text="sandi.length < 8 ? 'Terlalu pendek' : (sandi.length < 12 ? 'Cukup' : 'Kuat')"></span>
            </div>

            <p class="field-hint">Minimal 8 karakter.</p>
            @error('password')
                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="field-label">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" :type="lihat ? 'text' : 'password'"
                   required autocomplete="new-password"
                   @class(['input', 'input-error' => $errors->has('password_confirmation')])>
            @error('password_confirmation')
                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full">Buat Akun</button>

        <p class="text-center text-caption text-ink-muted">
            Dengan membuat akun, Bapak/Ibu menyetujui data digunakan untuk proses pendaftaran di sekolah.
        </p>
    </form>

    <p class="mt-6 text-center text-small text-ink-muted">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="link">Masuk</a>
    </p>
</x-layouts.auth>
