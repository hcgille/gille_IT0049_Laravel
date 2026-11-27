@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <h1>Profile</h1>

    @if ($user)
        <p>Username: {{ $user->username }}</p>
        <p>Full name: {{ $user->full_name }}</p>
        <p>Email: {{ $user->email }}</p>
    @else
        <p>No demo user was found. Run the seeder.</p>
    @endif
    
@endsection