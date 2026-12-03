@php
    use App\Models\Pengaturan;

    $kuotaMenipis = $kelompok->first(fn ($k) => $k->menipis($tahunAjaran));
    $semuaPenuh = $kelompok->isNotEmpty() && $kelompok->every(fn ($k) => $k->penuh($tahunAjaran));
    $daftarAktif = $dibuka && ! $semuaPenuh;
@endphp

<x-layouts.public>
    {{-- Banner status pendaftaran --}}
    @if (! $dibuka)
        <div class="border-b border-line bg-status-neutral-bg">
            <div class="mx-auto flex max-w-public items-center gap-2.5 px-4 py-3 text-small font-medium text-status-neutral sm:px-6">
                <x-icon name="info" :size="18" />
                Pendaftaran tahun ajaran {{ $tahunAjaran }} sedang ditutup. Silakan hubungi sekolah untuk informasi lebih lanjut.
            </div>
        </div>
    @elseif ($kuotaMenipis)
        <div class="border-b border-warning-700/20 bg-warning-50">
            <div class="mx-auto flex max-w-public items-center gap-2.5 px-4 py-3 text-small font-medium text-warning-700 sm:px-6">
                <x-icon name="alert" :size="18" />
                Kuota {{ $kuotaMenipis->nama }} tinggal {{ $kuotaMenipis->sisaKuota($tahunAjaran) }}. Segera lengkapi pendaftaran Bapak/Ibu.
            </div>
        </div>
    @else
        <div class="border-b border-primary-600/20 bg-primary-50">
            <div class="mx-auto flex max-w-public items-center gap-2.5 px-4 py-3 text-small font-medium text-primary-700 sm:px-6">
                <x-icon name="check-circle" :size="18" />
                Pendaftaran tahun ajaran {{ $tahunAjaran }} telah dibuka.
            </div>
        </div>
    @endif

    {{-- Hero --}}
    <section class="mx-auto grid max-w-public items-center gap-8 px-4 py-10 sm:px-6 desktop:grid-cols-2 desktop:gap-12 desktop:py-16">
        <div>
            <p class="mb-3 inline-flex items-center gap-2 rounded-pill bg-primary-50 px-3 py-1.5 text-small font-semibold text-primary-700">
                <x-icon name="badge" :size="16" />
                {{ $akreditasi ?: 'KB & RA' }}
            </p>
            <h1 class="text-h1 text-ink desktop:text-h1-lg">
                {{ $heroJudul }}
            </h1>
            <p class="mt-4 max-w-xl text-body-lg text-ink-muted">
                {{ $heroSubjudul }}
            </p>

            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                @auth
                    <a href="{{ route('ortu.pendaftaran') }}" class="btn-primary sm:w-auto">Lanjutkan Pendaftaran</a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary sm:w-auto">Daftar Sekarang</a>
                @endauth
                <a href="{{ route('program') }}" class="btn-secondary sm:w-auto">Lihat Program</a>
            </div>

            @if (! $daftarAktif && ! $dibuka)
                <p class="mt-3 text-small text-ink-muted">
                    Pendaftaran ditutup.
                    <a href="{{ route('kontak') }}" class="link">Hubungi Sekolah</a>
                </p>
            @endif
        </div>

        <div class="relative">
            <div class="aspect-[4/3] overflow-hidden rounded-lg border border-line bg-primary-50">
                <div class="flex h-full flex-col items-center justify-center gap-3 p-6 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-pill bg-surface text-primary-700 shadow-soft">
                        <x-icon name="camera" :size="30" />
                    </span>
                    <p class="max-w-xs text-small text-ink-muted">
                        Foto kegiatan anak akan tampil di sini setelah diunggah melalui menu Kegiatan dan Galeri.
                    </p>
                </div>
            </div>
            <div class="absolute -bottom-4 left-4 rounded-md border border-line bg-surface px-4 py-3 shadow-card sm:left-6">
                <p class="text-caption uppercase tracking-wide text-ink-muted">Tahun ajaran</p>
                <p class="font-heading text-h4 text-primary-700">{{ $tahunAjaran }}</p>
            </div>
        </div>
    </section>

    {{-- Kelompok usia --}}
    <section class="border-y border-line bg-surface">
        <div class="mx-auto max-w-public px-4 py-10 sm:px-6 desktop:py-14">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-h2">Kelompok Usia</h2>
                    <p class="mt-1 text-body text-ink-muted">Sisa kuota diperbarui berdasarkan pendaftar yang sudah diterima.</p>
                </div>
                <a href="{{ route('info-pendaftaran') }}" class="btn-text">Info pendaftaran &amp; biaya</a>
            </div>

            <div class="grid gap-4 tablet:grid-cols-3">
                @foreach ($kelompok as $k)
                    @php
                        $sisa = $k->sisaKuota($tahunAjaran);
                        $terisi = min($k->kuota, $k->terisi($tahunAjaran));
                        $persen = $k->kuota > 0 ? round($terisi / $k->kuota * 100) : 0;
                    @endphp
                    <article class="card card-pad flex flex-col">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="text-h3 text-ink">{{ $k->nama }}</h3>
                                <p class="text-small text-ink-muted">{{ $k->rentang_usia }} · {{ $k->naungan }}</p>
                            </div>
                            @if ($k->penuh($tahunAjaran))
                                <span class="badge-neutral"><x-icon name="info" :size="16" /> Penuh</span>
                            @elseif ($k->menipis($tahunAjaran))
                                <span class="badge-warning"><x-icon name="alert" :size="16" /> Kuota menipis</span>
                            @endif
                        </div>

                        <div class="mt-4">
                            <div class="mb-1.5 flex items-center justify-between text-small">
                                <span class="font-semibold text-ink">Sisa {{ $sisa }} dari {{ $k->kuota }}</span>
                                <span class="text-ink-muted">terisi {{ $terisi }}</span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-pill bg-disabled" role="img" aria-label="Kuota terisi {{ $terisi }} dari {{ $k->kuota }}">
                                <div @class(['h-full rounded-pill', 'bg-warning-700' => $persen >= 80 && $persen < 100, 'bg-primary-600' => $persen < 80, 'bg-status-neutral' => $persen >= 100])
                                     style="width: {{ max(3, $persen) }}%"></div>
                            </div>
                        </div>

                        <a href="{{ route('program') }}#{{ \Illuminate\Support\Str::slug($k->nama) }}" class="btn-text mt-4">
                            Lihat program
                            <x-icon name="arrow-right" :size="16" />
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Sambutan --}}
    @if ($sambutan)
        <section class="mx-auto grid max-w-public gap-8 px-4 py-10 sm:px-6 desktop:grid-cols-[280px_1fr] desktop:py-14">
            <div class="text-center desktop:text-left">
                <div class="mx-auto aspect-square w-full max-w-[280px] overflow-hidden rounded-lg border border-line bg-primary-50 desktop:mx-0">
                    <div class="flex h-full items-center justify-center text-primary-700">
                        <x-icon name="user" :size="56" />
                    </div>
                </div>
                <p class="mt-3 font-heading text-h4 text-ink">Kepala Sekolah</p>
                <p class="text-small text-ink-muted">Yayasan Qorina KB/RA Al-Jihad</p>
            </div>
            <div>
                <h2 class="text-h2">Sambutan Kepala Sekolah</h2>
                <div class="mt-3 space-y-3 text-body leading-relaxed text-ink-muted">
                    @foreach (preg_split('/\r\n|\r|\n/', $sambutan, -1, PREG_SPLIT_NO_EMPTY) as $paragraf)
                        <p>{{ $paragraf }}</p>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Alur pendaftaran --}}
    <section class="border-y border-line bg-surface">
        <div class="mx-auto max-w-public px-4 py-10 sm:px-6 desktop:py-14">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-h2">Alur Pendaftaran</h2>
                    <p class="mt-1 text-body text-ink-muted">Empat tahap, dikerjakan dari mana saja lewat ponsel.</p>
                </div>
                <a href="{{ route('info-pendaftaran') }}" class="btn-text">Lihat detail</a>
            </div>

            <ol class="grid gap-4 tablet:grid-cols-2 desktop:grid-cols-4">
                @foreach ([
                    ['Bayar Biaya Formulir', 'Transfer Rp'.number_format(Pengaturan::angka('biaya_formulir', 20000), 0, ',', '.').' lalu unggah bukti pembayaran.'],
                    ['Isi Formulir dan Dokumen', 'Lengkapi data calon murid, orang tua/wali, dan unggah empat dokumen.'],
                    ['Status dan Verifikasi', 'Sekolah memeriksa data. Bila ada yang kurang, Bapak/Ibu dapat memperbaiki.'],
                    ['Uang Pangkal', 'Setelah diterima, pilih pembayaran lunas atau cicilan maksimal '.Pengaturan::angka('maks_cicilan', 6).' bulan.'],
                ] as $i => $tahap)
                    <li class="card card-pad">
                        <span class="flex h-9 w-9 items-center justify-center rounded-pill bg-primary-600 text-small font-bold text-white">{{ $i + 1 }}</span>
                        <h3 class="mt-3 text-h4 text-ink">{{ $tahap[0] }}</h3>
                        <p class="mt-1 text-small text-ink-muted">{{ $tahap[1] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Galeri --}}
    @if ($kegiatan->isNotEmpty())
        <section class="mx-auto max-w-public px-4 py-10 sm:px-6 desktop:py-14">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <h2 class="text-h2">Galeri Kegiatan</h2>
                <a href="{{ route('galeri') }}" class="btn-text">Lihat semua</a>
            </div>
            <div class="grid gap-4 tablet:grid-cols-3">
                @foreach ($kegiatan->take(3) as $item)
                    <a href="{{ route('galeri.detail', $item) }}" class="group">
                        <div class="aspect-[4/3] overflow-hidden rounded-lg border border-line bg-primary-50">
                            @if ($item->fotoUtama())
                                <img src="{{ $item->fotoUtama()->url() }}" alt="{{ $item->judul }}"
                                     loading="lazy" class="h-full w-full object-cover transition-transform duration-200 group-hover:scale-[1.02]">
                            @else
                                <div class="flex h-full items-center justify-center text-primary-700">
                                    <x-icon name="image" :size="36" />
                                </div>
                            @endif
                        </div>
                        <p class="mt-2.5 font-semibold text-ink">{{ $item->judul }}</p>
                        <p class="text-small text-ink-muted">{{ $item->tanggal->translatedFormat('j F Y') }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Pengumuman --}}
    @if ($pengumuman->isNotEmpty())
        <section class="border-y border-line bg-surface">
            <div class="mx-auto max-w-public px-4 py-10 sm:px-6">
                <h2 class="mb-4 text-h2">Pengumuman</h2>
                <ul class="grid gap-3">
                    @foreach ($pengumuman as $item)
                        <li class="card card-pad">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-pill bg-primary-50 text-primary-700">
                                    <x-icon name="bell" :size="18" />
                                </span>
                                <div>
                                    <p class="font-semibold text-ink">{{ $item->judul }}</p>
                                    @if ($item->isi)
                                        <p class="mt-1 text-small text-ink-muted">{{ $item->isi }}</p>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- CTA --}}
    <section class="mx-auto max-w-public px-4 py-10 sm:px-6 desktop:py-14">
        <div class="rounded-lg border border-primary-600/20 bg-primary-50 p-6 text-center desktop:p-10">
            <h2 class="text-h2 text-primary-700">Siap mendaftarkan putra-putri Bapak/Ibu?</h2>
            <p class="mx-auto mt-2 max-w-xl text-body text-ink-muted">
                Buat akun, bayar biaya formulir, lalu lengkapi data dari rumah. Kami siap membantu bila ada kesulitan.
            </p>
            <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                @auth
                    <a href="{{ route('ortu.pendaftaran') }}" class="btn-primary sm:w-auto">Buka Pendaftaran</a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary sm:w-auto">Daftar Sekarang</a>
                @endauth
                <x-wa-button label="Chat WhatsApp" class="sm:w-auto" />
            </div>
        </div>
    </section>
</x-layouts.public>
