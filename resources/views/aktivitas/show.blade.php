@extends('layouts.app')

@section('title', 'Detail Aktivitas')

@section('content')
<div>
    <h1>Detail Aktivitas Praktik</h1>

    <p><strong>Tanggal:</strong> {{ $aktivitas->tanggal }}</p>
    <p><strong>Jenis Aktivitas:</strong> {{ optional($aktivitas->jenisAktivitas)->nama_aktivitas }}</p>
    <p><strong>Greenhouse:</strong> {{ optional($aktivitas->greenhouse)->nama_greenhouse }}</p>

    @if(optional($aktivitas->jenisAktivitas)->butuh_tanaman)
        <p><strong>Tanaman:</strong> {{ optional($aktivitas->tanaman)->nama_tanaman ?? '-' }}</p>
    @endif

    <p><strong>Deskripsi:</strong></p>
    <div>{!! nl2br(e($aktivitas->deskripsi)) !!}</div>

    @if($aktivitas->foto)
        <p><strong>Foto:</strong></p>
        <div>
            <img src="{{ asset('storage/' . $aktivitas->foto) }}" alt="Foto Aktivitas">
        </div>
    @endif

    @if(optional($aktivitas->jenisAktivitas)->is_panen)
        <p><strong>Jumlah Panen:</strong> {{ $aktivitas->jumlah_panen ?? '-' }} {{ $aktivitas->satuan ?? '' }}</p>
    @endif

    <p><a href="{{ route('aktivitas.index') }}">Kembali</a></p>
</div>

@endsection
