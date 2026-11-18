@extends('errors.minimal')

@section('judul', 'Sesi Sudah Berakhir')
@section('kode', '419')

@section('pesan')
    <p>Halaman Bapak/Ibu sudah terlalu lama terbuka sehingga sesi berakhir.</p>
    <p>Data formulir yang sudah disimpan tetap aman. Silakan masuk kembali untuk melanjutkan.</p>
@endsection

@section('aksi')
    <a href="{{ route('login') }}" class="btn-primary sm:w-auto">Masuk Kembali</a>
@endsection
