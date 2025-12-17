@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <form method="POST" action="/login">
        @csrf
        <input type="email" name="email">
        <input type="password" name="password">
        <button type="submit">Login</button>
    </form>
@endsection
