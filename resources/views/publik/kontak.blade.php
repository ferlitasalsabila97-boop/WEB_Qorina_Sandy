<x-layouts.public judul="Kontak">
    <div class="mx-auto max-w-public px-4 py-10 sm:px-6 desktop:py-14">
        <header class="max-w-3xl">
            <p class="text-small font-semibold uppercase tracking-wide text-primary-700">Hubungi Kami</p>
            <h1 class="mt-2 text-h1 desktop:text-h1-lg">Kontak dan Lokasi</h1>
            <p class="mt-3 text-body-lg text-ink-muted">
                Bapak/Ibu dapat menghubungi kami pada jam layanan, atau langsung mengirim pesan melalui WhatsApp.
            </p>
        </header>

        <div class="mt-8 grid gap-6 desktop:grid-cols-[1fr_1.1fr]">
            <div class="grid gap-4">
                <div class="card card-pad">
                    <h2 class="text-h3">Alamat</h2>
                    <div class="mt-2 flex items-start gap-2.5 text-body text-ink-muted">
                        <x-icon name="map-pin" :size="20" class="mt-0.5 text-primary-700" />
                        <p>{{ $alamat ?: 'Alamat belum diisi.' }}</p>
                    </div>
                </div>

                <div class="card card-pad">
                    <h2 class="text-h3">Telepon dan Email</h2>
                    <ul class="mt-2 space-y-2 text-body">
                        @if ($telepon)
                            <li class="flex items-center gap-2.5">
                                <x-icon name="phone" :size="18" class="text-primary-700" />
                                <a href="tel:{{ preg_replace('/\s+/', '', $telepon) }}" class="link">{{ $telepon }}</a>
                            </li>
                        @endif
                        @if ($email)
                            <li class="flex items-center gap-2.5">
                                <x-icon name="mail" :size="18" class="text-primary-700" />
                                <a href="mailto:{{ $email }}" class="link">{{ $email }}</a>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="card card-pad">
                    <h2 class="text-h3">Jam Layanan</h2>
                    <p class="mt-2 flex items-center gap-2.5 text-body text-ink-muted">
                        <x-icon name="clock" :size="18" class="text-primary-700" />
                        {{ $jamLayanan ?: 'Jam layanan belum diisi.' }}
                    </p>
                </div>

                <div class="grid gap-2 sm:grid-cols-2">
                    <x-wa-button label="Chat WhatsApp" varian="primary" />
                    <a href="{{ route('info-pendaftaran') }}" class="btn-secondary">Info Pendaftaran</a>
                </div>
            </div>

            <div class="card overflow-hidden">
                @if ($petaEmbed)
                    <div class="aspect-[4/3] w-full [&>iframe]:h-full [&>iframe]:w-full">
                        {!! $petaEmbed !!}
                    </div>
                @else
                    <div class="flex aspect-[4/3] flex-col items-center justify-center gap-3 bg-primary-50 p-6 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-pill bg-surface text-primary-700 shadow-soft">
                            <x-icon name="map-pin" :size="28" />
                        </span>
                        <p class="max-w-xs text-small text-ink-muted">
                            Peta lokasi akan tampil di sini setelah admin mengisi tautan peta pada menu Pengaturan.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.public>
