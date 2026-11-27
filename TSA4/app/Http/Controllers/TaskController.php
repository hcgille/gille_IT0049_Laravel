<?php

namespace App\Http\Controllers;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('is_archived', false)
            ->orderBy('task_date')
            ->orderBy('title')
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create', ['task' => new Task()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'task_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,done'],
        ]);

        Task::create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        abort_if($task->is_archived, 404);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        abort_if($task->is_archived, 404);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->is_archived, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'task_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,done'],
        ]);

        $wasAlreadyDone = $task->status === 'done';

        $task->update($validated);

        if (! $wasAlreadyDone && $task->status === 'done') {
            Mail::to(config('services.task_notifications.recipient'))
                ->send(new TaskCompletedMail($task));
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->is_archived = true;
        $task->save();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task archived successfully.');
    }
}