@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6 col-lg-4">
        <h1 class="h3 fw-bold">Masuk</h1>
        <p class="text-secondary mb-4">Gunakan akun dosen atau mahasiswa Anda.</p>
        <div class="card"><div class="card-body p-4">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label for="remember" class="form-check-label">Ingat saya</label>
                </div>
                <button class="btn btn-primary w-100 py-2">Masuk</button>
            </form>
        </div></div>
        <p class="text-center mt-3">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
</div>
@endsection
