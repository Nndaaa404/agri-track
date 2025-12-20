@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Tanaman: {{ $plant->name }}</h1>
    
    <form action="{{ route('plants.update', $plant->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Nama Tanaman</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $plant->name }}" required>
        </div>

        <div class="form-group">
            <label for="description">Jenis Tanaman</label>
            <textarea class="form-control" id="description" name="description" required>{{ $plant->description }}</textarea>
        </div>

        <div class="form-group">
            <label for="quantity">Jumlah</label>
            <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $plant->quantity }}" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="{{ route('plants.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection