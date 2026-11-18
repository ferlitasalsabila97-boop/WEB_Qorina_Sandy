<x-layouts.ortu judul="Beranda Saya">
    <p class="mb-1 text-body text-ink-muted">Halo, Bapak/Ibu</p>
    <p class="-mt-1 mb-5 font-heading text-h2 text-ink">{{ $user->nama }}</p>

    {{-- Kartu status utama --}}
    <section @class([
        'card overflow-hidden',
        'border-warning-700/30' => str_contains($kondisi['badge'], 'warning'),
        'border-primary-600/30' => str_contains($kondisi['badge'], 'primary'),
        'border-danger-600/30' => str_contains($kondisi['badge'], 'danger'),
    ])>
        <div @class([
            'flex flex-wrap items-center gap-2 border-b px-4 py-3 sm:px-5',
            'border-warning-700/20 bg-warning-50' => str_contains($kondisi['badge'], 'warning'),
            'border-primary-600/20 bg-primary-50' => str_contains($kondisi['badge'], 'primary'),
            'border-danger-600/20 bg-danger-50' => str_contains($kondisi['badge'], 'danger'),
            'border-line bg-canvas' => str_contains($kondisi['badge'], 'neutral'),
        ])>
            <span class="text-small font-semibold uppercase tracking-wide text-ink-muted">Status Pendaftaran</span>
            <span class="{{ $kondisi['badge'] }}">
                <x-icon :name="$kondisi['ikon']" :size="16" />
                {{ $kondisi['judul'] }}
            </span>
        </div>
        <div class="card-pad">
            <p class="text-body-lg text-ink">{{ $kondisi['pesan'] }}</p>

            @if ($pendaftaran)
                <div class="mt-3 grid gap-1.5 text-small text-ink-muted">
                    <p>Calon murid: <span class="font-semibold text-ink">{{ $pendaftaran->siswa?->nama }}</span></p>
                    <p>Kelompok: <span class="font-semibold text-ink">{{ $pendaftaran->kelompok?->nama ?? 'Belum dipilih' }}</span></p>
                    <p>Nomor registrasi: <span class="font-semibold text-ink">{{ $pendaftaran->nomor_registrasi }}</span></p>
                </div>
            @endif

            @if ($kondisi['tombol'])
                <a href="{{ $kondisi['tombol']['url'] }}" class="btn-primary mt-4 w-full sm:w-auto">
                    {{ $kondisi['tombol']['label'] }}
                    <x-icon name="arrow-right" :size="18" />
                </a>
            @endif

            <div class="mt-4">
                <x-wa-button label="Butuh bantuan? Chat WhatsApp" />
            </div>
        </div>
    </section>

    {{-- Stepper makro --}}
    <section class="mt-6">
        <h2 class="mb-2.5 text-h4 text-ink">Langkah Pendaftaran</h2>
        <x-stepper-makro :tahap-aktif="$tahap" />
    </section>

    {{-- Pengumuman --}}
    @if ($pengumuman->isNotEmpty())
        <section class="mt-6">
            <h2 class="mb-2.5 text-h4 text-ink">Pengumuman Sekolah</h2>
            <ul class="grid gap-2.5">
                @foreach ($pengumuman as $item)
                    <li class="card card-pad">
                        <p class="font-semibold text-ink">{{ $item->judul }}</p>
                        @if ($item->isi)
                            <p class="mt-1 text-small text-ink-muted">{{ $item->isi }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Pintasan --}}
    <section class="mt-6">
        <h2 class="mb-2.5 text-h4 text-ink">Pintasan</h2>
        <div class="grid gap-2.5 sm:grid-cols-3">
            <a href="{{ route('info-pendaftaran') }}" class="card flex items-center gap-3 p-4 hover:border-primary-600/40">
                <span class="flex h-10 w-10 items-center justify-center rounded-pill bg-primary-50 text-primary-700">
                    <x-icon name="document" :size="20" />
                </span>
                <div>
                    <p class="font-semibold text-ink">Info Pendaftaran</p>
                    <p class="text-caption text-ink-muted">Syarat, biaya, jadwal</p>
                </div>
            </a>
            <a href="{{ route('galeri') }}" class="card flex items-center gap-3 p-4 hover:border-primary-600/40">
                <span class="flex h-10 w-10 items-center justify-center rounded-pill bg-primary-50 text-primary-700">
                    <x-icon name="image" :size="20" />
                </span>
                <div>
                    <p class="font-semibold text-ink">Galeri Kegiatan</p>
                    <p class="text-caption text-ink-muted">Cuplikan aktivitas anak</p>
                </div>
            </a>
            <a href="{{ route('ortu.akun') }}" class="card flex items-center gap-3 p-4 hover:border-primary-600/40">
                <span class="flex h-10 w-10 items-center justify-center rounded-pill bg-primary-50 text-primary-700">
                    <x-icon name="user" :size="20" />
                </span>
                <div>
                    <p class="font-semibold text-ink">Akun dan Bantuan</p>
                    <p class="text-caption text-ink-muted">Profil, kata sandi, FAQ</p>
                </div>
            </a>
        </div>
    </section>
</x-layouts.ortu>
