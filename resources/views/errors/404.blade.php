@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    @include('errors._body', [
        'code' => '404',
        'icon' => '🧭',
        'heading' => 'Halaman tidak ditemukan',
        'message' => 'Alamat yang kamu buka tidak ada, atau produknya sudah dihapus. Coba kembali ke beranda dan cari lagi dari sana.',
    ])
@endsection
