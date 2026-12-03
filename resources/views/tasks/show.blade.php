<!DOCTYPE html>
<html>
<head>
    <title>Task Details</title>
</head>
<body>

    <h1>{{ $task->title }}</h1>

    <p>Event: {{ $task->event->title }}</p>

    <p>Description: {{ $task->description }}</p>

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

    <a href="{{ route('tasks.edit', $task) }}">Edit Task</a>

    <br><br>

    <a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>