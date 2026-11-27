@extends('layouts.app')

@section('title', 'Task List')

@section('content')
    <h1>All Tasks</h1>

    @forelse ($tasks as $task)
        <article>
            <h2>{{ $task->title }}</h2>
            <p>Status: {{ $task->status }}</p>
            <p>Date: {{ $task->task_date }}</p>
        </article>
    @empty
        <p>No tasks found.</p>
    @endforelse
    
@endsection