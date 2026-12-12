@extends('layouts.app')
@section('title', $course->nama)
@section('content')
@php $isDosen = auth()->user()->isDosen(); @endphp
<a href="{{ route('dashboard') }}" class="small text-secondary text-decoration-none">&larr; Beranda</a>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-4 mb-4 mt-2">
    <div>
        <h1 class="h3 fw-bold mb-1">{{ $course->nama }} <span class="badge text-bg-light border font-monospace align-middle">{{ $course->kode }}</span></h1>
        <div class="text-secondary mb-2">Dosen: {{ $course->dosen->name }}</div>
        <p class="mb-0">{{ $course->deskripsi }}</p>
    </div>
    <div class="d-flex gap-2">
        @if($isDosen)
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Hapus kelas ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
        @else
            <form action="{{ route('courses.leave', $course) }}" method="POST" onsubmit="return confirm('Keluar dari kelas?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Keluar kelas</button>
            </form>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Materi belajar</span>
                @if($isDosen)<a href="{{ route('courses.materials.create', $course) }}" class="btn btn-sm btn-primary">+ Tambah materi</a>@endif
            </div>
            <ul class="list-group list-group-flush">
                @forelse($course->materials as $m)
                <li class="list-group-item d-flex justify-content-between align-items-start gap-2 py-3">
                    <div>
                        <div class="fw-semibold">{{ $m->judul }}</div>
                        <div class="small text-secondary">{{ $m->deskripsi }}</div>
                        @if($m->file)<a href="{{ route('materials.download', [$course, $m]) }}" class="small">Unduh file materi</a>@endif
                    </div>
                    @if($isDosen)
                    <div class="d-flex gap-1 flex-shrink-0">
                        <a href="{{ route('courses.materials.edit', [$course, $m]) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form action="{{ route('courses.materials.destroy', [$course, $m]) }}" method="POST" onsubmit="return confirm('Hapus materi?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                    @endif
                </li>
                @empty
                <li class="list-group-item text-secondary">Belum ada materi. {{ $isDosen ? 'Klik "Tambah materi" untuk mengunggah.' : 'Dosen belum menambahkan materi.' }}</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Tugas</span>
                @if($isDosen)<a href="{{ route('courses.assignments.create', $course) }}" class="btn btn-sm btn-primary">+ Tambah tugas</a>@endif
            </div>
            <ul class="list-group list-group-flush">
                @forelse($course->assignments as $a)
                @php $sub = $isDosen ? null : $a->submissions->first(); @endphp
                <li class="list-group-item py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                        <a href="{{ route('assignments.show', [$course, $a]) }}" class="fw-semibold">{{ $a->judul }}</a>
                        @if($isDosen)
                            <span class="badge rounded-pill text-bg-secondary">{{ $a->submissions_count }} terkumpul</span>
                        @elseif($sub && $sub->nilai !== null)
                            <span class="badge rounded-pill text-bg-success">Nilai: {{ $sub->nilai }}</span>
                        @elseif($sub)
                            <span class="badge rounded-pill text-bg-secondary">Menunggu nilai</span>
                        @elseif($a->deadline->isPast())
                            <span class="badge rounded-pill text-bg-danger">Terlambat</span>
                        @else
                            <span class="badge rounded-pill text-bg-warning">Belum dikumpulkan</span>
                        @endif
                    </div>
                    <div class="small {{ $a->deadline->isPast() ? 'text-danger' : 'text-secondary' }}">
                        Batas: {{ $a->deadline->format('d M Y H:i') }} · {{ $a->deadline->diffForHumans() }}
                    </div>
                </li>
                @empty
                <li class="list-group-item text-secondary">Belum ada tugas.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

@if($isDosen)
<div class="card mt-4">
    <div class="card-header">Mahasiswa terdaftar ({{ $students->count() }})</div>
    <ul class="list-group list-group-flush">
        @forelse($students as $s)
            <li class="list-group-item">{{ $s->name }} <span class="text-secondary">({{ $s->email }})</span></li>
        @empty
            <li class="list-group-item text-secondary">Belum ada mahasiswa. Bagikan kode kelas <strong>{{ $course->kode }}</strong>.</li>
        @endforelse
    </ul>
</div>
@endif
@endsection
