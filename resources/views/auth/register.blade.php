@extends('layouts.public')

@section('title', 'Register')
@section('main-class', '')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <h1>Register</h1>
        <p class="muted">Buat akun Agendain untuk mulai bergabung.</p>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="form-group">
                <label for="name">Nama lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <div class="help">Minimal 8 karakter.</div>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>

        <p class="small muted" style="margin-top:16px">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </p>
    </div>
</div>
@endsection
