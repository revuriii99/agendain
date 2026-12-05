@extends('layouts.app')

@section('title', 'Tugas Panitia')

@section('content')
<div class="page-header">
    <div>
        <h1>Tugas Panitia</h1>
        <p>Ubah status pada kartu untuk memperbarui progres secara langsung.</p>
    </div>
    <div class="actions">
        <form method="GET" class="actions">
            <select name="event_id" onchange="this.form.submit()" style="width:auto">
                <option value="">Semua acara</option>
                @foreach ($events as $event)
                    <option value="{{ $event->id }}" @selected(request('event_id') == $event->id)>{{ $event->title }}</option>
                @endforeach
            </select>
            <label class="checkbox" style="margin:0">
                <input type="checkbox" name="mine" value="1" onchange="this.form.submit()" @checked(request()->boolean('mine'))> Tugas saya
            </label>
        </form>
        @if (count($managedIds))
            <a href="{{ route('tasks.create', ['event_id' => request('event_id')]) }}" class="btn btn-primary">+ Tambah Tugas</a>
        @endif
    </div>
</div>

<div class="card" style="margin-bottom:18px">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <strong>Progres keseluruhan</strong>
        <span class="small muted"><span id="summary-completed">{{ $summary['completed'] }}</span> / <span id="summary-total">{{ $summary['total'] }}</span> selesai · <strong id="summary-percent">{{ $summary['percent'] }}%</strong></span>
    </div>
    <div class="progress"><span id="summary-bar" style="width: {{ $summary['percent'] }}%"></span></div>
</div>

<div class="kanban">
    @foreach (\App\Models\Task::STATUSES as $status => $label)
        <div class="kanban-col" data-status="{{ $status }}">
            <h3>{{ $label }} <span class="count">{{ $columns[$status]->count() }}</span></h3>

            @foreach ($columns[$status] as $task)
                @php($canUpdate = in_array($task->event->organization_id, $managedIds) || $task->assigned_to === auth()->id())
                <div class="task-card priority-{{ $task->priority }}" id="task-{{ $task->id }}">
                    <h4><a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a></h4>
                    <div class="meta">
                        {{ $task->event->title }}<br>
                        👤 {{ $task->assignee->name ?? 'Belum ditugaskan' }}
                        @if ($task->due_date)
                            · <span class="{{ $task->isOverdue() ? 'overdue' : '' }}">📅 {{ $task->due_date->translatedFormat('d M') }}</span>
                        @endif
                    </div>
                    <div class="row">
                        <span class="badge badge-{{ $task->priority }}">{{ $task->priorityLabel() }}</span>
                        @if ($canUpdate)
                            <select class="js-task-status" data-url="{{ route('tasks.status', $task) }}" data-current="{{ $task->status }}">
                                @foreach (\App\Models\Task::STATUSES as $value => $text)
                                    <option value="{{ $value }}" @selected($task->status === $value)>{{ $text }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="empty-col" @if ($columns[$status]->isNotEmpty()) hidden @endif>Tidak ada tugas</div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
    // Menghitung ulang jumlah kartu dan pesan kosong di setiap kolom.
    function refreshColumns() {
        document.querySelectorAll('.kanban-col').forEach(function (column) {
            const total = column.querySelectorAll('.task-card').length;
            column.querySelector('.count').textContent = total;
            column.querySelector('.empty-col').hidden = total > 0;
        });
    }

    // AJAX: memperbarui status tugas lalu memindahkan kartu ke kolom yang sesuai.
    document.querySelectorAll('.js-task-status').forEach(function (select) {
        select.addEventListener('change', async function () {
            const card = select.closest('.task-card');
            select.disabled = true;

            try {
                const result = await sendJson(select.dataset.url, 'PATCH', { status: select.value });
                select.dataset.current = result.status;

                const target = document.querySelector('.kanban-col[data-status="' + result.status + '"]');
                target.insertBefore(card, target.querySelector('.empty-col'));
                refreshColumns();

                document.getElementById('summary-completed').textContent = result.summary.completed;
                document.getElementById('summary-total').textContent = result.summary.total;
                document.getElementById('summary-percent').textContent = result.summary.percent + '%';
                document.getElementById('summary-bar').style.width = result.summary.percent + '%';

                showToast(result.message);
            } catch (error) {
                select.value = select.dataset.current;
                showToast(error.message, true);
            } finally {
                select.disabled = false;
            }
        });
    });
</script>
@endpush
