<!DOCTYPE html>
<html>
<head>
    <title>Developer Profile</title>
</head>
<body>

    <h1>Developer Profile</h1>

    <p><strong>Username:</strong> admin</p>

    <p><strong>Full Name:</strong> {{ $user->name }}</p>

    <p><strong>Email:</strong> {{ $user->email }}</p>

    <h2>Navigation</h2>

    <a href="{{ url('/') }}">Home</a> |
    <a href="{{ route('tasks.index') }}">Task List</a> |
    <a href="{{ route('about') }}">About</a>

</body>
</html>