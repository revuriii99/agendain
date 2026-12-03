<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>
</head>
<body>

    <h1>Create New Task</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST">

        @csrf

        <label>Event</label>

        <select name="event_id" required>
            <option value="">Select Event</option>

            @foreach($events as $event)
                <option value="{{ $event->id }}">
                    {{ $event->title }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Task Title</label>

        <input type="text" name="title" required>

        <br><br>

        <label>Description</label>

        <textarea name="description"></textarea>

        <br><br>

        <label>Assign To</label>

        <select name="assigned_to">
            <option value="">Unassigned</option>

            @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Deadline</label>

        <input type="date" name="due_date">

        <br><br>

        <label>Priority</label>

        <select name="priority" required>
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
        </select>

        <br><br>

        <label>Status</label>

        <select name="status" required>
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
        </select>

        <br><br>

        <button type="submit">Save Task</button>

    </form>

    <br>

    <a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>