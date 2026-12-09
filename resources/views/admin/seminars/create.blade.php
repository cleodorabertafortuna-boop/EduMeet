@extends('layouts.dashboard')
@section('title', 'Tambah Seminar')
@section('heading', 'Tambah Seminar')
@section('subheading', 'Isi detail seminar yang akan diselenggarakan')
@section('content')
<form method="POST" action="{{ route('admin.seminars.store') }}" enctype="multipart/form-data">
    @include('admin.seminars._form')
</form>
@endsection
