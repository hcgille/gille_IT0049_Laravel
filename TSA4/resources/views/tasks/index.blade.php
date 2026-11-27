@extends('layouts.public')

@section('title', 'Task List')

@section('content')
    <h1>All Active Tasks</h1>

    @auth
        <p><a href="{{ route('tasks.create') }}">Create a Task</a></p>
    @endauth

    @forelse ($tasks as $task)
        <article>
            <h2>
                <a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a>
            </h2>

            <p>
                Status:
                <strong class="{{ $task->status === 'done' ? 'status-done' : 'status-pending' }}">
                    {{ ucfirst($task->status) }}
                </strong>
            </p>
            <p>Date: {{ $task->task_date->format('F j, Y') }}</p>

            @auth
                <a href="{{ route('tasks.edit', $task) }}">Edit</a>

                <form action="{{ route('tasks.destroy', $task) }}"
                      method="POST"
                      style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Archive</button>
                </form>
            @endauth
        </article>
    @empty
        <p>No active tasks found.</p>
    @endforelse
@endsection