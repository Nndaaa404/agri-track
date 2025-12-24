@extends('layouts.app')

@section('title', 'Detail Monitoring Aktivitas')

@section('content')
    <div>
        <h1>Detail Aktivitas Siswa</h1>
        <p>Halaman detail monitoring (read-only).</p>
    </div>

    <div>
        <dl>
            <dt>Siswa</dt>
            <dd>{{ optional($aktivitas->user)->name ?? '-' }}</dd>

            <dt>Tanggal</dt>
            <dd>{{ \Carbon\Carbon::parse($aktivitas->tanggal)->format('d/m/Y') }}</dd>

            <dt>Jenis Aktivitas</dt>
            <dd>{{ optional($aktivitas->jenisAktivitas)->nama_aktivitas ?? '-' }}</dd>

            <dt>Greenhouse</dt>
            <dd>{{ optional($aktivitas->greenhouse)->nama_greenhouse ?? '-' }}</dd>

            <dt>Tanaman</dt>
            <dd>{{ optional($aktivitas->tanaman)->nama_tanaman ?? '-' }}</dd>

            <dt>Jumlah Panen</dt>
            <dd>{{ $aktivitas->jumlah_panen ?? '-' }} {{ $aktivitas->satuan ?? '' }}</dd>

            <dt>Deskripsi</dt>
            <dd>{!! nl2br(e($aktivitas->deskripsi)) !!}</dd>
        </dl>

        @if ($aktivitas->foto)
            <div>
                <p>Foto</p>
                <img src="{{ asset('storage/' . $aktivitas->foto) }}" alt="Foto Aktivitas">
            </div>
        @endif

        <p>
            <a href="{{ route('monitoring.aktivitas-siswa.index') }}">Kembali</a>
        </p>
    </div>
@endsection