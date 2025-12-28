<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Report Monitoring Aktivitas Siswa</title>
</head>
<body>
    <h1>Report Monitoring Aktivitas Siswa</h1>

    <p>Dibuat: {{ $generatedAt }}</p>
    <p>
        Filter:
        q={{ $filters['q'] !== '' ? $filters['q'] : '-' }},
        greenhouse_id={{ $filters['greenhouse_id'] ?: '-' }},
        jenis_aktivitas_id={{ $filters['jenis_aktivitas_id'] ?: '-' }}
    </p>
    <p>Total data: {{ $aktivitas->count() }}</p>

    @forelse ($aktivitas as $a)
        <hr>
        <p>
            tanggal: {{ $a->tanggal }}<br>
            siswa: {{ $a->user?->name ?? '-' }}<br>
            jenis_aktivitas: {{ $a->jenisAktivitas?->nama_aktivitas ?? '-' }}<br>
            greenhouse: {{ $a->greenhouse?->nama_greenhouse ?? '-' }}<br>
            tanaman: {{ $a->tanaman?->nama_tanaman ?? '-' }}<br>
            panen_kg: @if ($a->jenisAktivitas?->is_panen){{ $a->jumlah_panen }}@else-@endif<br>
            deskripsi: {{ $a->deskripsi ?? '-' }}
        </p>
    @empty
        <p>Tidak ada data.</p>
    @endforelse
</body>
</html>
