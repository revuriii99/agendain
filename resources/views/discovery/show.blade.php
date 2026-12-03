<!DOCTYPE html>
<html>
<head>
    <title>{{ $event->title }} - Agendain</title>
</head>
<body>

    <a href="{{ route('discovery.index') }}">
        Back to Events
    </a>

    <h1>{{ $event->title }}</h1>

    <p>
        Organization:
        {{ $event->organization->name }}
    </p>

    <p>Description: {{ $event->description }}</p>

    <p>Location: {{ $event->location }}</p>

    <p>
        Start:
        {{ $event->starts_at->format('d M Y H:i') }}
    </p>

    <p>
        End:
        {{ $event->ends_at->format('d M Y H:i') }}
    </p>

    <p>
        Available Capacity:
        {{ $event->capacity === null
            ? 'Unlimited'
            : max(0, $event->capacity - $registeredCount) }}
    </p>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @if($event->registration_deadline_at &&
        now()->greaterThan($event->registration_deadline_at))

        <p>Registration is closed.</p>

    @elseif($event->capacity !== null &&
        $registeredCount >= $event->capacity)

        <p>Registration is full.</p>

    @else

        <h2>Register for this Event</h2>

        <form action="{{ route('discovery.register', $event) }}"
              method="POST">

            @csrf

            <label>Full Name</label>
            <input
                type="text"
                name="participant_name"
                value="{{ old('participant_name') }}"
                required
            >

            @error('participant_name')
                <p>{{ $message }}</p>
            @enderror

            <br><br>

            <label>Email Address</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <p>{{ $message }}</p>
            @enderror

            <br><br>

            <button type="submit">
                Register Now
            </button>

        </form>

    @endif

</body>
</html>