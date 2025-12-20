<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Tanaman</title>
</head>
<body>
    <h1>Tambah Tanaman</h1>
    <form action="{{ route('tanaman.store') }}" method="POST">
        @csrf
        <div>
            <label for="nama">Nama Tanaman:</label>
            <input type="text" name="nama" id="nama" required>
        </div>
        <div>
            <label for="jenis">Jenis Tanaman:</label>
            <input type="text" name="jenis" id="jenis" required>
        </div>
        <div>
            <label for="jumlah">Jumlah:</label>
            <input type="number" name="jumlah" id="jumlah" required>
        </div>
        <button type="submit">Simpan</button>
    </form>
    <a href="{{ route('tanaman.index') }}">Kembali</a>
</body>
</html>
<!-- mengubah nama commit -->