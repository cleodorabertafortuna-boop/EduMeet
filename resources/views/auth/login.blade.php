@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="brand-mark mx-auto mb-3" style="width:56px;height:56px;font-size:1.6rem"><i class="bi bi-mortarboard-fill"></i></div>
            <h3 class="mb-1">Selamat Datang Kembali</h3>
            <p class="text-muted mb-0">Masuk untuk mengelola seminar Anda</p>
        </div>
        @include('partials.flash')
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-edu w-100 py-2">Masuk <i class="bi bi-box-arrow-in-right ms-1"></i></button>
        </form>
        <p class="text-center mt-4 mb-0 text-muted">Belum punya akun? <a href="{{ route('register') }}" class="fw-bold">Daftar sekarang</a></p>
    </div>
</div>
@endsection
