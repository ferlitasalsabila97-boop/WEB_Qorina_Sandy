<x-layouts.ortu judul="Pendaftaran">
    <div class="card overflow-hidden">
        <div class="bg-primary-700 px-5 py-6 text-white">
            <p class="text-caption uppercase tracking-wide text-white/70">Tahun ajaran {{ $tahunAjaran }}</p>
            <h2 class="mt-1 font-heading text-h2">Mulai Pendaftaran</h2>
            <p class="mt-2 max-w-xl text-small text-white/85">
                Pendaftaran dilakukan bertahap dan bisa disimpan untuk dilanjutkan nanti. Siapkan waktu sekitar 15–20 menit.
            </p>
        </div>

        <div class="card-pad">
            <ol class="grid gap-3">
                @foreach ([
                    ['Bayar biaya formulir', 'Biaya administrasi Rp'.number_format($biayaFormulir, 0, ',', '.').' dibayar melalui transfer, lalu unggah bukti pembayaran.'],
                    ['Isi formulir dan unggah dokumen', 'Terbuka setelah pembayaran diverifikasi sekolah.'],
                    ['Tunggu verifikasi data', 'Sekolah memeriksa data. Bila ada yang kurang, Bapak/Ibu dapat memperbaiki.'],
                    ['Serahkan berkas fisik dan bayar uang pangkal', 'Setelah dinyatakan diterima.'],
                ] as $i => $langkah)
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-pill bg-primary-50 text-small font-bold text-primary-700">{{ $i + 1 }}</span>
                        <div>
                            <p class="font-semibold text-ink">{{ $langkah[0] }}</p>
                            <p class="text-small text-ink-muted">{{ $langkah[1] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="mt-5">
                <x-banner type="warning" judul="Biaya formulir tidak dapat dikembalikan">
                    Biaya formulir tetap dibayarkan meskipun nantinya kuota kelompok sudah penuh.
                </x-banner>
            </div>

            @if ($dibuka)
                <form method="POST" action="{{ route('ortu.pendaftaran.mulai') }}" class="mt-5">
                    @csrf
                    <button type="submit" class="btn-primary w-full sm:w-auto">Mulai Sekarang</button>
                </form>
            @else
                <div class="mt-5">
                    <x-banner type="info" judul="Pendaftaran sedang ditutup">
                        Silakan hubungi sekolah untuk informasi pembukaan pendaftaran berikutnya.
                    </x-banner>
                    <x-wa-button label="Hubungi Sekolah" varian="primary" class="mt-3" />
                </div>
            @endif
        </div>
    </div>
</x-layouts.ortu>
