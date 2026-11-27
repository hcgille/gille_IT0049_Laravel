@extends('layouts.public')

@section('title', 'Welcome')

@section('content')
    <h1>Today's Tasks</h1>

    @forelse ($tasks as $task)
        <article>
            <h2>
                <a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a>
            </h2>
            <p>Status: {{ $task->status }}</p>
            <p>Date: {{ $task->task_date->format('F j, Y') }}</p>
        </article>
    @empty
        <p>There are no active tasks for today.</p>
    @endforelse
@endsection