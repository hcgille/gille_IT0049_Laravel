<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TaskManagementSeeder extends Seeder
{
    public function run(): void
    {
        Task::query()->delete();
        User::query()->delete();

        User::create([
            'username' => 'student',
            'full_name' => 'Harrold Gille',
            'email' => 'student@example.com',
            'password' => Hash::make('Tsa4Demo123!'),
        ]);

        $tasks = [
            ['title' => 'Review Laravel routes', 'status' => 'pending', 'task_date' => today()->toDateString()],
            ['title' => 'Work on the welcome page', 'status' => 'in progress', 'task_date' => today()->toDateString()],
            ['title' => 'Review project notes', 'status' => 'completed', 'task_date' => today()->toDateString()],
            ['title' => 'Practice Eloquent models', 'status' => 'pending', 'task_date' => today()->subDay()->toDateString()],
            ['title' => 'Organize project files', 'status' => 'pending', 'task_date' => today()->subDay()->toDateString()],
            ['title' => 'Read the next lesson', 'status' => 'completed', 'task_date' => today()->addDay()->toDateString()],
            ['title' => 'Review database migrations', 'status' => 'pending', 'task_date' => today()->addDay()->toDateString()],
            ['title' => 'Plan the next activity', 'status' => 'pending', 'task_date' => today()->addDays(2)->toDateString()],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
