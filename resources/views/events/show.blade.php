@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="page-header">
    <div>
        <span class="badge badge-{{ $event->status }}">{{ $event->statusLabel() }}</span>
        <h1 style="margin-top:8px">{{ $event->title }}</h1>
        <p>{{ $event->organization->name }} · {{ $event->category }}</p>
    </div>
    <div class="actions">
        @if ($event->status === 'published')
            <a href="{{ route('discovery.show', $event) }}" class="btn">Lihat Halaman Publik</a>
        @endif
        @if ($canManage)
            <a href="{{ route('events.participants', $event) }}" class="btn">Peserta</a>
            <a href="{{ route('events.edit', $event) }}" class="btn btn-primary">Edit</a>
            <form method="POST" action="{{ route('events.destroy', $event) }}" class="inline-form"
                  onsubmit="return confirm('Hapus acara ini beserta tugas dan pendaftarnya?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        @endif
    </div>
</div>

<div class="grid grid-4" style="margin-bottom:18px">
    <div class="stat">
        <div class="label">Pendaftar</div>
        <div class="value">{{ $registeredCount }}</div>
        <div class="hint">{{ $event->capacity ? 'dari kuota ' . $event->capacity : 'kuota tidak dibatasi' }}</div>
    </div>
    <div class="stat">
        <div class="label">Sisa kuota</div>
        <div class="value">{{ $event->remainingCapacity() ?? '∞' }}</div>
    </div>
    <div class="stat">
        <div class="label">Hadir</div>
        <div class="value">{{ $attendedCount }}</div>
    </div>
    <div class="stat">
        <div class="label">Tugas selesai</div>
        <div class="value">{{ $taskCounts['completed'] ?? 0 }} / {{ $taskCounts->sum() }}</div>
    </div>
</div>

<div class="layout-2-1">
    <div class="card">
        <div class="poster detail-poster">
            @if ($event->posterUrl())
                <img src="{{ $event->posterUrl() }}" alt="Poster {{ $event->title }}">
            @else
                <span class="poster-initial">{{ strtoupper(substr($event->title, 0, 1)) }}</span>
            @endif
        </div>
        <h2>Deskripsi</h2>
        <p>{!! nl2br(e($event->description ?: 'Belum ada deskripsi.')) !!}</p>
    </div>

    <div class="stack">
        <div class="card">
            <h2>Informasi</h2>
            <ul class="info-list">
                <li><span>Mulai</span><span>{{ $event->starts_at->translatedFormat('d M Y, H:i') }}</span></li>
                <li><span>Selesai</span><span>{{ $event->ends_at->translatedFormat('d M Y, H:i') }}</span></li>
                <li><span>Batas daftar</span><span>{{ $event->registration_deadline_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span></li>
                <li><span>Lokasi</span><span>{{ $event->location ?? '-' }}</span></li>
                <li><span>Dibuat oleh</span><span>{{ $event->creator->name ?? '-' }}</span></li>
            </ul>
        </div>
        <div class="card">
            <div class="card-header">
                <h2>Tugas Panitia</h2>
                <a href="{{ route('tasks.index', ['event_id' => $event->id]) }}" class="btn btn-sm">Buka Papan</a>
            </div>
            <ul class="info-list">
                @foreach (\App\Models\Task::STATUSES as $value => $label)
                    <li><span>{{ $label }}</span><span>{{ $taskCounts[$value] ?? 0 }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
