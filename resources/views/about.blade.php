@extends('layouts.app')
@section('title', 'Tentang Kami')
@section('content')
<section class="page-head"><div class="container"><h1 class="mb-2">Tentang EduMeet</h1><p>Menghubungkan penyelenggara seminar dengan peserta secara efisien.</p></div></section>
<div class="container py-5">
    <div class="row g-5 align-items-center">
        <div class="col-lg-6">
            <div class="eyebrow">Misi Kami</div>
            <h2 class="section-title mb-3">Membuat Seminar Lebih Mudah Dikelola dan Diikuti</h2>
            <p class="text-secondary" style="line-height:1.9">EduMeet adalah Seminar Management System yang membantu penyelenggara mengelola seluruh siklus seminar — membuat acara, mengatur kuota, memverifikasi pendaftar, hingga menerbitkan e-sertifikat. Bagi peserta, EduMeet menyediakan pengalaman yang sederhana untuk menemukan dan mengikuti seminar yang relevan.</p>
            <p class="text-secondary" style="line-height:1.9">Dengan dua peran terpisah — Admin/Penyelenggara dan Peserta — setiap pengguna mendapat dashboard yang sesuai kebutuhan dan hak akses yang aman.</p>
        </div>
        <div class="col-lg-6">
            <div class="row g-3">
                @foreach([['bi-bullseye','Terarah','Fokus pada pengalaman penyelenggara dan peserta.'],['bi-lock','Aman','Hak akses berbasis peran dan data terlindungi.'],['bi-lightning-charge','Cepat','Pendaftaran dan verifikasi tanpa ribet.'],['bi-patch-check','Terpercaya','Sertifikat digital resmi dari penyelenggara.']] as [$i,$t,$d])
                    <div class="col-6"><div class="feature"><div class="icon-box mb-3"><i class="bi {{ $i }}"></i></div><h6 class="fw-bold">{{ $t }}</h6><p class="small text-muted mb-0">{{ $d }}</p></div></div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
