@extends('layouts.public')

@section('title', 'Create Task')

@section('content')
    <h1>Create a Task</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        @include('tasks._form')

        <button type="submit">Save Task</button>
    </form>
@endsection