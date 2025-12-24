@extends('layouts.app')

@section('title', 'Monitoring Aktivitas Siswa')

@section('content')
    <div>
        <h1>Monitoring Aktivitas Siswa</h1>
        <p>Halaman monitoring (read-only) untuk guru/admin.</p>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Aktivitas</th>
                    <th>Greenhouse</th>
                    <th>Tanaman</th>
                    <th>Panen</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aktivitas as $a)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ optional($a->user)->name ?? '-' }}</td>
                        <td>{{ optional($a->jenisAktivitas)->nama_aktivitas ?? '-' }}</td>
                        <td>{{ optional($a->greenhouse)->nama_greenhouse ?? '-' }}</td>
                        <td>{{ optional($a->tanaman)->nama_tanaman ?? '-' }}</td>
                        <td>
                            @if (optional($a->jenisAktivitas)->is_panen && $a->jumlah_panen !== null)
                                {{ $a->jumlah_panen }} {{ $a->satuan }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('monitoring.aktivitas-siswa.show', $a->id) }}">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada aktivitas siswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection