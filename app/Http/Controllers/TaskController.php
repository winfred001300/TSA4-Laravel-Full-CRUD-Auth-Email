<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use App\Mail\TaskCompleted;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    public function welcome()
    {
        $tasks = Task::whereDate('task_date', today())
            ->where('is_archived', false)
            ->get();

        return view('welcome', compact('tasks'));
    }

    public function index()
    {
        $tasks = Task::where('is_archived', false)
            ->orderBy('task_date')
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function profile()
    {
        $user = User::first();

        return view('profile', compact('user'));
    }

    public function about()
    {
        return view('about');
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|in:pending,in_progress,completed',
            'task_date' => 'required|date',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    public function edit($id)
    {
        $task = Task::where('is_archived', false)
            ->findOrFail($id);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|in:pending,in_progress,completed',
            'task_date' => 'required|date',
        ]);

        $task = Task::where('is_archived', false)
            ->findOrFail($id);

        $previousStatus = $task->status;

        $task->update($validated);

        if (
            $previousStatus === 'pending' &&
            $task->status === 'completed'
        ) {
            $user = User::first();

            if ($user && $user->email) {
                Mail::to($user->email)->send(
                    new TaskCompleted($task)
                );
            }
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    public function destroy($id)
    {
        $task = Task::where('is_archived', false)
            ->findOrFail($id);

        $task->update([
            'is_archived' => true,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task archived successfully!');
    }
}
