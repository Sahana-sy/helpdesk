@extends('layout')

@section('title', 'Welcome')

@section('content')
    <h1>IT Centre Help Desk</h1>
    <p>Track IT issues in the computer labs and staff rooms.</p>
    <a class="button" href="{{ route('login') }}">Staff sign in</a>
@endsection