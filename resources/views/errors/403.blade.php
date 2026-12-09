@extends('layouts.app')
@section('title', 'Akses Ditolak')
@section('content')
<div class="container py-5 text-center" style="min-height:55vh">
    <div class="icon-box mx-auto mb-3 ic-red" style="width:80px;height:80px;font-size:2.2rem"><i class="bi bi-shield-lock-fill"></i></div>
    <h1>403 — Akses Ditolak</h1>
    <p class="text-muted">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
    <a href="{{ route('home') }}" class="btn btn-edu">Kembali ke Beranda</a>
</div>
@endsection
