@extends('layout')

@section('title', 'Sign in')

@section('content')
    <a href="{{ route('landing') }}">Back to home</a>
    <h1>Staff sign in</h1>

    @if ($errors->any())
        <ul class="error" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <label for="username">Username</label>
        <input id="username" name="username" value="{{ old('username') }}"
               autocomplete="username" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password"
               autocomplete="current-password" required>

        <p><button type="submit">Sign in</button></p>
    </form>
@endsection