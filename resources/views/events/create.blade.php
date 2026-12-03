<!DOCTYPE html>
<html>
<head>
    <title>Create Event</title>
</head>
<body>
    <h1>Create Event</h1>

    <form action="{{ route('events.store') }}" method="POST">
        @csrf

        <label>Organization</label>
        <select name="organization_id" required>
            <option value="">Select Organization</option>
            @foreach($organizations as $organization)
                <option value="{{ $organization->id }}">
                    {{ $organization->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Event Title</label>
        <input type="text" name="title" required>

        <br><br>

        <label>Description</label>
        <textarea name="description"></textarea>

        <br><br>

        <label>Location</label>
        <input type="text" name="location">

        <br><br>

        <label>Start Date and Time</label>
        <input type="datetime-local" name="starts_at" required>

        <br><br>

        <label>End Date and Time</label>
        <input type="datetime-local" name="ends_at" required>

        <br><br>

        <label>Registration Deadline</label>
        <input type="datetime-local" name="registration_deadline_at">

        <br><br>

        <label>Capacity</label>
        <input type="number" name="capacity" min="1">

        <br><br>

        <label>Status</label>
        <select name="status" required>
            <option value="draft">Draft</option>
            <option value="published">Published</option>
        </select>

        <br><br>

        <button type="submit">Save Event</button>
    </form>

    <a href="{{ route('events.index') }}">Back</a>
</body>
</html>