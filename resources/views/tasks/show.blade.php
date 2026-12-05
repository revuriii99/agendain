@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div class="page-header">
    <div>
        <span class="badge badge-{{ $task->priority }}">Prioritas {{ $task->priorityLabel() }}</span>
        <h1 style="margin-top:8px">{{ $task->title }}</h1>
        <p><a href="{{ route('events.show', $task->event) }}">{{ $task->event->title }}</a> · {{ $task->event->organization->name }}</p>
    </div>
    <div class="actions">
        <a href="{{ route('tasks.index', ['event_id' => $task->event_id]) }}" class="btn">Kembali ke Papan</a>
        @if ($canManage)
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">Edit</a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline-form"
                  onsubmit="return confirm('Hapus tugas ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        @endif
    </div>
</div>

<div class="layout-2-1">
    <div class="card">
        <h2>Deskripsi</h2>
        <p>{!! nl2br(e($task->description ?: 'Belum ada deskripsi.')) !!}</p>
    </div>

    <div class="card">
        <h2>Detail</h2>
        <ul class="info-list">
            <li><span>Status</span><span><span class="badge badge-{{ $task->status }}">{{ $task->statusLabel() }}</span></span></li>
            <li><span>Penanggung jawab</span><span>{{ $task->assignee->name ?? 'Belum ditugaskan' }}</span></li>
            <li><span>Tenggat</span><span class="{{ $task->isOverdue() ? 'overdue' : '' }}">{{ $task->due_date?->translatedFormat('d M Y') ?? '-' }}</span></li>
            <li><span>Dibuat oleh</span><span>{{ $task->creator->name ?? '-' }}</span></li>
        </ul>
    </div>
</div>
@endsection
