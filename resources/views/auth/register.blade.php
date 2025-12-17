@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <form method="POST" action="/register">
        @csrf
        <input type="text" name="name" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Ulangi Password" required>
        <button type="submit">Daftar</button>
    </form>
@endsection
