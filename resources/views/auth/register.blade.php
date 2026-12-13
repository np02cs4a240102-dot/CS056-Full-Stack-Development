@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Create an account</h1>
    <p class="subtitle">Staff members can register here to manage the institute data.</p>

    @include('partials.errors')

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            <p class="hint">At least 8 characters.</p>
        </div>

        <div class="field">
            <label for="password_confirmation">Confirm password</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
        </div>

        <button type="submit">Register</button>
    </form>

    <p class="hint">Already registered? <a href="{{ route('login') }}">Log in instead</a>.</p>
@endsection
