@php
    $inisial = fn (string $nama) => collect(explode(' ', $nama))->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
@endphp

<x-layouts.public judul="Profil Yayasan">
    <div class="mx-auto max-w-public px-4 py-10 sm:px-6 desktop:py-14">
        <header class="max-w-3xl">
            <p class="text-small font-semibold uppercase tracking-wide text-primary-700">Tentang Kami</p>
            <h1 class="mt-2 text-h1 desktop:text-h1-lg">Profil Yayasan Qorina KB/RA Al-Jihad</h1>
            <p class="mt-3 text-body-lg text-ink-muted">
                Lembaga pendidikan anak usia dini di Samarinda yang menaungi Kelompok Bermain (KB) serta Raudhatul Athfal (RA A dan RA B).
            </p>
        </header>

        <section class="mt-10 grid gap-4 desktop:grid-cols-2">
            <div class="card card-pad">
                <h2 class="text-h3 text-ink">Sejarah Yayasan</h2>
                <div class="mt-3 space-y-3 text-body text-ink-muted">
                    @forelse (preg_split('/\r\n|\r|\n/', $sejarah, -1, PREG_SPLIT_NO_EMPTY) as $paragraf)
                        <p>{{ $paragraf }}</p>
                    @empty
                        <p>Sejarah yayasan belum diisi.</p>
                    @endforelse
                </div>
            </div>

            <div class="grid gap-4">
                <div class="card card-pad">
                    <h2 class="text-h3 text-ink">Visi</h2>
                    <p class="mt-2 text-body text-ink-muted">{{ $visi ?: 'Visi yayasan belum diisi.' }}</p>
                </div>
                <div class="card card-pad">
                    <h2 class="text-h3 text-ink">Misi</h2>
                    @if ($misi)
                        <ol class="mt-2 space-y-2">
                            @foreach ($misi as $i => $butir)
                                <li class="flex items-start gap-2.5 text-body text-ink-muted">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-pill bg-primary-50 text-caption font-bold text-primary-700">{{ $i + 1 }}</span>
                                    <span>{{ $butir }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="mt-2 text-body text-ink-muted">Misi yayasan belum diisi.</p>
                    @endif
                </div>
            </div>
        </section>

        <section class="mt-10">
            <h2 class="text-h2">Legalitas dan Naungan</h2>
            <div class="mt-3 banner-info">
                <x-icon name="document" :size="20" class="mt-0.5" />
                <p class="text-small">{{ $legalitas ?: 'Keterangan legalitas belum diisi.' }}</p>
            </div>
        </section>

        <section class="mt-10">
            <h2 class="text-h2">Tim Pendidik</h2>
            <p class="mt-1 text-body text-ink-muted">Guru dan tenaga pendidik yang mendampingi putra-putri Bapak/Ibu.</p>

            @if ($guru->isEmpty())
                <div class="mt-4">
                    <x-empty-state judul="Tim pendidik segera ditampilkan" ikon="users">
                        Data guru akan tampil setelah diisi oleh admin sekolah.
                    </x-empty-state>
                </div>
            @else
                <div class="mt-5 grid grid-cols-2 gap-4 tablet:grid-cols-3 desktop:grid-cols-4">
                    @foreach ($guru as $orang)
                        <article class="card card-pad text-center">
                            @if ($orang->fotoUrl())
                                <img src="{{ $orang->fotoUrl() }}" alt="{{ $orang->nama }}"
                                     loading="lazy" class="mx-auto h-24 w-24 rounded-pill border border-line object-cover">
                            @else
                                <span class="mx-auto flex h-24 w-24 items-center justify-center rounded-pill bg-primary-50 font-heading text-h2 text-primary-700">
                                    {{ $inisial($orang->nama) }}
                                </span>
                            @endif
                            <p class="mt-3 font-semibold text-ink">{{ $orang->nama }}</p>
                            <p class="text-small text-ink-muted">{{ $orang->jabatan }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="mt-10 rounded-lg border border-primary-600/20 bg-primary-50 p-6 text-center">
            <h2 class="text-h3 text-primary-700">Ingin bergabung bersama kami?</h2>
            <div class="mt-4 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="btn-primary sm:w-auto">Daftar Sekarang</a>
                <a href="{{ route('info-pendaftaran') }}" class="btn-secondary sm:w-auto">Info Pendaftaran</a>
            </div>
        </div>
    </div>
</x-layouts.public>
