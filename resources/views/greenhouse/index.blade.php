<!-- resources/views/greenhouses/index.blade.php -->
@extends('layouts.app')

@section('content')
    <h1>Greenhouses</h1>
    <a href="{{ route('greenhouses.create') }}">Create New Greenhouse</a>
    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>Location</th>
                <th>Area (m2)</th>
                <th>Temperature</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($greenhouses as $greenhouse)
                <tr>
                    <td><a href="{{ route('greenhouses.show', $greenhouse) }}">{{ $greenhouse->name }}</a></td>
                    <td>{{ $greenhouse->location }}</