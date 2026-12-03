<!DOCTYPE html>
<html>
<head>
    <title>Organization Details</title>
</head>
<body>
    <h1>{{ $organization->name }}</h1>

    <p>Institution: {{ $organization->institution }}</p>
    <p>Description: {{ $organization->description }}</p>

    <a href="{{ route('organizations.index') }}">Back</a>
</body>
</html>