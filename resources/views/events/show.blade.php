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
    <p>Status: {{ $event->status }}</p>

    <a href="{{ route('events.index') }}">Back</a>
</body>
</html>