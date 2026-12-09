@extends('layouts.app')
@section('title', 'Daftar Seminar')
@section('content')
<section class="page-head">
    <div class="container">
        <h1 class="mb-2">Daftar Seminar</h1>
        <p>Temukan seminar yang sesuai dengan minat dan kebutuhan Anda.</p>
    </div>
</section>
<div class="container" style="margin-top:-1.6rem">
    <form method="GET" class="card-edu p-3 mb-4">
        <div class="row g-2">
            <div class="col-md-6">
                <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari berdasarkan judul seminar..."></div>
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid"><button class="btn btn-edu">Cari</button></div>
        </div>
    </form>

    <div class="row g-4">
        @forelse($seminars as $seminar)
            <div class="col-md-6 col-lg-4">@include('partials.seminar-card', ['seminar' => $seminar])</div>
        @empty
            <div class="col-12"><div class="empty card-edu"><i class="bi bi-search"></i><h5 class="mt-2">Seminar tidak ditemukan</h5><p>Coba kata kunci atau kategori lain.</p><a href="{{ route('seminars.index') }}" class="btn btn-outline-edu">Reset Pencarian</a></div></div>
        @endforelse
    </div>
    <div class="d-flex justify-content-center mt-4">{{ $seminars->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
