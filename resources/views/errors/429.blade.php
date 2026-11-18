@extends('errors.minimal')

@section('judul', 'Terlalu Banyak Percobaan')
@section('kode', '429')

@section('pesan')
    <p>Bapak/Ibu mencoba beberapa kali dalam waktu singkat.</p>
    <p>Mohon tunggu beberapa saat, lalu coba lagi.</p>
@endsection
