@extends('layouts.app')
@section('title', 'Cari Kelas')
@section('content')
<h1 class="h3 fw-bold">Cari kelas</h1>
<p class="text-secondary">Cari kelas berdasarkan nama atau kode.</p>
<form method="GET" class="row g-2 mb-4" style="max-width:32rem">
    <div class="col"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / kode kelas"></div>
    <div class="col-auto"><button class="btn btn-primary">Cari</button></div>
</form>
<div class="row g-3">
    @forelse($courses as $c)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100"><div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <h2 class="h5 fw-bold">{{ $c->nama }}</h2>
                <span class="badge text-bg-light border font-monospace">{{ $c->kode }}</span>
            </div>
            <div class="small text-secondary mb-2">Dosen: {{ $c->dosen->name }}</div>
            <p class="flex-grow-1">{{ \Illuminate\Support\Str::limit($c->deskripsi, 80) }}</p>
            @if(auth()->user()->role === 'mahasiswa' && in_array($c->id, $joined))
            <a href="{{ route('courses.show', $c) }}" class="btn btn-sm btn-outline-primary align-self-start">Sudah bergabung · Buka</a>
            @elseif(auth()->user()->role === 'mahasiswa')
            <form action="{{ route('courses.join') }}" method="POST">
                @csrf
                <input type="hidden" name="kode" value="{{ $c->kode }}">
                <button class="btn btn-sm btn-primary">Gabung</button>
            </form>
            @endif
        </div></div>
    </div>
    @empty
    <div class="col-12"><div class="tip">Kelas tidak ditemukan.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $courses->links('pagination::bootstrap-5') }}</div>
@endsection
