<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
</head>
<body>
    <h1>Edit Event</h1>

    <form action="{{ route('events.update', $event) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Organization</label>
        <select name="organization_id" required>
            @foreach($organizations as $organization)
                <option value="{{ $organization->id }}"
                    {{ $event->organization_id == $organization->id ? 'selected' : '' }}>
                    {{ $organization->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Event Title</label>
        <input type="text" name="title" value="{{ $event->title }}" required>

        <br><br>

        <label>Description</label>
        <textarea name="description">{{ $event->description }}</textarea>

        <br><br>

        <label>Location</label>
        <input type="text" name="location" value="{{ $event->location }}">

        <br><br>

        <label>Start Date and Time</label>
        <input type="datetime-local" name="starts_at"
            value="{{ $event->starts_at->format('Y-m-d\TH:i') }}" required>

        <br><br>

        <label>End Date and Time</label>
        <input type="datetime-local" name="ends_at"
            value="{{ $event->ends_at->format('Y-m-d\TH:i') }}" required>

        <br><br>

        <label>Registration Deadline</label>
        <input type="datetime-local" name="registration_deadline_at"
            value="{{ $event->registration_deadline_at?->format('Y-m-d\TH:i') }}">

        <br><br>

        <label>Capacity</label>
        <input type="number" name="capacity" min="1"
            value="{{ $event->capacity }}">

        <br><br>

        <label>Status</label>
        <select name="status" required>
            <option value="draft" {{ $event->status == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ $event->status == 'published' ? 'selected' : '' }}>Published</option>
        </select>

        <br><br>

        <button type="submit">Update Event</button>
    </form>

    <a href="{{ route('events.index') }}">Back</a>
</body>
</html>