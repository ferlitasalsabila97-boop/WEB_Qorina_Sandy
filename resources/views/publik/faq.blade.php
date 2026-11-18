<x-layouts.public judul="Pertanyaan Umum">
    <div class="mx-auto max-w-public px-4 py-10 sm:px-6 desktop:py-14">
        <header class="max-w-3xl">
            <p class="text-small font-semibold uppercase tracking-wide text-primary-700">FAQ</p>
            <h1 class="mt-2 text-h1 desktop:text-h1-lg">Pertanyaan Umum</h1>
            <p class="mt-3 text-body-lg text-ink-muted">
                Jawaban singkat untuk pertanyaan yang sering ditanyakan orang tua. Bila belum terjawab, silakan hubungi kami.
            </p>
        </header>

        @if ($faq->isEmpty())
            <div class="mt-8">
                <x-empty-state judul="Belum ada pertanyaan" ikon="info"
                               pesan="Daftar pertanyaan umum akan tampil di halaman ini.">
                </x-empty-state>
            </div>
        @else
            <div class="mt-8 grid gap-6">
                @foreach ($faq as $kategori => $daftar)
                    <section>
                        <h2 class="mb-3 text-h3 text-ink">{{ $kategori }}</h2>
                        <div class="divide-y divide-line overflow-hidden rounded-lg border border-line bg-surface">
                            @foreach ($daftar as $item)
                                <details class="group">
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-4 font-semibold text-ink hover:bg-canvas">
                                        <span>{{ $item->pertanyaan }}</span>
                                        <span class="text-ink-muted transition-transform group-open:rotate-180">
                                            <x-icon name="chevron-down" :size="20" />
                                        </span>
                                    </summary>
                                    <div class="px-4 pb-4 text-body text-ink-muted">{{ $item->jawaban }}</div>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        @endif

        <div class="mt-10 rounded-lg border border-primary-600/20 bg-primary-50 p-6">
            <h2 class="text-h3 text-primary-700">Belum menemukan jawaban?</h2>
            <p class="mt-2 text-body text-ink-muted">Tim kami siap membantu pada jam layanan sekolah.</p>
            <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                <x-wa-button label="Chat WhatsApp" varian="primary" class="sm:w-auto" />
                <a href="{{ route('kontak') }}" class="btn-secondary sm:w-auto">Lihat Kontak</a>
            </div>
        </div>
    </div>
</x-layouts.public>
