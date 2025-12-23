@extends('layouts.app')

@section('title', 'Aktivitas Praktik')

@section('content')
<div>
    <h1>Aktivitas Praktik</h1>
    <a href="{{ route('aktivitas.create') }}">Tambah Aktivitas</a>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Aktivitas</th>
                <th>Greenhouse</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aktivitas as $a)
                <tr>
                    <td>{{ $a->tanggal }}</td>
                    <td>{{ optional($a->jenisAktivitas)->nama_aktivitas }}</td>
                    <td>{{ optional($a->greenhouse)->nama_greenhouse }}</td>
                    <td>
                        <a href="{{ route('aktivitas.show', $a->id) }}">Detail</a>
                        <a href="{{ route('aktivitas.edit', $a->id) }}">Edit</a>
                        <form action="{{ route('aktivitas.destroy', $a->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada aktivitas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
