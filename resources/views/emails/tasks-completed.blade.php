<!DOCTYPE html>
<html>
<head>
    <title>Task Completed Notification</title>
</head>
<body>
    <h1>Task Completed!</h1>

    <p>Hello,</p>

    <p>This is to inform you that the following task has been successfully completed:</p>

    <h3>{{ $task->title }}</h3>

    <p><strong>Status:</strong> {{ ucfirst($task->status) }}</p>

    <p><strong>Task Date:</strong> {{ \Carbon\Carbon::parse($task->task_date)->format('F d, Y') }}</p>

    <p>Congratulations on completing your task!</p>

    <p>Regards,<br>
    Tasks for Today Application</p>
</body>
</html>
