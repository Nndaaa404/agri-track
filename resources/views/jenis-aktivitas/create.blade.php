<form method="POST" action="{{ route('jenis-aktivitas.store') }}">
    @csrf
    <input type="text" name="nama_aktivitas" placeholder="Nama Aktivitas">

    <select name="butuh_tanaman">
        <option value="1">Ya</option>
        <option value="0">Tidak</option>
    </select>

    <button type="submit">Simpan</button>
</form>