@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
@php
    $u = auth()->user();
    $firstName = \Illuminate\Support\Str::of($u->name)->explode(' ')->first();
@endphp

<div class="mb-4">
    <h1 class="fw-bold">Halo, {{ $firstName }}!</h1>
    <p class="fs-5 text-secondary mb-0">
        @if($u->isDosen())
            @if($toGrade > 0) Ada <strong class="text-body">{{ $toGrade }} jawaban</strong> mahasiswa yang menunggu nilai dari Anda.
            @else Semua jawaban mahasiswa sudah Anda nilai. @endif
        @else
            @if($todo->count() > 0) Ada <strong class="text-body">{{ $todo->count() }} tugas</strong> yang belum Anda kumpulkan.
            @else Tidak ada tugas yang perlu dikerjakan saat ini. @endif
        @endif
    </p>
</div>

@if(!$u->isDosen())
<div class="card mb-4"><div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h2 class="h6 fw-bold mb-1">Punya kode kelas dari dosen?</h2>
        <div class="text-secondary small">Ketik kodenya di sini untuk langsung bergabung ke kelas.</div>
    </div>
    <form action="{{ route('courses.join') }}" method="POST" class="d-flex gap-2">
        @csrf
        <input type="text" name="kode" class="form-control text-uppercase" style="width:11rem" placeholder="Contoh: WEB101" required>
        <button class="btn btn-primary text-nowrap">Gabung</button>
    </form>
</div></div>

@if($todo->count() > 0)
<h2 class="h5 fw-bold mb-3">Yang perlu dikerjakan</h2>
<div class="list-group mb-4">
    @foreach($todo as $t)
    <a href="{{ route('assignments.show', [$t->course, $t]) }}" class="list-group-item list-group-item-action d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <div class="fw-semibold">{{ $t->judul }}</div>
            <div class="small text-secondary">{{ $t->course->nama }}</div>
        </div>
        <span class="badge rounded-pill text-bg-warning">Batas: {{ $t->deadline->diffForHumans() }}</span>
    </a>
    @endforeach
</div>
@endif
@endif

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h5 fw-bold mb-0">{{ $u->isDosen() ? 'Kelas yang saya ampu' : 'Kelas saya' }}</h2>
    @if($u->isDosen())
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Buat kelas baru</a>
    @endif
</div>

<div class="row g-3">
    @forelse($courses as $c)
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('courses.show', $c) }}" class="card card-link h-100 text-decoration-none text-body">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <h3 class="h5 fw-bold mb-0">{{ $c->nama }}</h3>
                    <span class="badge text-bg-light border font-monospace">{{ $c->kode }}</span>
                </div>
                <p class="text-secondary mt-2 mb-0">{{ \Illuminate\Support\Str::limit($c->deskripsi, 80) ?: 'Belum ada deskripsi.' }}</p>
            </div>
            <div class="card-footer bg-white small text-secondary">
                @if($u->isDosen()) {{ $c->students_count }} mahasiswa · @else Dosen: {{ $c->dosen->name }} · @endif
                {{ $c->materials_count }} materi · {{ $c->assignments_count }} tugas
            </div>
        </a>
    </div>
    @empty
    <div class="col-12"><div class="tip">
        @if($u->isDosen())
            <strong>Mulai di sini:</strong> klik "Buat kelas baru", lalu bagikan kode kelasnya ke mahasiswa.
        @else
            <strong>Belum ada kelas.</strong> Minta kode kelas ke dosen Anda, lalu ketik di kotak "Gabung" di atas.
        @endif
    </div></div>
    @endforelse
</div>
@endsection
