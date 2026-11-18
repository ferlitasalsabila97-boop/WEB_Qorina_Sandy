<x-layouts.ortu judul="Akun dan Bantuan">
    <div class="grid gap-4 desktop:grid-cols-2">
        <section class="card card-pad">
            <h2 class="text-h4">Profil</h2>
            <p class="mt-1 text-small text-ink-muted">Nama dan nomor WhatsApp dipakai sekolah untuk menghubungi Bapak/Ibu.</p>

            <form method="POST" action="{{ route('ortu.akun.update') }}" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')

                <x-field name="nama" label="Nama lengkap" required :value="$user->nama" autocomplete="name" />
                <x-field name="email" label="Email" type="email" required :value="$user->email" autocomplete="username"
                         hint="Email dipakai untuk masuk ke akun." />
                <x-field name="no_whatsapp" label="Nomor WhatsApp" type="tel" inputmode="tel" required
                         :value="$user->no_whatsapp" autocomplete="tel" />

                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </form>
        </section>

        <section class="card card-pad">
            <h2 class="text-h4">Keamanan</h2>
            <p class="mt-1 text-small text-ink-muted">Ganti kata sandi secara berkala. Minimal 8 karakter.</p>

            <form method="POST" action="{{ route('ortu.akun.kata-sandi') }}" class="mt-4 space-y-4"
                  x-data="{ lihat: false }">
                @csrf
                @method('PUT')

                <div>
                    <label for="password_lama" class="field-label">Kata sandi lama</label>
                    <input id="password_lama" name="password_lama" :type="lihat ? 'text' : 'password'" required
                           autocomplete="current-password"
                           @class(['input', 'input-error' => $errors->has('password_lama')])>
                    @error('password_lama')
                        <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="field-label">Kata sandi baru</label>
                    <div class="relative">
                        <input id="password" name="password" :type="lihat ? 'text' : 'password'" required
                               autocomplete="new-password" minlength="8"
                               @class(['input pr-24', 'input-error' => $errors->has('password')])>
                        <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2.5 py-1.5 text-small font-semibold text-primary-700 hover:bg-primary-50"
                                @click="lihat = !lihat" aria-label="Tampilkan atau sembunyikan kata sandi">
                            <span x-text="lihat ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="field-label">Ulangi kata sandi baru</label>
                    <input id="password_confirmation" name="password_confirmation" :type="lihat ? 'text' : 'password'" required
                           autocomplete="new-password" class="input">
                </div>

                <button type="submit" class="btn-secondary">Ganti Kata Sandi</button>
            </form>
        </section>
    </div>

    <section class="card card-pad mt-4">
        <h2 class="text-h4">Bantuan</h2>
        <p class="mt-1 text-small text-ink-muted">Jam layanan: {{ $jamLayanan ?: '—' }}</p>

        <div class="mt-3 divide-y divide-line overflow-hidden rounded-md border border-line">
            @foreach ($faq as $item)
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-3 py-3 text-small font-semibold text-ink hover:bg-canvas">
                        <span>{{ $item->pertanyaan }}</span>
                        <span class="text-ink-muted transition-transform group-open:rotate-180">
                            <x-icon name="chevron-down" :size="18" />
                        </span>
                    </summary>
                    <p class="px-3 pb-3 text-small text-ink-muted">{{ $item->jawaban }}</p>
                </details>
            @endforeach
        </div>

        <div class="mt-4 flex flex-col gap-2 sm:flex-row">
            <x-wa-button label="Chat WhatsApp" varian="primary" class="sm:w-auto" />
            <a href="{{ route('faq') }}" class="btn-secondary sm:w-auto">Lihat Semua FAQ</a>
        </div>
    </section>

    <section class="mt-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-danger w-full sm:w-auto">
                <x-icon name="logout" :size="18" /> Keluar dari Akun
            </button>
        </form>
    </section>
</x-layouts.ortu>
