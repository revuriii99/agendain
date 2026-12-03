<!DOCTYPE html>
<html>
<head>
    <title>Agendain - Tasks</title>
</head>
<body>

    <h1>Task Management</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('tasks.create') }}">Create New Task</a>

    <hr>

    @forelse($tasks as $task)

        <div>
            <h3>{{ $task->title }}</h3>

            <p>Event: {{ $task->event->title }}</p>

            <p>
                Assigned To:
                {{ $task->assignee?->name ?? 'Unassigned' }}
            </p>

            <p>
                Deadline:
                {{ $task->due_date?->format('d M Y') ?? 'Not set' }}
            </p>

            <p>Priority: {{ ucfirst($task->priority) }}</p>

            <p>Status: {{ str_replace('_', ' ', ucfirst($task->status)) }}</p>

            <a href="{{ route('tasks.show', $task) }}">View</a>

            <a href="{{ route('tasks.edit', $task) }}">Edit</a>

            <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit">Delete</button>
            </form>
        </div>

        <hr>

    @empty

        <p>No tasks available.</p>

    @endforelse

</body>
</html>