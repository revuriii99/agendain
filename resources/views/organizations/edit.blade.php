<!DOCTYPE html>
<html>
<head>
    <title>Edit Organization</title>
</head>
<body>
    <h1>Edit Organization</h1>

    <form action="{{ route('organizations.update', $organization) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Organization Name</label>
        <input type="text" name="name" value="{{ $organization->name }}" required>

        <br><br>

        <label>Institution</label>
        <input type="text" name="institution" value="{{ $organization->institution }}">

        <br><br>

        <label>Description</label>
        <textarea name="description">{{ $organization->description }}</textarea>

        <br><br>

        <button type="submit">Update Organization</button>
    </form>

    <a href="{{ route('organizations.index') }}">Back</a>
</body>
</html>