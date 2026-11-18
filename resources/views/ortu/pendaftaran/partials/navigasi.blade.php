@php
    $sebelumnya = $langkah > 1
        ? route('ortu.pendaftaran.formulir', ['langkah' => $langkah - 1])
        : route('ortu.beranda');
@endphp

<div class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
    <a href="{{ $sebelumnya }}" class="btn-secondary order-2 sm:order-1">
        <x-icon name="arrow-left" :size="16" /> Kembali
    </a>

    <div class="order-1 flex flex-col gap-2 sm:order-2 sm:flex-row">
        @if (! empty($bisaSimpan))
            <button type="submit" name="simpan_saja" value="1" class="btn-text justify-center py-2">
                Simpan dan lanjutkan nanti
            </button>
        @endif

        <button type="submit" class="btn-primary">
            {{ $labelLanjut ?? 'Lanjut' }}
            <x-icon name="arrow-right" :size="18" />
        </button>
    </div>
</div>
