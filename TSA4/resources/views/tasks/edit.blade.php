@extends('layouts.public')

@section('title', 'Edit Task')

@section('content')
    <section class="form-card">
        <h1>Edit Task</h1>

        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')

            @include('tasks._form')

            <button type="submit">Update Task</button>
        </form>
    </section>
@endsection