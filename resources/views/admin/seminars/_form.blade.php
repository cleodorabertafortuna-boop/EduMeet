@csrf
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-edu p-4 mb-4">
            <h5 class="mb-3">Informasi Seminar</h5>
            <div class="row g-3">
                <div class="col-12"><label class="form-label">Judul Seminar</label>
                    <input type="text" name="title" value="{{ old('title', $seminar->title) }}" class="form-control @error('title') is-invalid @enderror" required></div>
                <div class="col-md-6"><label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih --</option>
                        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $seminar->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                    </select></div>
                <div class="col-md-6"><label class="form-label">Pembicara</label>
                    <input type="text" name="speaker" value="{{ old('speaker', $seminar->speaker) }}" class="form-control @error('speaker') is-invalid @enderror" required></div>
                <div class="col-12"><label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="6" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $seminar->description) }}</textarea></div>
                <div class="col-12"><label class="form-label">Lokasi</label>
                    <input type="text" name="location" value="{{ old('location', $seminar->location) }}" class="form-control @error('location') is-invalid @enderror" placeholder="Nama gedung / link Zoom" required></div>
            </div>
        </div>
        <div class="card-edu p-4">
            <h5 class="mb-3">Jadwal & Kuota</h5>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Tanggal Seminar</label>
                    <input type="date" name="seminar_date" value="{{ old('seminar_date', optional($seminar->seminar_date)->format('Y-m-d')) }}" class="form-control @error('seminar_date') is-invalid @enderror" required></div>
                <div class="col-md-4"><label class="form-label">Jam Mulai</label>
                    <input type="time" name="start_time" value="{{ old('start_time', $seminar->start_time ? substr($seminar->start_time,0,5) : '09:00') }}" class="form-control @error('start_time') is-invalid @enderror" required></div>
                <div class="col-md-4"><label class="form-label">Jam Selesai</label>
                    <input type="time" name="end_time" value="{{ old('end_time', $seminar->end_time ? substr($seminar->end_time,0,5) : '12:00') }}" class="form-control @error('end_time') is-invalid @enderror" required></div>
                <div class="col-md-4"><label class="form-label">Batas Pendaftaran</label>
                    <input type="date" name="registration_deadline" value="{{ old('registration_deadline', optional($seminar->registration_deadline)->format('Y-m-d')) }}" class="form-control @error('registration_deadline') is-invalid @enderror" required></div>
                <div class="col-md-4"><label class="form-label">Kuota Peserta</label>
                    <input type="number" min="1" name="quota" value="{{ old('quota', $seminar->quota) }}" class="form-control @error('quota') is-invalid @enderror" required>
                    @if($seminar->exists)<div class="form-text">Terpakai: {{ $seminar->used_quota }}</div>@endif</div>
                <div class="col-md-4"><label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        @foreach(['draft'=>'Draft (disembunyikan)','open'=>'Pendaftaran Dibuka','closed'=>'Pendaftaran Ditutup','finished'=>'Selesai'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('status', $seminar->status) === $v)>{{ $l }}</option>
                        @endforeach
                    </select></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-edu p-4 mb-4">
            <h5 class="mb-3">Poster</h5>
            <img id="posterPreview" src="{{ $seminar->poster_url }}" class="img-fluid rounded-3 mb-3 {{ $seminar->poster_url ? '' : 'd-none' }}" alt="Poster">
            <input type="file" name="poster" accept="image/*" data-preview="#posterPreview" class="form-control @error('poster') is-invalid @enderror">
            <div class="form-text">JPG/PNG/WEBP, maks. 2 MB. Opsional.</div>
        </div>
        <div class="d-grid gap-2">
            <button class="btn btn-edu py-2"><i class="bi bi-check-lg me-1"></i>{{ $seminar->exists ? 'Simpan Perubahan' : 'Simpan Seminar' }}</button>
            <a href="{{ route('admin.seminars.index') }}" class="btn btn-light">Batal</a>
        </div>
    </div>
</div>
