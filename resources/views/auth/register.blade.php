@extends('layouts.app')
@section('title', 'Daftar Akun')
@section('content')
<div class="auth-wrap">
    <div class="auth-card" style="max-width:520px">
        <div class="text-center mb-4">
            <div class="brand-mark mx-auto mb-3" style="width:56px;height:56px;font-size:1.6rem"><i class="bi bi-person-plus-fill"></i></div>
            <h3 class="mb-1">Buat Akun Peserta</h3>
            <p class="text-muted mb-0">Gratis dan hanya butuh satu menit</p>
        </div>
        @include('partials.flash')
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
            </div>
            <div class="row">
                <div class="col-md-7 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kata Sandi</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Konfirmasi Sandi</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>
            <div class="form-text mb-4">Minimal 8 karakter, mengandung huruf dan angka.</div>
            <button class="btn btn-edu w-100 py-2">Buat Akun <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
        <p class="text-center mt-4 mb-0 text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold">Masuk</a></p>
    </div>
</div>
@endsection
