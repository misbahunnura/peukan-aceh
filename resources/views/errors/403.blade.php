@extends('layouts.app')

@section('title', 'Akses ditolak')

@section('content')
    @include('errors._body', [
        'code' => '403',
        'icon' => '🔒',
        'heading' => 'Akses ditolak',
        'message' => ($exception->getMessage() ?: 'Kamu tidak punya izin untuk membuka halaman ini.') . ' Kalau merasa ini keliru, coba masuk dengan akun yang sesuai.',
    ])
@endsection
