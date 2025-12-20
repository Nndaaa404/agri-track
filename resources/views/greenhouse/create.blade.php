<!-- resources/views/greenhouses/create.blade.php -->
@extends('layouts.app')

@section('content')
    <h1>Create Greenhouse</h1>
    <form action="{{ route('greenhouses.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div>
            <label for="location">Location:</label>
            <input type="text" id="location" name="location" required>
        </div>
        <div>
            <label for="area">Area (m2):</label>
            <input type="number" id="area" name="area" required>
        </div>
        <button type="submit">Create</button>
    </form>
@endsection