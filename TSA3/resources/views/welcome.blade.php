@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <h1>Today's Tasks</h1>
    <p>{{ today()->format('F j, Y') }}</p>

    @forelse ($tasks as $task)
        <article>
            <h2>{{ $task->title }}</h2>
            <p>Status: {{ $task->status }}</p>
            <p>Date: {{ $task->task_date }}</p>
        </article>
    @empty
        <p>There are no tasks for today.</p>
    @endforelse
    
@endsection