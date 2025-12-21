<form method="POST" action="{{ route('tanaman.store') }}">
    @csrf

    <select name="greenhouse_id">
        @foreach ($greenhouses as $g)
            <option value="{{ $g->id }}">{{ $g->nama_greenhouse }}</option>
        @endforeach
    </select>

    <input type="text" name="nama_tanaman" placeholder="Nama Tanaman">
    <input type="text" name="varietas" placeholder="Varietas">

    <button type="submit">Simpan</button>
</form>