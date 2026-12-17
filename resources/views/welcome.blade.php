@extends('layouts.app')

@section('content')
<div class="text-center py-5">
    @auth
        <h1 class="display-5">Welcome, {{ auth()->user()->name }}</h1>
        <p class="lead">You are currently logged in to TaskTrack.</p>

        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    @else
        <h1 class="display-5">Welcome to TaskTrack</h1>
        <p class="lead">Manage your projects and tasks in one place.</p>
        <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
        <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
    @endauth
</div>
@endsection
