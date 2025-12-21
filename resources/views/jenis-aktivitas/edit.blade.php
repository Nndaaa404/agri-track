<form method="POST" action="{{ route('jenis-aktivitas.update', $jenisAktivitas->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="nama_aktivitas" value="{{ $jenisAktivitas->nama_aktivitas }}">

    <select name="butuh_tanaman">
        <option value="1" {{ $jenisAktivitas->butuh_tanaman ? 'selected' : '' }}>Ya</option>
        <option value="0" {{ !$jenisAktivitas->butuh_tanaman ? 'selected' : '' }}>Tidak</option>
    </select>

    <button type="submit">Update</button>
</form>