<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tanaman</title>
</head>
<body>
    <h1>Detail Tanaman</h1>
    <p>Nama: {{ $tanaman->nama }}</p>
    <p>Jenis: {{ $tanaman->jenis }}</p>
    <p>Jumlah: {{ $tanaman->jumlah }}</p>
    <a href="{{ route('tanaman.index') }}">Kembali</a>
</body>
</html>