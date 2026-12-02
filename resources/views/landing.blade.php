@extends('layout')

@section('title', 'Welcome')

@section('content')
    <h1>IT Centre Help Desk</h1>
    <p>Track IT issues in the computer labs and staff rooms.</p>
    @if (session('helpdesk_user'))
        <a class="button" href="{{ route('dashboard') }}">View tickets</a>
    @else
        <a class="button" href="{{ route('login') }}">Staff sign in</a>
    @endif
@endsection