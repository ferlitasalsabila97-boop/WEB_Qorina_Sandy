@php use App\Models\Pengaturan; @endphp

<x-layouts.public judul="Program">
    <div class="mx-auto max-w-public px-4 py-10 sm:px-6 desktop:py-14">
        <header class="max-w-3xl">
            <p class="text-small font-semibold uppercase tracking-wide text-primary-700">Program Pendidikan</p>
            <h1 class="mt-2 text-h1 desktop:text-h1-lg">Tiga kelompok, satu tujuan: anak tumbuh ceria dan berakhlak</h1>
            <p class="mt-3 text-body-lg text-ink-muted">
                Kami menyesuaikan kegiatan dengan usia dan tahap perkembangan anak. Pilih kelompok yang sesuai, atau tanyakan kepada kami bila masih ragu.
            </p>
        </header>

        <section class="mt-8 grid gap-4 desktop:grid-cols-3">
            @foreach ($kelompok as $k)
                @php
                    $sisa = $k->sisaKuota($tahunAjaran);
                    $deskripsiKelompok = $deskripsi[$k->nama] ?? '';
                @endphp
                <article id="{{ \Illuminate\Support\Str::slug($k->nama) }}" class="card card-pad flex flex-col scroll-mt-24">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="text-h2 text-ink">{{ $k->nama }}</h2>
                            <p class="text-small text-ink-muted">{{ $k->rentang_usia }}</p>
                        </div>
                        <span class="badge-neutral text-caption">{{ $k->naungan }}</span>
                    </div>

                    <p class="mt-3 flex-1 text-small text-ink-muted">
                        {{ $deskripsiKelompok ?: 'Deskripsi program akan segera dilengkapi.' }}
                    </p>

                    <div class="mt-4 rounded-md bg-canvas px-3 py-2.5">
                        <p class="text-small">
                            <span class="font-semibold text-ink">Sisa kuota {{ $sisa }}</span>
                            <span class="text-ink-muted">dari {{ $k->kuota }}</span>
                        </p>
                    </div>

                    <a href="{{ route('register') }}" class="btn-primary mt-4">Daftar {{ $k->nama }}</a>
                </article>
            @endforeach
        </section>

        <section class="mt-10 grid gap-6 desktop:grid-cols-3">
            <div class="card card-pad">
                <h2 class="text-h2">Kurikulum</h2>
                <div class="mt-3 space-y-3 text-body text-ink-muted">
                    @forelse (preg_split('/\r\n|\r|\n/', $kurikulum, -1, PREG_SPLIT_NO_EMPTY) as $paragraf)
                        <p>{{ $paragraf }}</p>
                    @empty
                        <p>Keterangan kurikulum belum diisi.</p>
                    @endforelse
                </div>
            </div>

            <div class="card card-pad">
                <h2 class="text-h2">Jadwal Harian</h2>
                @if ($jadwal->isEmpty())
                    <p class="mt-3 text-body text-ink-muted">Jadwal harian belum diisi.</p>
                @else
                    <ol class="mt-4 space-y-0">
                        @foreach ($jadwal as $baris)
                            <li class="flex gap-3 border-l-2 border-primary-100 pb-4 pl-4 last:pb-0">
                                <div class="-ml-[25px] mt-1 flex h-4 w-4 shrink-0 items-center justify-center rounded-pill border-2 border-primary-600 bg-surface"></div>
                                <div>
                                    <p class="text-small font-semibold text-primary-700">{{ $baris['jam'] }}</p>
                                    <p class="text-body text-ink">{{ $baris['kegiatan'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            <div class="card card-pad">
                <h2 class="text-h2">Ekstrakurikuler</h2>
                <ul class="mt-4 space-y-3">
                    @foreach ([
                        "Mengaji Metode Qiro'ah",
                        'Praktik Sholat',
                        'Psikolog Grahita Indonesia Cabang Jakarta',
                        'PHBI/PHBN',
                        'Manasik Haji Cilik',
                        'Kunjungan Belajar (Out Bound)',
                    ] as $item)
                        <li class="flex items-start gap-3 text-body text-ink">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-pill bg-primary-50 text-primary-700">
                                <x-icon name="check-circle" :size="14" />
                            </span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="mt-10">
            <h2 class="text-h2">Biaya Ringkas</h2>
            <div class="mt-3 card card-pad">
                <dl class="divide-y divide-line text-body">
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-ink-muted">Biaya formulir</dt>
                        <dd class="font-semibold text-ink">Rp{{ number_format(Pengaturan::angka('biaya_formulir', 20000), 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-ink-muted">Uang pangkal</dt>
                        <dd class="font-semibold text-ink">Rp{{ number_format(Pengaturan::angka('biaya_uang_pangkal', 1500000), 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-ink-muted">Cicilan uang pangkal</dt>
                        <dd class="font-semibold text-ink">Maksimal {{ Pengaturan::angka('maks_cicilan', 6) }} bulan</dd>
                    </div>
                </dl>
                <p class="mt-3 text-small text-ink-muted">Biaya formulir tidak dapat dikembalikan. Rincian lengkap ada di halaman info pendaftaran.</p>
                <a href="{{ route('info-pendaftaran') }}" class="btn-secondary mt-4">Lihat Info Pendaftaran</a>
            </div>
        </section>

        <div class="mt-10 rounded-lg border border-primary-600/20 bg-primary-50 p-6 text-center">
            <h2 class="text-h3 text-primary-700">Masih bingung memilih kelompok?</h2>
            <p class="mt-2 text-body text-ink-muted">Hubungi kami, kami akan membantu menyesuaikan dengan usia putra-putri Bapak/Ibu.</p>
            <div class="mt-4 flex flex-col justify-center gap-3 sm:flex-row">
                <x-wa-button label="Chat WhatsApp" varian="primary" class="sm:w-auto" />
                <a href="{{ route('register') }}" class="btn-secondary sm:w-auto">Daftar Sekarang</a>
            </div>
        </div>
    </div>
</x-layouts.public>
