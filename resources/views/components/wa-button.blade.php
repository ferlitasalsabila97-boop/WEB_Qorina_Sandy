@props(['pesan' => null, 'label' => 'Chat WhatsApp', 'varian' => 'secondary', 'class' => ''])

@php
    $nomor = \App\Models\Pengaturan::get('nomor_whatsapp');
    $teks = urlencode($pesan ?? 'Assalamualaikum, saya ingin bertanya tentang pendaftaran di Qorina KB/RA Al-Jihad.');
    $kelas = $varian === 'primary' ? 'btn-primary' : 'btn-secondary';
@endphp

@if ($nomor)
    <a href="https://wa.me/{{ preg_replace('/\D/', '', $nomor) }}?text={{ $teks }}"
       target="_blank" rel="noopener"
       class="{{ $kelas }} {{ $class }}">
        <x-icon name="whatsapp" :size="18" />
        {{ $label }}
    </a>
@endif
