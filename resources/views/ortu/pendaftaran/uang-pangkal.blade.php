@php
    use App\Enums\StatusPembayaran;

    $sisa = max(0, $total - $sudahDibayar);
    $persen = $total > 0 ? min(100, round($sudahDibayar / $total * 100)) : 0;
    $lunas = $total > 0 && $sisa === 0;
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
                    <dt class="text-ink-muted">Sudah dibayar</dt>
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

        <section class="card card-pad">
            @if ($tagihan->isEmpty())
                <h2 class="text-h4">Pilih Skema Pembayaran</h2>
                <p class="mt-1 text-small text-ink-muted">Uang pangkal dapat dibayar lunas atau dicicil maksimal {{ $maksCicilan }} bulan.</p>

                <form method="POST" action="{{ route('ortu.pendaftaran.uang-pangkal.skema') }}" class="mt-4 space-y-4"
                      x-data="{ skema: 'lunas' }">
                    @csrf
                    <div class="grid gap-2">
                        <label class="flex items-start gap-3 rounded-md border border-line-strong p-3"
                               :class="skema === 'lunas' ? 'border-primary-600 bg-primary-50' : ''">
                            <input type="radio" name="skema" value="lunas" x-model="skema"
                                   class="mt-1 border-line-strong text-primary-600 focus:ring-primary-600">
                            <span>
                                <span class="block font-semibold text-ink">Lunas</span>
                                <span class="block text-small text-ink-muted">Bayar Rp{{ number_format($total, 0, ',', '.') }} sekaligus.</span>
                            </span>
                        </label>
                        <label class="flex items-start gap-3 rounded-md border border-line-strong p-3"
                               :class="skema === 'cicilan' ? 'border-primary-600 bg-primary-50' : ''">
                            <input type="radio" name="skema" value="cicilan" x-model="skema"
                                   class="mt-1 border-line-strong text-primary-600 focus:ring-primary-600">
                            <span>
                                <span class="block font-semibold text-ink">Cicilan</span>
                                <span class="block text-small text-ink-muted">Dibagi menjadi beberapa bulan, maksimal {{ $maksCicilan }}.</span>
                            </span>
                        </label>
                    </div>

                    <div x-show="skema === 'cicilan'" x-cloak>
                        <label for="jumlah_cicilan" class="field-label">Jumlah bulan cicilan</label>
                        <select id="jumlah_cicilan" name="jumlah_cicilan" class="input">
                            @for ($i = 2; $i <= $maksCicilan; $i++)
                                <option value="{{ $i }}" @selected(old('jumlah_cicilan') == $i)>{{ $i }} bulan</option>
                            @endfor
                        </select>
                        <p class="field-hint">Jadwal cicilan disepakati bersama sekolah.</p>
                    </div>

                    <button type="submit" class="btn-primary w-full">Lanjut</button>
                </form>
            @else
                <h2 class="text-h4">Daftar Tagihan</h2>
                <p class="mt-1 text-small text-ink-muted">Unggah bukti untuk setiap tagihan yang dibayar melalui transfer.</p>

                <ul class="mt-3 space-y-3">
                    @foreach ($tagihan as $t)
                        <li class="rounded-md border border-line p-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="font-semibold text-ink">
                                    {{ $t->cicilan_ke ? 'Cicilan '.$t->cicilan_ke : 'Uang Pangkal' }}
                                </p>
                                <x-status-badge :status="$t->status" />
                            </div>
                            <p class="mt-1 text-small text-ink-muted">
                                Rp{{ number_format($t->nominal, 0, ',', '.') }}
                                @if ($t->jatuh_tempo)
                                    · jatuh tempo {{ $t->jatuh_tempo->translatedFormat('j F Y') }}
                                @endif
                            </p>

                            @if (in_array($t->status, [StatusPembayaran::BelumBayar, StatusPembayaran::Ditolak], true))
                                @if ($t->status === StatusPembayaran::Ditolak && $t->catatan)
                                    <p class="mt-1.5 text-small text-danger-600">{{ $t->catatan }}</p>
                                @endif
                                <form method="POST" action="{{ route('ortu.pendaftaran.uang-pangkal.bukti') }}"
                                      enctype="multipart/form-data" class="mt-2 flex flex-col gap-2 sm:flex-row">
                                    @csrf
                                    <input type="hidden" name="id_bayar" value="{{ $t->id_bayar }}">
                                    <input name="bukti" type="file" accept="image/*,application/pdf" required
                                           class="block w-full text-small text-ink file:mr-3 file:rounded-md file:border-0 file:bg-primary-50 file:px-3 file:py-2 file:text-small file:font-semibold file:text-primary-700">
                                    <button type="submit" class="btn-secondary btn-sm shrink-0">Unggah Bukti</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-layouts.ortu>
