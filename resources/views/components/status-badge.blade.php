@props(['status', 'label' => null, 'class' => ''])

@php
    /** @var \App\Enums\StatusPendaftaran|\App\Enums\StatusPembayaran $status */
    $teks = $label ?? $status->label();
    $kelas = $status->badgeClass();
    $ikon = $status->ikon();
@endphp

<span {{ $attributes->merge(['class' => $kelas.' '.$class]) }}>
    <x-icon :name="$ikon" :size="16" />
    <span>{{ $teks }}</span>
</span>
