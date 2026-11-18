@props(['judul' => 'Belum ada data', 'pesan' => null, 'ikon' => 'info'])

<div class="flex flex-col items-center gap-3 rounded-lg border border-dashed border-line-strong bg-surface px-6 py-10 text-center">
    <span class="flex h-12 w-12 items-center justify-center rounded-pill bg-primary-50 text-primary-700">
        <x-icon :name="$ikon" :size="24" />
    </span>
    <h3 class="text-h4 text-ink">{{ $judul }}</h3>
    @if ($pesan)
        <p class="max-w-md text-body text-ink-muted">{{ $pesan }}</p>
    @endif
    {{ $slot }}
</div>
