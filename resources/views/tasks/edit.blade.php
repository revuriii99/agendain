<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
</head>
<body>

    <h1>Edit Task</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('tasks.update', $task) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Event</label>

        <select name="event_id" required>
            @foreach($events as $event)
                <option value="{{ $event->id }}"
                    {{ $task->event_id == $event->id ? 'selected' : '' }}>
                    {{ $event->title }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Task Title</label>

        <input type="text" name="title"
            value="{{ $task->title }}" required>

        <br><br>

        <label>Description</label>

        <textarea name="description">{{ $task->description }}</textarea>

        <br><br>

        <label>Assign To</label>

        <select name="assigned_to">
            <option value="">Unassigned</option>

            @foreach($users as $user)
                <option value="{{ $user->id }}"
                    {{ $task->assigned_to == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Deadline</label>

        <input type="date" name="due_date"
            value="{{ $task->due_date?->format('Y-m-d') }}">

        <br><br>

        <label>Priority</label>

        <select name="priority" required>
            <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>Low</option>
            <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>High</option>
        </select>

        <br><br>

        <label>Status</label>

        <select name="status" required>
            <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>

        <br><br>

        <button type="submit">Update Task</button>

    </form>

    <br>

    <a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>