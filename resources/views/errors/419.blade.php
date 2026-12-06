@extends('layouts.app')

@section('title', 'Halaman kedaluwarsa')

@section('content')
    @include('errors._body', [
        'code' => '419',
        'icon' => '⏳',
        'heading' => 'Halaman kedaluwarsa',
        'message' => 'Sesimu sudah habis karena terlalu lama tidak aktif. Muat ulang halaman sebelumnya lalu coba lagi.',
    ])
@endsection
