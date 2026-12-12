@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6 col-lg-4">
        <h1 class="h3 fw-bold">Daftar</h1>
        <p class="text-secondary mb-4">Buat akun sebagai dosen atau mahasiswa.</p>
        <div class="card"><div class="card-body p-4">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Daftar sebagai</label>
                    <select name="role" class="form-select" required>
                        <option value="mahasiswa" @selected(old('role') == 'mahasiswa')>Mahasiswa</option>
                        <option value="dosen" @selected(old('role') == 'dosen')>Dosen</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Konfirmasi password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100 py-2">Daftar</button>
            </form>
        </div></div>
        <p class="text-center mt-3">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection
