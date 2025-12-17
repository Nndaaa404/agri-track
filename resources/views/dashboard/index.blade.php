@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endsection
