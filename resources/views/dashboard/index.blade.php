@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1>Halo, {{ auth()->user()->name }} 👋</h1>
        <p>Ringkasan acara dan progres tugas dari organisasi Anda.</p>
    </div>
    <div class="actions">
        <a href="{{ route('events.create') }}" class="btn btn-primary">+ Buat Acara</a>
    </div>
</div>

{{-- Ringkasan acara [GN] --}}
<div class="grid grid-4" style="margin-bottom:18px">
    <div class="stat accent">
        <div class="label">Organisasi</div>
        <div class="value">{{ $eventStats['organizations'] }}</div>
        <div class="hint">yang Anda ikuti</div>
    </div>
    <div class="stat">
        <div class="label">Total acara</div>
        <div class="value">{{ $eventStats['total'] }}</div>
        <div class="hint">{{ $eventStats['completed'] }} sudah selesai</div>
    </div>
    <div class="stat">
        <div class="label">Acara mendatang</div>
        <div class="value">{{ $eventStats['upcoming'] }}</div>
        <div class="hint">sudah dipublikasikan</div>
    </div>
    <div class="stat">
        <div class="label">Total pendaftar</div>
        <div class="value">{{ $eventStats['registrations'] }}</div>
        <div class="hint">pada acara organisasi Anda</div>
    </div>
</div>

<div class="layout-2-1">
    <div class="card">
        <div class="card-header">
            <h2>Acara Mendatang</h2>
            <a href="{{ route('events.index') }}" class="small">Lihat semua</a>
        </div>

        @forelse ($upcomingEvents as $event)
            <div class="list-item">
                <div>
                    <a href="{{ route('events.show', $event) }}"><strong>{{ $event->title }}</strong></a>
                    <div class="small muted">{{ $event->organization->name }} · {{ $event->starts_at->translatedFormat('l, d M Y H:i') }}</div>
                </div>
                <div class="text-right">
                    <span class="badge badge-{{ $event->status }}">{{ $event->statusLabel() }}</span>
                    <div class="small muted">{{ $event->registered_count }}{{ $event->capacity ? '/' . $event->capacity : '' }} peserta</div>
                </div>
            </div>
        @empty
            <div class="empty">Belum ada acara mendatang.</div>
        @endforelse
    </div>

    @include('dashboard.partials.task-summary')
</div>
@endsection
