@extends('layouts.public')

@section('title', 'Login')
@section('main-class', '')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <h1>Login</h1>
        <p class="muted">Masuk untuk mengelola organisasi dan mendaftar acara.</p>

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label class="checkbox"><input type="checkbox" name="remember"> Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>

        <p class="small muted" style="margin-top:16px">
            Belum punya akun? <a href="{{ route('register') }}">Register</a>
        </p>

        <div class="demo-box">
            <strong>Akun demo</strong> (password: <code>password</code>)<br>
            owner@agendain.test · panitia@agendain.test · mahasiswa@agendain.test
        </div>
    </div>
</div>
@endsection
