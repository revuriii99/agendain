<!DOCTYPE html>
<html>
<head>
    <title>Create Organization</title>
</head>
<body>
    <h1>Create Organization</h1>

    <form action="{{ route('organizations.store') }}" method="POST">
        @csrf

        <label>Organization Name</label>
        <input type="text" name="name" required>

        <br><br>

        <label>Institution</label>
        <input type="text" name="institution">

        <br><br>

        <label>Description</label>
        <textarea name="description"></textarea>

        <br><br>

        <button type="submit">Save Organization</button>
    </form>

    <a href="{{ route('organizations.index') }}">Back</a>
</body>
</html>