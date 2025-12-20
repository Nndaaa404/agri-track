<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tanaman</title>
</head>
<body>
    <h1>Daftar Tanaman</h1>
    <a href="{{ route('tanaman.create') }}">Tambah Tanaman</a>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Jenis Tanaman</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tanaman as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>
                        <a href="{{ route('tanaman.show', $item->id) }}">Lihat</a>
                        <a href="{{ route('tanaman.edit', $item->id) }}">Edit</a>
                        <a href="{{ route('tanaman.confirmDelete', $item->id) }}">Hapus</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>