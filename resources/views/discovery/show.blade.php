<!DOCTYPE html>
<html>
<head>
    <title>Event Details</title>
</head>
<body>
    <h1>{{ $event->title }}</h1>

    <p>Organization: {{ $event->organization->name }}</p>
    <p>Description: {{ $event->description }}</p>
    <p>Location: {{ $event->location }}</p>
    <p>Start: {{ $event->starts_at->format('d M Y H:i') }}</p>
    <p>End: {{ $event->ends_at->format('d M Y H:i') }}</p>
    <p>Capacity: {{ $event->capacity ?? 'Unlimited' }}</p>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <form action="{{ route('discovery.register', $event) }}" method="POST">
        @csrf
        <button type="submit">Register for Event</button>
    </form>

    <a href="{{ route('discovery.index') }}">Back to Events</a>
</body>
</html>
