@php
    use App\Enums\StatusPendaftaran;

    $sisa = max(0, $total - $dibayar);
@endphp

<x-layouts.ortu judul="Pembayaran">
    @if (! $pendaftaran)
        <x-empty-state judul="Belum ada pembayaran" ikon="wallet"
                       pesan="Pembayaran akan tampil setelah Bapak/Ibu memulai pendaftaran.">
            <a href="{{ route('ortu.pendaftaran') }}" class="btn-primary mt-2">Mulai Pendaftaran</a>
        </x-empty-state>
    @else
        <div class="grid gap-4 tablet:grid-cols-2">
            <section class="card card-pad">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-h4">Biaya Formulir</h2>
                    <x-icon name="wallet" :size="20" class="text-ink-muted" />
                </div>
                <p class="mt-2 font-heading text-h3 text-ink">
                    Rp{{ number_format($formulir?->nominal ?? 0, 0, ',', '.') }}
                </p>
                @if ($formulir)
                    <div class="mt-2"><x-status-badge :status="$formulir->status" /></div>
                @else
                    <p class="mt-2 text-small text-ink-muted">Belum dibayar.</p>
                @endif
                <a href="{{ route('ortu.pendaftaran.bayar') }}" class="btn-secondary mt-4">Lihat Detail</a>
            </section>

            <section class="card card-pad">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-h4">Uang Pangkal</h2>
                    <x-icon name="coins" :size="20" class="text-ink-muted" />
                </div>
                @if ($pendaftaran->status === StatusPendaftaran::Diterima)
                    <dl class="mt-2 space-y-1.5 text-small">
                        <div class="flex justify-between gap-2">
                            <dt class="text-ink-muted">Total</dt>
                            <dd class="font-medium text-ink">Rp{{ number_format($total, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-ink-muted">Sudah dibayar</dt>
                            <dd class="font-medium text-ink">Rp{{ number_format($dibayar, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-2 border-t border-line pt-1.5">
                            <dt class="font-semibold text-ink">Sisa</dt>
                            <dd class="font-semibold text-primary-700">Rp{{ number_format($sisa, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('ortu.pendaftaran.uang-pangkal') }}" class="btn-secondary mt-4">Buka Uang Pangkal</a>
                @else
                    <p class="mt-2 text-small text-ink-muted">Terbuka setelah pendaftaran diterima.</p>
                @endif
            </section>
        </div>

        <section class="card mt-4">
            <div class="border-b border-line px-4 py-3">
                <h2 class="text-h3">Riwayat Pembayaran</h2>
            </div>

            @if ($riwayat->isEmpty())
                <div class="p-4">
                    <p class="text-small text-ink-muted">Belum ada pembayaran.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Metode</th>
                                <th class="text-right">Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayat as $bayar)
                                <tr>
                                    <td>{{ $bayar->created_at->translatedFormat('j M Y') }}</td>
                                    <td>{{ $bayar->jenis->label() }}{{ $bayar->cicilan_ke ? ' '.$bayar->cicilan_ke : '' }}</td>
                                    <td>{{ $bayar->metode->label() }}</td>
                                    <td class="text-right font-medium">Rp{{ number_format($bayar->nominal, 0, ',', '.') }}</td>
                                    <td><x-status-badge :status="$bayar->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif
</x-layouts.ortu>
