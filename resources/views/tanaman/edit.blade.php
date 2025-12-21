<form method="POST" action="{{ route('tanaman.update', $tanaman->id) }}">
    @csrf
    @method('PUT')

    <select name="greenhouse_id">
        @foreach ($greenhouses as $g)
            <option value="{{ $g->id }}"
                {{ $tanaman->greenhouse_id == $g->id ? 'selected' : '' }}>
                {{ $g->nama_greenhouse }}
            </option>
        @endforeach
    </select>

    <input type="text" name="nama_tanaman" value="{{ $tanaman->nama_tanaman }}">
    <input type="text" name="varietas" value="{{ $tanaman->varietas }}">

    <button type="submit">Update</button>
</form>