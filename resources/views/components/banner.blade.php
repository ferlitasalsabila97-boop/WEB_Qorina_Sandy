@props(['type' => 'info', 'judul' => null])

@php
    $map = [
        'info' => ['banner-info', 'info'],
        'warning' => ['banner-warning', 'alert'],
        'danger' => ['banner-danger', 'alert'],
        'success' => ['banner-success', 'check-circle'],
    ];
    [$kelas, $ikon] = $map[$type] ?? $map['info'];
@endphp

<div {{ $attributes->merge(['class' => $kelas]) }} role="status">
    <x-icon :name="$ikon" :size="20" class="mt-0.5" />
    <div class="min-w-0 space-y-1">
        @if ($judul)
            <p class="font-semibold">{{ $judul }}</p>
        @endif
        <div class="text-small">{{ $slot }}</div>
    </div>
</div>
