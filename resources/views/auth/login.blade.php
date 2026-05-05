@extends('layouts.app')

@section('title', 'Login SOLATIP')

@section('content')
<div class="login-shell">
    <div class="login-panel">
        <h1 class="h3 fw-bold mb-1">SOLATIP</h1>
        <p class="text-muted mb-4">Masuk untuk mengelola transaksi toko.</p>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" autofocus required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control form-control-lg" required>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-teal btn-lg w-100" type="submit">Masuk</button>
        </form>
        <div class="small text-muted mt-4">
            Admin: admin@solatip.test / password<br>
            Kasir: kasir@solatip.test / password
        </div>
    </div>
</div>
@endsection
