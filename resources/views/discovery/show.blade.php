@extends('layouts.public')

@section('title', $event->title)

@section('content')
<div class="container">
    <p><a href="{{ route('discovery.index') }}">← Kembali ke daftar acara</a></p>

    <div class="layout-2-1">
        <div class="card">
            <div class="poster detail-poster">
                @if ($event->posterUrl())
                    <img src="{{ $event->posterUrl() }}" alt="Poster {{ $event->title }}">
                @else
                    <span class="poster-initial">{{ strtoupper(substr($event->title, 0, 1)) }}</span>
                @endif
                <span class="badge">{{ $event->category }}</span>
            </div>

            <span class="date-pill">{{ $event->starts_at->translatedFormat('l, d F Y') }}</span>
            <h1 style="margin-top:6px">{{ $event->title }}</h1>
            <p class="muted">Diselenggarakan oleh <strong>{{ $event->organization->name }}</strong></p>

            <h2 style="margin-top:20px">Tentang acara</h2>
            <p>{!! nl2br(e($event->description ?: 'Belum ada deskripsi.')) !!}</p>
        </div>

        <div class="stack">
            <div class="card">
                <ul class="info-list">
                    <li><span>Mulai</span><span>{{ $event->starts_at->translatedFormat('d M Y, H:i') }}</span></li>
                    <li><span>Selesai</span><span>{{ $event->ends_at->translatedFormat('d M Y, H:i') }}</span></li>
                    <li><span>Lokasi</span><span>{{ $event->location ?? 'Menyusul' }}</span></li>
                    <li><span>Batas daftar</span><span>{{ $event->registration_deadline_at?->translatedFormat('d M Y, H:i') ?? 'Sampai acara dimulai' }}</span></li>
                    <li><span>Peserta</span><span>{{ $registeredCount }}{{ $event->capacity ? ' / ' . $event->capacity : '' }}</span></li>
                </ul>

                @if ($event->capacity)
                    <div class="progress" style="margin:6px 0 16px"><span style="width: {{ min(100, round($registeredCount / $event->capacity * 100)) }}%"></span></div>
                @endif

                @php
                    $isFull = $event->capacity !== null && $registeredCount >= $event->capacity;
                    $deadlinePassed = $event->registration_deadline_at && now()->greaterThan($event->registration_deadline_at);
                    $isOpen = $event->status === 'published' && $event->starts_at->isFuture() && ! $deadlinePassed;
                @endphp

                @if ($event->status === 'cancelled')
                    <div class="alert alert-error" style="margin:0">Acara ini dibatalkan.</div>
                @elseif ($event->status === 'completed')
                    <div class="alert alert-success" style="margin:0">Acara ini sudah selesai.</div>
                @elseif ($registration && $registration->status === 'registered')
                    <div class="alert alert-success">✓ Anda sudah terdaftar di acara ini.</div>
                    <form method="POST" action="{{ route('registrations.cancel', $event) }}"
                          onsubmit="return confirm('Batalkan pendaftaran Anda?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-danger btn-block">Batalkan Pendaftaran</button>
                    </form>
                @elseif (! $isOpen)
                    <button class="btn btn-block" disabled>Pendaftaran ditutup</button>
                @elseif ($isFull)
                    <button class="btn btn-block" disabled>Kuota penuh</button>
                @else
                    @auth
                        <form method="POST" action="{{ route('registrations.store', $event) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
                        </form>
                        <p class="small muted" style="margin:8px 0 0">Terdaftar sebagai {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-block">Login untuk Mendaftar</a>
                        <p class="small muted" style="margin:8px 0 0">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
