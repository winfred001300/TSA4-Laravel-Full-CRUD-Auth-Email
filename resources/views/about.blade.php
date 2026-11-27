<!DOCTYPE html>
<html>
<head>
    <title>About Tasks for Today</title>
</head>
<body>

    <h1>About Tasks for Today</h1>

    <p>
        Tasks for Today is a Laravel-based task management
        system designed to help users organize and monitor
        their daily activities.
    </p>

    <h2>Developer Information</h2>

    <p><strong>Developer:</strong> Winfred Guingon</p>

    <p><strong>Framework:</strong> Laravel</p>

    <h2>Navigation</h2>

    <a href="{{ url('/') }}">Home</a> |
    <a href="{{ route('tasks.index') }}">Task List</a> |
    <a href="{{ route('profile.edit') }}">My Profile</a>

</body>
</html>