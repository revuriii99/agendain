<!DOCTYPE html>
<html>
<head>
    <title>Agendain - Events</title>
</head>
<body>
    <h1>Events</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('events.create') }}">Create Event</a>

    @forelse($events as $event)
        <div>
            <h3>{{ $event->title }}</h3>
            <p>Organization: {{ $event->organization->name }}</p>
            <p>Location: {{ $event->location }}</p>
            <p>Status: {{ $event->status }}</p>

            <a href="{{ route('events.show', $event) }}">View</a>
            <a href="{{ route('events.edit', $event) }}">Edit</a>

            <form action="{{ route('events.destroy', $event) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    @empty
        <p>No events available.</p>
    @endforelse
</body>
</html>