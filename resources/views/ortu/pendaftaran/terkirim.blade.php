<x-layouts.ortu judul="Pendaftaran Terkirim">
    <div class="mx-auto max-w-2xl">
        <div class="card card-pad text-center" x-data="{ tersalin: false }">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-pill bg-primary-50 text-primary-700">
                <x-icon name="check-circle" :size="34" />
            </span>
            <h1 class="mt-4 text-h2">Pendaftaran Terkirim</h1>
            <p class="mt-2 text-body text-ink-muted">
                Terima kasih, Bapak/Ibu. Data pendaftaran <span class="font-semibold text-ink">{{ $pendaftaran->siswa?->nama }}</span> sedang kami periksa.
            </p>

            <div class="mt-5 rounded-md border border-line bg-canvas p-4">
                <p class="text-caption uppercase tracking-wide text-ink-muted">Nomor Registrasi</p>
                <div class="mt-1 flex flex-wrap items-center justify-center gap-2">
                    <p class="font-heading text-h2 tracking-wide text-ink">{{ $pendaftaran->nomor_registrasi }}</p>
                    <button type="button" class="btn-secondary btn-sm"
                            @click="navigator.clipboard.writeText('{{ $pendaftaran->nomor_registrasi }}'); tersalin = true; setTimeout(() => tersalin = false, 2000)">
                        <span x-text="tersalin ? 'Tersalin' : 'Salin'">Salin</span>
                    </button>
                </div>
                <p class="mt-2 text-small text-ink-muted">Simpan nomor ini untuk menanyakan status pendaftaran.</p>
            </div>

            <div class="mt-6 text-left">
                <h2 class="text-h4">Apa selanjutnya?</h2>
                <ol class="mt-2 space-y-2 text-small text-ink-muted">
                    <li class="flex gap-2.5"><span class="font-semibold text-primary-700">1.</span> Sekolah memeriksa data dan dokumen Bapak/Ibu.</li>
                    <li class="flex gap-2.5"><span class="font-semibold text-primary-700">2.</span> Pantau status di menu Pendaftaran.</li>
                    <li class="flex gap-2.5"><span class="font-semibold text-primary-700">3.</span> Jika diterima, serahkan berkas fisik dan pilih pembayaran uang pangkal.</li>
                </ol>
            </div>

            <div class="mt-5 text-left">
                <x-banner type="warning" judul="Siapkan berkas fisik">
                    Akta kelahiran, kartu keluarga, KTP orang tua/wali, dan pas foto 3x4. Berkas diserahkan langsung ke sekolah.
                </x-banner>
            </div>

            <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:justify-center">
                <a href="{{ route('ortu.pendaftaran.status') }}" class="btn-primary">Lihat Status Pendaftaran</a>
                <a href="{{ route('ortu.beranda') }}" class="btn-secondary">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</x-layouts.ortu>
