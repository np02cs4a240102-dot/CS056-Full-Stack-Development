@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>
    <p class="subtitle">Sign in to manage the courses and students of the institute.</p>

    @include('partials.errors')

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </div>

        <button type="submit">Login</button>
    </form>

    <p class="hint">No account yet? <a href="{{ route('register') }}">Register here</a>.</p>
@endsection
