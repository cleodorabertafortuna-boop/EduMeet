@extends('layouts.dashboard')
@section('title', 'Pengaturan Profil')
@section('heading', 'Pengaturan Profil')
@section('subheading', 'Perbarui informasi akun dan kata sandi Anda')
@section('content')
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-edu p-4 text-center">
                <img id="photoPreview" src="{{ $user->photo_url }}" class="rounded-circle mb-3" style="width:130px;height:130px;object-fit:cover;border:4px solid var(--sky)" alt="Foto">
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted small">{{ $user->email }}</p>
                <input type="file" name="profile_photo" accept="image/*" class="form-control @error('profile_photo') is-invalid @enderror" onchange="document.getElementById('photoPreview').src=URL.createObjectURL(this.files[0])">
                <div class="form-text">JPG/PNG/WEBP, maks. 2 MB</div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card-edu p-4 mb-4">
                <h5 class="mb-3">Informasi Pribadi</h5>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">No. Telepon</label><input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required></div>
                </div>
            </div>
            <div class="card-edu p-4 mb-4">
                <h5 class="mb-1">Ubah Kata Sandi</h5>
                <p class="text-muted small">Kosongkan jika tidak ingin mengubah.</p>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Kata Sandi Saat Ini</label><input type="password" name="current_password" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Kata Sandi Baru</label><input type="password" name="password" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Konfirmasi</label><input type="password" name="password_confirmation" class="form-control"></div>
                </div>
            </div>
            <button class="btn btn-edu px-4"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
        </div>
    </div>
</form>
@endsection
