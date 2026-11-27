<!DOCTYPE html>
<html>
<head>
    <title>Tasks Today</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }

        .create-button {
            display: inline-block;
            padding: 10px 15px;
            margin-bottom: 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .edit-button {
            color: #2196F3;
            text-decoration: none;
            font-weight: bold;
            margin-right: 10px;
        }

        .delete-button {
            background-color: #f44336;
            color: white;
            padding: 7px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .delete-button:hover {
            background-color: #d32f2f;
        }
    </style>
</head>

<body>

    <h1>Tasks Today</h1>
    <h3>My Task List</h3>

    <!-- Success Message -->
    @if (session('success'))
        <p class="success">
            {{ session('success') }}
        </p>
    @endif

    <!-- Create Task Button -->
    <a href="{{ route('tasks.create') }}" class="create-button">
        + Create New Task
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Task Title</th>
                <th>Status</th>
                <th>Task Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
                    <td>{{ $task->task_date }}</td>
                    <td>
                        <!-- Edit Button -->
                        <a href="{{ route('tasks.edit', $task->id) }}" class="edit-button">
                            Edit
                        </a>

                        <!-- Delete Button -->
                        <form action="{{ route('tasks.destroy', $task->id) }}"
                              method="POST"
                              style="display: inline;"
                              onsubmit="return confirm('Are you sure you want to delete this task?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-button">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No tasks available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>