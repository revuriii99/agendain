<!DOCTYPE html>
<html>
<head>
    <title>Agendain - Organizations</title>
</head>
<body>
    <h1>Organizations</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('organizations.create') }}">Create Organization</a>

    @forelse($organizations as $organization)
        <div>
            <h3>{{ $organization->name }}</h3>
            <p>{{ $organization->institution }}</p>

            <a href="{{ route('organizations.show', $organization) }}">View</a>
            <a href="{{ route('organizations.edit', $organization) }}">Edit</a>

            <form action="{{ route('organizations.destroy', $organization) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    @empty
        <p>No organizations available.</p>
    @endforelse
</body>
</html>