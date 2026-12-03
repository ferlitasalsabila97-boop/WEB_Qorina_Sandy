@php
    use App\Enums\StatusPembayaran;

    $persen = $total > 0 ? min(100, round($sudahDibayar / $total * 100)) : 0;
    $lunas = $total > 0 && $sisa <= 0;
@endphp

<x-layouts.ortu judul="Uang Pangkal">
    <div class="mb-4">
        <x-stepper-makro :tahap-aktif="4" />
    </div>

    <div class="grid gap-4 desktop:grid-cols-[1.1fr_1fr]">
        <section class="card card-pad">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-h4">Ringkasan Uang Pangkal</h2>
                @if ($lunas)
                    <span class="badge-primary"><x-icon name="check-circle" :size="14" /> Lunas</span>
                @else
                    <span class="badge-warning"><x-icon name="clock" :size="14" /> Belum Lunas</span>
                @endif
            </div>

            <dl class="mt-3 space-y-2 text-body">
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-ink-muted">Total uang pangkal</dt>
                    <dd class="font-semibold text-ink">Rp{{ number_format($total, 0, ',', '.') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-ink-muted">Sudah dibayar (terkonfirmasi)</dt>
                    <dd class="font-semibold text-ink">Rp{{ number_format($sudahDibayar, 0, ',', '.') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3 border-t border-line pt-2">
                    <dt class="font-semibold text-ink">Sisa</dt>
                    <dd class="font-heading text-h3 text-primary-700">Rp{{ number_format($sisa, 0, ',', '.') }}</dd>
                </div>
            </dl>

            <div class="mt-3 h-2 overflow-hidden rounded-pill bg-disabled">
                <div class="h-full rounded-pill bg-primary-600" style="width: {{ max(2, $persen) }}%"></div>
            </div>
            <p class="mt-1.5 text-caption text-ink-muted">Sudah dibayar {{ $persen }}% dari total.</p>

            <x-banner type="info" class="mt-4">
                Cicilan dapat dibayar sesuai kemampuan. Ketentuan masa cicilan <strong>maksimal 6 bulan</strong> bersifat informasi dan dapat menyesuaikan kebijakan sekolah.
            </x-banner>

            <hr class="my-4 border-line">
            <h3 class="text-h4">Rekening Tujuan</h3>
            <dl class="mt-2 space-y-1.5 text-small" x-data="{ tersalin: false }">
                <div><dt class="text-ink-muted">Bank</dt><dd class="font-medium text-ink">{{ $bank }}</dd></div>
                <div>
                    <dt class="text-ink-muted">Nomor rekening</dt>
                    <dd class="flex items-center gap-2">
                        <span class="font-semibold text-ink">{{ $nomorRekening }}</span>
                        <button type="button" class="btn-text"
                                @click="navigator.clipboard.writeText('{{ $nomorRekening }}'); tersalin = true; setTimeout(() => tersalin = false, 2000)">
                            <span x-text="tersalin ? 'Tersalin' : 'Salin'">Salin</span>
                        </button>
                    </dd>
                </div>
                <div><dt class="text-ink-muted">Atas nama</dt><dd class="font-medium text-ink">{{ $namaRekening }}</dd></div>
            </dl>

            <p class="mt-3 text-small text-ink-muted">Bayar tunai? Hubungi guru jaga atau kepala sekolah di sekolah.</p>
        </section>

        <section class="space-y-4">
            @if (! $lunas)
                <div class="card card-pad">
                    <h2 class="text-h4">Kirim Pembayaran</h2>
                    <p class="mt-1 text-small text-ink-muted">
                        Isi nominal yang Bapak/Ibu transfer dan unggah bukti pembayaran. Nominal akhir akan disesuaikan admin sesuai mutasi/bukti saat konfirmasi.
                    </p>

                    <form method="POST" action="{{ route('ortu.pendaftaran.uang-pangkal.bukti') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label for="nominal" class="field-label">Nominal yang dibayarkan</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-small font-semibold text-ink-muted">Rp</span>
                                <input id="nominal" name="nominal" type="number" inputmode="numeric" min="1000" max="{{ $sisa }}" step="1000"
                                       value="{{ old('nominal', $sisa) }}" required class="input pl-10">
                            </div>
                            <p class="field-hint">Maksimal sisa saat ini: Rp{{ number_format($sisa, 0, ',', '.') }}.</p>
                            @error('nominal')
                                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                            @enderror
                        </div>

                        <div>
                            <label for="bukti" class="field-label">Bukti transfer (JPG, PNG, atau PDF)</label>
                            <input id="bukti" name="bukti" type="file" accept="image/jpeg,image/png,application/pdf" required
                                   class="block w-full text-small text-ink file:mr-3 file:rounded-md file:border-0 file:bg-primary-50 file:px-3 file:py-2 file:text-small file:font-semibold file:text-primary-700">
                            @error('bukti')
                                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary w-full">
                            <x-icon name="upload" :size="18" /> Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            @endif

            <div class="card card-pad">
                <h2 class="text-h4">Riwayat Pembayaran</h2>
                @if ($riwayat->isEmpty())
                    <p class="mt-2 text-small text-ink-muted">Belum ada pembayaran yang dikirim.</p>
                @else
                    <ul class="mt-3 space-y-3">
                        @foreach ($riwayat as $t)
                            <li class="rounded-md border border-line p-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-semibold text-ink">
                                        {{ $t->cicilan_ke ? 'Pembayaran '.$t->cicilan_ke : 'Pembayaran' }}
                                    </p>
                                    <x-status-badge :status="$t->status" />
                                </div>
                                <p class="mt-1 text-small text-ink-muted">
                                    Rp{{ number_format($t->nominal, 0, ',', '.') }}
                                    · {{ $t->metode->label() }}
                                    @if ($t->updated_at)
                                        · {{ $t->updated_at->translatedFormat('j M Y') }}
                                    @endif
                                </p>
                                @if ($t->status === StatusPembayaran::Ditolak && $t->catatan)
                                    <p class="mt-1.5 text-small text-danger-600">Catatan: {{ $t->catatan }}</p>
                                @endif

                                @if (in_array($t->status, [StatusPembayaran::Ditolak, StatusPembayaran::BelumBayar], true))
                                    <details class="mt-2 rounded-md border border-line bg-canvas p-3">
                                        <summary class="cursor-pointer text-small font-semibold text-primary-700">Unggah ulang bukti & nominal</summary>
                                        <form method="POST" action="{{ route('ortu.pendaftaran.uang-pangkal.bukti') }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                                            @csrf
                                            <input type="hidden" name="id_bayar" value="{{ $t->id_bayar }}">
                                            <div>
                                                <label class="field-label">Nominal yang dibayarkan</label>
                                                <input name="nominal" type="number" inputmode="numeric" min="1000" step="1000"
                                                       value="{{ $t->nominal }}" required class="input">
                                            </div>
                                            <div>
                                                <label class="field-label">Bukti transfer</label>
                                                <input name="bukti" type="file" accept="image/jpeg,image/png,application/pdf" required
                                                       class="block w-full text-small text-ink file:mr-3 file:rounded-md file:border-0 file:bg-primary-50 file:px-3 file:py-2 file:text-small file:font-semibold file:text-primary-700">
                                            </div>
                                            <button type="submit" class="btn-secondary btn-sm">Kirim Ulang</button>
                                        </form>
                                    </details>
                                @elseif ($t->status === StatusPembayaran::MenungguKonfirmasi)
                                    <p class="mt-2 text-caption text-ink-muted">Bukti sedang diperiksa admin. Pengurangan sisa berlaku setelah dikonfirmasi.</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>
</x-layouts.ortu>
