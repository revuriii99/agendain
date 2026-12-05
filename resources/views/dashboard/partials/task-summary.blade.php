{{-- Ringkasan progres tugas pada dashboard [QA] --}}
<div class="stack">
    <div class="card">
        <div class="card-header">
            <h2>Progres Tugas</h2>
            <a href="{{ route('tasks.index') }}" class="small">Buka papan</a>
        </div>

        <div class="value" style="font-size:2rem;font-weight:700;color:var(--navy)">{{ $taskStats['percent'] }}%</div>
        <div class="small muted" style="margin-bottom:10px">{{ $taskStats['completed'] }} dari {{ $taskStats['total'] }} tugas selesai</div>
        <div class="progress"><span style="width: {{ $taskStats['percent'] }}%"></span></div>

        <ul class="info-list" style="margin-top:12px">
            <li><span>To Do</span><span>{{ $taskStats['pending'] }}</span></li>
            <li><span>In Progress</span><span>{{ $taskStats['in_progress'] }}</span></li>
            <li><span>Selesai</span><span>{{ $taskStats['completed'] }}</span></li>
        </ul>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Tugas Saya</h2>
            <a href="{{ route('tasks.index', ['mine' => 1]) }}" class="small">Semua</a>
        </div>

        @forelse ($myTasks as $task)
            <div class="list-item">
                <div>
                    <a href="{{ route('tasks.show', $task) }}"><strong>{{ $task->title }}</strong></a>
                    <div class="small {{ $task->isOverdue() ? 'overdue' : 'muted' }}">
                        {{ $task->event->title }} · {{ $task->due_date ? 'Tenggat ' . $task->due_date->translatedFormat('d M') : 'Tanpa tenggat' }}
                    </div>
                </div>
                <span class="badge badge-{{ $task->status }}">{{ $task->statusLabel() }}</span>
            </div>
        @empty
            <div class="empty">Tidak ada tugas aktif untuk Anda.</div>
        @endforelse

        <p class="small muted" style="margin:12px 0 0">Anda terdaftar di {{ $myRegistrationsCount }} acara. <a href="{{ route('registrations.mine') }}">Lihat</a></p>
    </div>
</div>
