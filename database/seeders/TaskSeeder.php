<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = [
            [
                'title' => 'Complete Laravel Assignment',
                'status' => 'pending',
                'task_date' => today(),
            ],
            [
                'title' => 'Review Database Configuration',
                'status' => 'completed',
                'task_date' => today(),
            ],
            [
                'title' => 'Study Web Development',
                'status' => 'pending',
                'task_date' => today(),
            ],
            [
                'title' => 'Prepare Project Documentation',
                'status' => 'pending',
                'task_date' => today()->addDay(),
            ],
            [
                'title' => 'Practice Laravel Routing',
                'status' => 'completed',
                'task_date' => today()->addDay(),
            ],
            [
                'title' => 'Review PHP Programming',
                'status' => 'pending',
                'task_date' => today()->addDays(2),
            ],
            [
                'title' => 'Organize School Requirements',
                'status' => 'pending',
                'task_date' => today()->addDays(2),
            ],
            [
                'title' => 'Finalize System Activities',
                'status' => 'completed',
                'task_date' => today()->addDays(2),
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
