@php
    $labelStatus = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'cicilan_berjalan' => 'Cicilan Berjalan',
        'lunas' => 'Lunas',
        'belum_bayar' => 'Belum Bayar',
        'ditolak' => 'Ditolak',
        'semua' => 'Semua',
    ];
@endphp

<x-layouts.admin judul="Pembayaran Uang Pangkal"
    deskripsi="Konfirmasi bukti transfer atau catat pembayaran tunai yang diterima di sekolah.">
    <x-slot:aksi>
        <a href="{{ route('admin.pembayaran.tunai') }}" class="btn-primary btn-sm">
            <x-icon name="plus" :size="16" /> Catat Pembayaran Tunai
        </a>
    </x-slot:aksi>

    <div class="card card-pad">
        <div class="flex flex-col gap-3 desktop:flex-row desktop:items-center desktop:justify-between">
            <nav class="flex min-w-0 flex-1 flex-wrap gap-2" aria-label="Filter status pembayaran">
                @foreach ($labelStatus as $nilai => $label)
                    <a href="{{ route('admin.pembayaran', array_filter(['status' => $nilai, 'cari' => $cari])) }}"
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

            <form method="GET" action="{{ route('admin.pembayaran') }}" class="flex w-full shrink-0 gap-2 desktop:max-w-sm">
                <input type="hidden" name="status" value="{{ $status }}">
                <label for="cari" class="sr-only">Cari nama atau nomor registrasi</label>
                <input id="cari" type="search" name="cari" value="{{ $cari }}" class="input"
                       placeholder="Cari nama atau nomor registrasi…">
                <button type="submit" class="btn-secondary btn-sm shrink-0">Cari</button>
            </form>
        </div>
    </div>

    <div class="mt-4 card">
        @if ($pembayaran->isEmpty())
            <div class="p-6">
                <x-empty-state judul="Tidak ada pembayaran" ikon="wallet"
                               pesan="Pembayaran uang pangkal akan tampil setelah orang tua mengirim bukti pembayaran atau admin mencatat pembayaran tunai.">
                    <a href="{{ route('admin.pembayaran.tunai') }}" class="btn-primary mt-2">Catat Pembayaran Tunai</a>
                </x-empty-state>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Calon Murid</th>
                            <th>Tagihan</th>
                            <th>Nomor Registrasi</th>
                            <th class="text-right">Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Sisa Uang Pangkal</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pembayaran as $bayar)
                            @php $pendaftaran = $bayar->pendaftaran; @endphp
                            <tr>
                                <td>
                                    <p class="font-medium text-ink">{{ $pendaftaran?->siswa?->nama ?? '—' }}</p>
                                    <p class="text-caption text-ink-muted">{{ $pendaftaran?->kelompok?->nama }}</p>
                                </td>
                                <td class="whitespace-nowrap">{{ $bayar->cicilan_ke ? 'Cicilan '.$bayar->cicilan_ke : 'Uang Pangkal' }}</td>
                                <td class="whitespace-nowrap">{{ $pendaftaran?->nomor_registrasi }}</td>
                                <td class="whitespace-nowrap text-right font-medium">{{ $bayar->rupiah() }}</td>
                                <td>{{ $bayar->metode->label() }}</td>
                                <td><x-status-badge :status="$bayar->status" /></td>
                                <td class="whitespace-nowrap">
                                    Rp{{ number_format($pendaftaran?->sisaUangPangkal() ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.pembayaran.show', $bayar) }}" class="btn-secondary btn-sm">Buka</a>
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
