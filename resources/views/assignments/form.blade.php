@extends('layouts.app')
@section('title', 'Tugas')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-body p-4">
    <h1 class="h4 fw-bold mb-4">{{ $assignment->exists ? 'Edit' : 'Buat' }} tugas - {{ $course->nama }}</h1>
    <form method="POST" enctype="multipart/form-data"
          action="{{ $assignment->exists ? route('courses.assignments.update', [$course, $assignment]) : route('courses.assignments.store', $course) }}">
        @csrf
        @if($assignment->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label fw-semibold">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $assignment->judul) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi / soal</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $assignment->deskripsi) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">File soal / modul <span class="text-secondary fw-normal">(opsional)</span></label>
            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
            @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Format: pdf, doc, docx, ppt, pptx, xls, xlsx, zip, jpg, png, txt. Maksimal 10MB.
                @if($assignment->file) File sekarang: <a href="{{ route('assignments.download', [$course, $assignment]) }}">unduh</a>. Pilih file baru untuk mengganti.@endif</div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Batas pengumpulan</label>
            <input type="datetime-local" name="deadline" class="form-control"
                   value="{{ old('deadline', optional($assignment->deadline)->format('Y-m-d\TH:i')) }}" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
</div></div>
@endsection
