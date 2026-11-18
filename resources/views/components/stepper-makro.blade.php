@props(['tahapAktif' => 1])

@php
    $tahap = [
        1 => ['judul' => 'Bayar Biaya Formulir', 'ket' => 'Transfer Rp20.000 lalu unggah bukti'],
        2 => ['judul' => 'Isi Formulir dan Dokumen', 'ket' => 'Terbuka setelah pembayaran diverifikasi'],
        3 => ['judul' => 'Status dan Verifikasi', 'ket' => 'Menunggu pemeriksaan sekolah'],
        4 => ['judul' => 'Uang Pangkal', 'ket' => 'Terbuka setelah pendaftaran diterima'],
    ];
@endphp

<ol class="grid gap-2 tablet:grid-cols-4" aria-label="Tahap pendaftaran">
    @foreach ($tahap as $nomor => $item)
        @php
            $selesai = $nomor < $tahapAktif;
            $aktif = $nomor === $tahapAktif;
        @endphp
        <li @class([
            'flex items-start gap-2.5 rounded-md border p-3',
            'border-primary-600 bg-primary-50' => $aktif,
            'border-line bg-surface' => ! $aktif,
        ])>
            <span @class([
                'flex h-7 w-7 shrink-0 items-center justify-center rounded-pill text-small font-bold',
                'bg-primary-600 text-white' => $aktif || $selesai,
                'bg-disabled text-ink-disabled' => ! $aktif && ! $selesai,
            ])>
                @if ($selesai)
                    <x-icon name="check" :size="16" />
                @elseif ($aktif)
                    {{ $nomor }}
                @else
                    <x-icon name="lock" :size="14" />
                @endif
            </span>
            <span class="min-w-0">
                <span class="block text-small font-semibold text-ink">{{ $item['judul'] }}</span>
                <span class="block text-caption text-ink-muted">{{ $item['ket'] }}</span>
            </span>
        </li>
    @endforeach
</ol>
