@extends('layouts.public')

@section('title', 'Create Task')

@section('content')
    <section class="form-card">
        <h1>Create a Task</h1>

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            @include('tasks._form')

            <button type="submit">Save Task</button>
        </form>
    </section>
@endsection