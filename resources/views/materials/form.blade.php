@extends('layouts.app')
@section('title', 'Materi')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-body p-4">
    <h1 class="h4 fw-bold mb-4">{{ $material->exists ? 'Edit' : 'Tambah' }} materi - {{ $course->nama }}</h1>
    <form method="POST" enctype="multipart/form-data"
          action="{{ $material->exists ? route('courses.materials.update', [$course, $material]) : route('courses.materials.store', $course) }}">
        @csrf
        @if($material->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label fw-semibold">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $material->judul) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $material->deskripsi) }}</textarea>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">File (maks 10MB)</label>
            <input type="file" name="file" class="form-control">
            @if($material->file)<div class="form-text">File saat ini: {{ basename($material->file) }}</div>@endif
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
</div></div>
@endsection
