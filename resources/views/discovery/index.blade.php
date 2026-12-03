<!DOCTYPE html>
<html>
<head>
    <title>Agendain - Discover Events</title>
</head>
<body>

    <h1>Discover Events</h1>
    <p>Find and join events around your community.</p>

    @forelse($events as $event)

        <div>
            <h2>{{ $event->title }}</h2>

            <p>
                Organization:
                {{ $event->organization->name }}
            </p>

            <p>
                Location:
                {{ $event->location ?? 'Not specified' }}
            </p>

            <p>
                Date:
                {{ $event->starts_at->format('d M Y H:i') }}
            </p>

            <a href="{{ route('discovery.show', $event) }}">
                View Details
            </a>
        </div>

        <hr>

    @empty

        <p>No upcoming events available.</p>

    @endforelse

</body>
</html>