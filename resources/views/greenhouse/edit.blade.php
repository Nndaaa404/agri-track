<form method="POST" action="{{ route('greenhouse.update', $greenhouse->id) }}">
    @csrf
    @method('PUT')
    <input type="text" name="nama_greenhouse" value="{{ $greenhouse->nama_greenhouse }}">
    <button type="submit">Update</button>
</form>
