<!DOCTYPE html>
<html>
<head>
    <title>Tasks for Today</title>
</head>
<body>

    <h1>Tasks for Today</h1>

    <h2>Today's Scheduled Tasks</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Task ID</th>
                <th>Title</th>
                <th>Status</th>
                <th>Task Date</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ ucfirst($task->status) }}</td>
                    <td>{{ $task->task_date }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No tasks scheduled for today.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <a href="{{ route('tasks.index') }}">View All Tasks</a>
    <br><br>

    <a href="{{ route('profile.edit') }}">My Profile</a>
    <br><br>

    <a href="{{ route('about') }}">About</a>

</body>
</html>