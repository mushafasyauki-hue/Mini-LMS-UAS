@extends('layouts.app')
@section('title', $course->exists ? 'Edit Kelas' : 'Buat Kelas')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-body p-4">
    <h1 class="h4 fw-bold mb-4">{{ $course->exists ? 'Edit kelas' : 'Buat kelas baru' }}</h1>
    <form method="POST" action="{{ $course->exists ? route('courses.update', $course) : route('courses.store') }}">
        @csrf
        @if($course->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama kelas</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $course->nama) }}" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $course->deskripsi) }}</textarea>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
</div></div>
@endsection
