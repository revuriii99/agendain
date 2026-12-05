@extends('layouts.public')

@section('content')
<div class="container">
    <section class="hero">
        <h1>Plan together. Make it happen.</h1>
        <p>Satu platform untuk organisasi kampus: kelola anggota, susun acara, bagi tugas panitia, dan terima pendaftaran peserta.</p>
        <div class="actions">
            <a href="{{ route('discovery.index') }}" class="btn btn-primary">Jelajahi Acara</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn">Buka Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="btn">Buat Akun</a>
            @endauth
        </div>
    </section>

    <div class="page-header">
        <div>
            <h2>Acara Mendatang</h2>
            <p>Kegiatan terbaru dari organisasi di kampus.</p>
        </div>
        <a href="{{ route('discovery.index') }}" class="btn">Lihat semua</a>
    </div>

    @include('discovery.partials.event-grid')

    <section class="features">
        <div class="feature">
            <div class="icon">1</div>
            <h3>Kelola organisasi</h3>
            <p class="muted small">Terima permintaan anggota dan atur peran owner, admin, serta anggota.</p>
        </div>
        <div class="feature">
            <div class="icon">2</div>
            <h3>Koordinasi panitia</h3>
            <p class="muted small">Bagikan tugas, tetapkan tenggat, dan pantau progres di papan kanban.</p>
        </div>
        <div class="feature">
            <div class="icon">3</div>
            <h3>Peserta & kehadiran</h3>
            <p class="muted small">Publikasikan acara, terima pendaftaran, dan catat kehadiran peserta.</p>
        </div>
    </section>
</div>
@endsection
