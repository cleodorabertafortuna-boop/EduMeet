@extends('layouts.dashboard')
@section('title', 'Edit Seminar')
@section('heading', 'Edit Seminar')
@section('subheading', $seminar->title)
@section('content')
<form method="POST" action="{{ route('admin.seminars.update', $seminar) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.seminars._form')
</form>
@endsection
