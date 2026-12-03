@php
    use App\Enums\StatusPembayaran;

    $ekstensi = strtolower(pathinfo((string) $pembayaran->bukti_bayar, PATHINFO_EXTENSION));
    $urlBukti = route('berkas.bukti', $pembayaran);
@endphp

<x-layouts.admin judul="Detail Pembayaran Uang Pangkal"
    :deskripsi="'Nomor registrasi '.$pendaftaran->nomor_registrasi.' · '.($pembayaran->cicilan_ke ? 'Cicilan '.$pembayaran->cicilan_ke : 'Uang Pangkal')">
    <x-slot:aksi>
        <a href="{{ route('admin.pembayaran', ['status' => 'semua']) }}" class="btn-secondary btn-sm">
            <x-icon name="arrow-left" :size="16" /> Daftar Pembayaran
        </a>
        <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="btn-secondary btn-sm">Buka Pendaftaran</a>
    </x-slot:aksi>

    <div class="card card-pad">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-small text-ink-muted">Calon murid</p>
                <p class="font-heading text-h3 text-ink">{{ $pendaftaran->siswa?->nama ?? '—' }}</p>
                <p class="mt-0.5 text-small text-ink-muted">
                    {{ $pendaftaran->kelompok?->nama ?? '—' }} · Tahun ajaran {{ $pendaftaran->tahun_ajaran }}
                </p>
            </div>
            <div class="text-right">
                <x-status-badge :status="$pembayaran->status" />
                <p class="mt-2 font-heading text-h2 text-ink">{{ $pembayaran->rupiah() }}</p>
                <p class="text-small text-ink-muted">{{ $pembayaran->metode->label() }}</p>
            </div>
        </div>

        <dl class="mt-4 grid gap-2 border-t border-line pt-3 text-small sm:grid-cols-3">
            <div>
                <dt class="text-ink-muted">Total uang pangkal</dt>
                <dd class="font-semibold text-ink">Rp{{ number_format($total, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-ink-muted">Sudah dibayar</dt>
                <dd class="font-semibold text-ink">Rp{{ number_format($dibayar, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-ink-muted">Sisa</dt>
                <dd class="font-semibold text-primary-700">Rp{{ number_format($sisa, 0, ',', '.') }}</dd>
            </div>
        </dl>
    </div>

    <div class="mt-4 grid gap-4 desktop:grid-cols-2">
        <section class="card overflow-hidden">
            <div class="flex items-center justify-between gap-2 border-b border-line px-4 py-3">
                <h2 class="text-h4">Bukti Bayar</h2>
                @if ($pembayaran->bukti_bayar)
                    <a href="{{ $urlBukti }}" target="_blank" rel="noopener" class="btn-text">Buka di tab baru</a>
                @endif
            </div>

            @if ($pembayaran->bukti_bayar)
                <div class="bg-canvas p-3">
                    @if ($ekstensi === 'pdf')
                        <iframe src="{{ $urlBukti }}" title="Bukti pembayaran" class="h-[520px] w-full rounded-md border border-line bg-white"></iframe>
                    @else
                        <a href="{{ $urlBukti }}" target="_blank" rel="noopener">
                            <img src="{{ $urlBukti }}" alt="Bukti pembayaran {{ $pendaftaran->nomor_registrasi }}"
                                 class="mx-auto max-h-[520px] w-auto rounded-md border border-line object-contain">
                        </a>
                    @endif
                </div>
            @else
                <div class="p-4">
                    <x-empty-state judul="Tanpa bukti transfer" ikon="wallet"
                                   pesan="Pembayaran ini dicatat langsung oleh admin (tunai atau tanpa unggahan)." />
                </div>
            @endif
        </section>

        <section class="card card-pad">
            <h2 class="text-h4">Data Pembanding</h2>

            <dl class="mt-3 divide-y divide-line text-small">
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-ink-muted">Nominal tercatat</dt>
                    <dd class="font-semibold text-ink">{{ $pembayaran->rupiah() }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-ink-muted">Metode</dt>
                    <dd class="font-semibold text-ink">{{ $pembayaran->metode->label() }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-ink-muted">Periode tagihan</dt>
                    <dd class="font-semibold text-ink">{{ $pembayaran->periode_tagihan ?: '—' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-ink-muted">Jatuh tempo</dt>
                    <dd class="font-semibold text-ink">{{ $pembayaran->jatuh_tempo?->translatedFormat('j F Y') ?? '—' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-ink-muted">Diunggah</dt>
                    <dd class="font-semibold text-ink">{{ $pembayaran->updated_at?->translatedFormat('j F Y, H:i') }}</dd>
                </div>
            </dl>

            @if ($pembayaran->status === StatusPembayaran::MenungguKonfirmasi)
                <form method="POST" action="{{ route('admin.pembayaran.konfirmasi', $pembayaran) }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label for="nominal" class="field-label">Nominal terkonfirmasi</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-small font-semibold text-ink-muted">Rp</span>
                            <input id="nominal" name="nominal" type="number" inputmode="numeric" min="1000" step="1000"
                                   value="{{ old('nominal', $pembayaran->nominal) }}" required class="input pl-10">
                        </div>
                        <p class="field-hint">Isi sesuai nominal yang benar-benar masuk (dapat disesuaikan dari isian orang tua/bukti).</p>
                        @error('nominal')
                            <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <label class="flex items-start gap-3 rounded-md border border-line p-3">
                        <input type="checkbox" name="sesuai_mutasi" value="1" required
                               class="mt-1 rounded border-line-strong text-primary-600 focus:ring-primary-600">
                        <span class="text-small text-ink">
                            Saya sudah mencocokkan bukti ini dengan mutasi rekening dan nominal terkonfirmasi sudah sesuai.
                        </span>
                    </label>
                    @error('sesuai_mutasi')
                        <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                    @enderror

                    <button type="submit" class="btn-primary w-full">
                        <x-icon name="check-circle" :size="18" /> Konfirmasi Pembayaran
                    </button>
                </form>

                <details class="mt-3 rounded-md border border-danger-600/20 bg-danger-50/40 p-3">
                    <summary class="cursor-pointer text-small font-semibold text-danger-600">Tolak dengan catatan</summary>
                    <form method="POST" action="{{ route('admin.pembayaran.tolak', $pembayaran) }}" class="mt-3 space-y-3">
                        @csrf
                        <div>
                            <label for="catatan" class="field-label">Alasan penolakan</label>
                            <textarea id="catatan" name="catatan" rows="3" required maxlength="500" class="input"
                                      placeholder="Contoh: Nominal yang masuk Rp500.000, seharusnya Rp1.000.000.">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                            @enderror
                        </div>
                        <button type="submit" class="btn-danger w-full">Tolak Pembayaran</button>
                    </form>
                </details>
            @else
                <div class="mt-4 rounded-md border border-line bg-canvas p-3 text-small">
                    <p class="font-semibold text-ink">
                        {{ $pembayaran->status->label() }}
                    </p>
                    <p class="mt-1 text-ink-muted">
                        Dicatat oleh {{ $pembayaran->dicatatOleh?->nama ?? '—' }}.
                        Diverifikasi {{ $pembayaran->diverifikasiOleh?->nama ?? '—' }}
                        pada {{ $pembayaran->diverifikasi_pada?->translatedFormat('j F Y, H:i') ?? '—' }}.
                    </p>
                    @if ($pembayaran->catatan)
                        <p class="mt-2 text-ink">Catatan: {{ $pembayaran->catatan }}</p>
                    @endif
                </div>
            @endif
        </section>
    </div>

    <section class="mt-4 card">
        <div class="border-b border-line px-4 py-3">
            <h2 class="text-h4">Semua Tagihan Uang Pangkal</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Tagihan</th>
                        <th>Periode</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-right">Nominal</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tagihan as $baris)
                        <tr @class(['bg-primary-50/40' => $baris->is($pembayaran)])>
                            <td class="whitespace-nowrap">{{ $baris->cicilan_ke ? 'Cicilan '.$baris->cicilan_ke : 'Uang Pangkal' }}</td>
                            <td>{{ $baris->periode_tagihan ?: '—' }}</td>
                            <td class="whitespace-nowrap">{{ $baris->jatuh_tempo?->translatedFormat('j M Y') ?? '—' }}</td>
                            <td class="whitespace-nowrap text-right font-medium">{{ $baris->rupiah() }}</td>
                            <td>{{ $baris->metode->label() }}</td>
                            <td><x-status-badge :status="$baris->status" /></td>
                            <td class="text-right">
                                @if ($baris->is($pembayaran))
                                    <span class="text-caption text-ink-muted">Sedang dibuka</span>
                                @else
                                    <a href="{{ route('admin.pembayaran.show', $baris) }}" class="btn-secondary btn-sm">Buka</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
