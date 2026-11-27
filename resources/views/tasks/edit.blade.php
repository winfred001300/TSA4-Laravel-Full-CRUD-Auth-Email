<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .form-container {
            max-width: 500px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        button, .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background-color: #2196F3;
            color: white;
            border: none;
        }

        .back-link {
            background-color: #ddd;
            color: black;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="form-container">

        <h1>Edit Task</h1>

        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="title">Task Title:</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $task->title) }}"
                required
            >

            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="status">Task Status:</label>
            <select id="status" name="status" required>
                <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>
                    In Progress
                </option>

                <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                    Completed
                </option>
            </select>

            @error('status')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="task_date">Task Date:</label>
            <input
                type="date"
                id="task_date"
                name="task_date"
                value="{{ old('task_date', $task->task_date) }}"
                required
            >

            @error('task_date')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit">Update Task</button>

            <a href="{{ route('tasks.index') }}" class="back-link">
                Back to Task List
            </a>

        </form>

    </div>

</body>
</html>