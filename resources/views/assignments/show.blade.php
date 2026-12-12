@extends('layouts.app')
@section('title', $assignment->judul)
@section('content')
@php $isDosen = auth()->user()->isDosen(); @endphp
<a href="{{ route('courses.show', $course) }}" class="small text-decoration-none">&larr; Kembali ke {{ $course->nama }}</a>

<div class="card mt-3 mb-4"><div class="card-body p-4">
    <div class="d-flex justify-content-between align-items-start gap-3">
        <h1 class="h4 fw-bold">{{ $assignment->judul }}</h1>
        @if($isDosen)
        <div class="d-flex gap-2">
            <a href="{{ route('courses.assignments.edit', [$course, $assignment]) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('courses.assignments.destroy', [$course, $assignment]) }}" method="POST" onsubmit="return confirm('Hapus tugas?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
        </div>
        @endif
    </div>
    <div class="small {{ $assignment->deadline->isPast() ? 'text-danger' : 'text-secondary' }}">Batas pengumpulan: {{ $assignment->deadline->format('d M Y H:i') }} · {{ $assignment->deadline->diffForHumans() }}</div>
    <p class="mt-3 mb-0">{!! nl2br(e($assignment->deskripsi)) !!}</p>
    @if($assignment->file)
    <a href="{{ route('assignments.download', [$course, $assignment]) }}" class="btn btn-sm btn-outline-primary mt-3">Unduh file soal (.{{ pathinfo($assignment->file, PATHINFO_EXTENSION) }})</a>
    @endif
</div></div>

@if($isDosen)
<div class="card">
    <div class="card-header">Pengumpulan ({{ $assignment->submissions->count() }})</div>
    <div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Mahasiswa</th><th>File</th><th>Dikumpul</th><th style="min-width:22rem">Nilai</th></tr></thead>
        <tbody>
        @forelse($assignment->submissions as $s)
            <tr>
                <td>{{ $s->user->name }}<div class="small text-secondary">{{ $s->catatan }}</div></td>
                <td><a href="{{ route('submissions.download', [$course, $assignment, $s]) }}">Unduh</a></td>
                <td>{{ $s->updated_at->format('d M H:i') }}</td>
                <td>
                    <form action="{{ route('submissions.grade', [$course, $assignment, $s]) }}" method="POST" class="d-flex gap-2">
                        @csrf @method('PUT')
                        <input type="number" name="nilai" min="0" max="100" value="{{ $s->nilai }}" class="form-control" style="width:5.5rem" placeholder="0-100" required>
                        <input type="text" name="feedback" value="{{ $s->feedback }}" class="form-control" placeholder="Feedback">
                        <button class="btn btn-primary">Simpan</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-secondary">Belum ada yang mengumpulkan.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@else
<div class="card"><div class="card-body p-4">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <h2 class="h5 fw-bold mb-0">Pengumpulan saya</h2>
        @if($submission && $submission->nilai !== null)<span class="badge rounded-pill text-bg-success">Sudah dinilai</span>
        @elseif($submission)<span class="badge rounded-pill text-bg-secondary">Menunggu nilai</span>
        @elseif($assignment->deadline->isPast())<span class="badge rounded-pill text-bg-danger">Terlambat</span>
        @else<span class="badge rounded-pill text-bg-warning">Belum dikumpulkan</span>@endif
    </div>
    @if(!$submission && $assignment->deadline->isFuture())
        <div class="tip mb-3">Cara mengumpulkan: pilih file jawaban Anda, lalu klik tombol <strong>Kumpulkan tugas</strong>.</div>
    @endif
    @if($submission)
        <p class="mb-1">File: <a href="{{ route('submissions.download', [$course, $assignment, $submission]) }}">Unduh jawaban saya</a></p>
        <p class="mb-1">Nilai: <strong class="fs-5">{{ $submission->nilai ?? 'belum dinilai' }}</strong></p>
        @if($submission->feedback)<p class="mb-1">Feedback: {{ $submission->feedback }}</p>@endif
    @endif
    @if($assignment->deadline->isFuture())
    <form method="POST" action="{{ route('submissions.store', [$course, $assignment]) }}" enctype="multipart/form-data" class="mt-3">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">{{ $submission ? 'Kirim ulang jawaban' : 'Upload jawaban' }}</label>
            <input type="file" name="file" class="form-control" required>
            <div class="form-text">Format: pdf, doc, zip, jpg, png, txt. Maksimal 10MB.</div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Catatan (opsional)</label>
            <textarea name="catatan" rows="2" class="form-control">{{ old('catatan', $submission->catatan ?? '') }}</textarea>
        </div>
        <button class="btn btn-primary">Kumpulkan tugas</button>
    </form>
    @else
        <div class="alert alert-warning mt-3 mb-0">Batas pengumpulan sudah lewat.</div>
    @endif
</div></div>
@endif
@endsection
