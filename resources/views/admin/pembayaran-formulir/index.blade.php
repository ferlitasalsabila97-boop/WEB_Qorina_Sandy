@php
    use App\Enums\StatusPembayaran;

    $labelStatus = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
        'semua' => 'Semua',
    ];
@endphp

<x-layouts.admin judul="Verifikasi Pembayaran Formulir"
    deskripsi="Cocokkan bukti transfer dengan mutasi rekening sebelum memverifikasi.">
    <div class="card card-pad">
        <div class="flex flex-col gap-3 desktop:flex-row desktop:items-center desktop:justify-between">
            <nav class="flex min-w-0 flex-1 flex-wrap gap-2" aria-label="Filter status pembayaran">
                @foreach ($labelStatus as $nilai => $label)
                    <a href="{{ route('admin.pembayaran-formulir', array_filter(['status' => $nilai, 'cari' => $cari])) }}"
                       @class([
                           'rounded-pill border px-4 py-2 text-small font-semibold',
                           'border-primary-600 bg-primary-600 text-white' => $status === $nilai,
                           'border-line-strong bg-surface text-ink hover:border-primary-600' => $status !== $nilai,
                       ])
                       @if ($status === $nilai) aria-current="page" @endif>
                        {{ $label }}
                        @if (isset($jumlah[$nilai]))
                            <span class="ml-1 text-caption opacity-80">{{ $jumlah[$nilai] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <form method="GET" action="{{ route('admin.pembayaran-formulir') }}" class="flex w-full shrink-0 gap-2 desktop:max-w-sm">
                <input type="hidden" name="status" value="{{ $status }}">
                <label for="cari" class="sr-only">Cari nama atau nomor registrasi</label>
                <input id="cari" type="search" name="cari" value="{{ $cari }}" class="input"
                       placeholder="Cari nama atau nomor registrasi…">
                <button type="submit" class="btn-secondary btn-sm shrink-0">
                    <x-icon name="search" :size="16" />
                    <span class="sr-only sm:not-sr-only">Cari</span>
                </button>
            </form>
        </div>
    </div>

    <div class="mt-4 card">
        @if ($pembayaran->isEmpty())
            <div class="p-6">
                <x-empty-state judul="Tidak ada pembayaran pada filter ini" ikon="wallet"
                               pesan="Bukti pembayaran baru akan muncul di sini setelah diunggah orang tua." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Calon Murid</th>
                            <th>Nomor Registrasi</th>
                            <th>Diunggah</th>
                            <th class="text-right">Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pembayaran as $bayar)
                            <tr>
                                <td>
                                    <p class="font-medium text-ink">{{ $bayar->pendaftaran?->siswa?->nama ?? '—' }}</p>
                                    <p class="text-caption text-ink-muted">{{ $bayar->pendaftaran?->kelompok?->nama }}</p>
                                </td>
                                <td class="whitespace-nowrap font-medium">{{ $bayar->pendaftaran?->nomor_registrasi }}</td>
                                <td class="whitespace-nowrap">{{ $bayar->updated_at?->translatedFormat('j M Y, H:i') }}</td>
                                <td class="whitespace-nowrap text-right font-medium">{{ $bayar->rupiah() }}</td>
                                <td>{{ $bayar->metode->label() }}</td>
                                <td><x-status-badge :status="$bayar->status" /></td>
                                <td class="text-right">
                                    <a href="{{ route('admin.pembayaran-formulir.show', $bayar) }}" class="btn-secondary btn-sm">
                                        Buka
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-line px-4 py-3">
                {{ $pembayaran->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
