@extends('layouts.public')

@section('title', 'Task Details')

@section('content')
    <h1>{{ $task->title }}</h1>

    <p>Status: {{ $task->status }}</p>
    <p>Date: {{ $task->task_date->format('F j, Y') }}</p>

    <p><a href="{{ route('tasks.index') }}">Back to Task List</a></p>

    @auth
        <p><a href="{{ route('tasks.edit', $task) }}">Edit this task</a></p>
    @endauth
@endsection