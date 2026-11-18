@php
    $status = $pembayaran?->status;
    $menunggu = $status === \App\Enums\StatusPembayaran::MenungguVerifikasi;
    $ditolak = $status === \App\Enums\StatusPembayaran::Ditolak;
@endphp

<x-layouts.ortu judul="Bayar Biaya Formulir" judul-halaman="Tahap 1 · Bayar Biaya Formulir">
    <div class="mb-5">
        <x-stepper-makro :tahap-aktif="1" />
    </div>

    @if ($ditolak)
        <div class="mb-4">
            <x-banner type="danger" judul="Bukti pembayaran belum sesuai">
                {{ $pembayaran->catatan ?: 'Mohon unggah ulang bukti pembayaran yang jelas dan sesuai nominal.' }}
            </x-banner>
        </div>
    @endif

    <div class="grid gap-4 desktop:grid-cols-2">
        <section class="card card-pad">
            <p class="text-small font-semibold uppercase tracking-wide text-ink-muted">Nominal</p>
            <p class="mt-1 font-heading text-h1 text-primary-700">Rp{{ number_format($nominal, 0, ',', '.') }}</p>
            <p class="mt-2 text-small text-warning-700">Biaya formulir tidak dapat dikembalikan.</p>

            <hr class="my-4 border-line">

            <h2 class="text-h4">Transfer ke</h2>
            <dl class="mt-2 space-y-2 text-body">
                <div>
                    <dt class="text-small text-ink-muted">Bank</dt>
                    <dd class="font-semibold text-ink">{{ $bank ?: 'Belum diatur' }}</dd>
                </div>
                <div>
                    <dt class="text-small text-ink-muted">Nomor rekening</dt>
                    <dd class="flex flex-wrap items-center gap-2">
                        <span class="font-heading text-h3 tracking-wide text-ink" x-data="{ nomor: '{{ $nomorRekening }}' }" x-text="nomor">{{ $nomorRekening }}</span>
                        <button type="button" class="btn-secondary btn-sm"
                                x-data="{ tersalin: false }"
                                @click="navigator.clipboard.writeText('{{ $nomorRekening }}'); tersalin = true; setTimeout(() => tersalin = false, 2000)">
                            <span x-text="tersalin ? 'Tersalin' : 'Salin'">Salin</span>
                        </button>
                    </dd>
                </div>
                <div>
                    <dt class="text-small text-ink-muted">Atas nama</dt>
                    <dd class="font-semibold text-ink">{{ $namaRekening ?: '—' }}</dd>
                </div>
            </dl>
        </section>

        <section class="card card-pad">
            <h2 class="text-h4">Unggah bukti pembayaran</h2>

            @if ($menunggu)
                <div class="mt-3">
                    <x-banner type="warning" judul="Menunggu verifikasi">
                        Pembayaran Bapak/Ibu sedang kami periksa. Bila bukti yang diunggah keliru, hubungi sekolah.
                    </x-banner>
                </div>
                <a href="{{ route('ortu.pendaftaran.status') }}" class="btn-secondary mt-4">Lihat Bukti Saya</a>
            @else
                <form method="POST" action="{{ route('ortu.pendaftaran.bayar.kirim') }}" enctype="multipart/form-data"
                      class="mt-3 space-y-4" x-data="{ nama: null, url: null }">
                    @csrf

                    <div>
                        <label for="bukti" class="field-label">File bukti</label>
                        <div class="rounded-md border border-dashed border-line-strong bg-canvas p-4 text-center">
                            <template x-if="url">
                                <div class="mb-3">
                                    <img :src="url" alt="Pratinjau bukti pembayaran" class="mx-auto max-h-56 rounded-md border border-line object-contain">
                                </div>
                            </template>
                            <template x-if="!url">
                                <p class="mb-2 text-small text-ink-muted">Ambil foto atau pilih file dari perangkat.</p>
                            </template>

                            <input id="bukti" name="bukti" type="file" accept="image/*,application/pdf" required
                                   class="block w-full text-small text-ink file:mr-3 file:rounded-md file:border-0 file:bg-primary-50 file:px-4 file:py-2.5 file:text-small file:font-semibold file:text-primary-700"
                                   @change="nama = $event.target.files[0]?.name ?? null; url = $event.target.files[0] && $event.target.files[0].type.startsWith('image/') ? URL.createObjectURL($event.target.files[0]) : null">
                            <p class="mt-2 text-small text-ink-muted" x-text="nama"></p>
                        </div>
                        <p class="field-hint">Format JPG, PNG, atau PDF. Maksimal 2 MB.</p>
                        @error('bukti')
                            <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full">Kirim Bukti Bayar</button>
                </form>
            @endif

            <div class="mt-4">
                <x-wa-button label="Butuh bantuan? Chat WhatsApp" />
            </div>
        </section>
    </div>
</x-layouts.ortu>
