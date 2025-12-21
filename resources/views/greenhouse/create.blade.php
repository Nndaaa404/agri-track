<form method="POST" action="{{ route('greenhouse.store') }}">
    @csrf
    <input type="text" name="nama_greenhouse" placeholder="Nama Greenhouse">
    <button type="submit">Simpan</button>
</form>
