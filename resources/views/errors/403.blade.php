@extends('errors.minimal')

@section('judul', 'Akses Tidak Diizinkan')
@section('kode', '403')

@section('pesan')
    <p>Bapak/Ibu tidak memiliki akses ke halaman ini.</p>
    <p>Silakan kembali ke halaman utama akun Bapak/Ibu.</p>
@endsection

@section('aksi')
    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-primary sm:w-auto">
        {{ auth()->check() ? 'Ke Halaman Saya' : 'Masuk' }}
    </a>
@endsection
