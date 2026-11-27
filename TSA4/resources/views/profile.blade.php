@extends('layouts.public')

@section('title', 'Profile')

@section('content')
    <h1>Profile</h1>

    @if ($user)
        <p>Username: {{ $user->username }}</p>
        <p>Full name: {{ $user->full_name }}</p>
        <p>Email: {{ $user->email }}</p>
    @else
        <p>No demo user found.</p>
    @endif
@endsection