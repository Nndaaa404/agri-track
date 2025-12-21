<h1>Data Greenhouse</h1>

<a href="{{ route('greenhouse.create') }}">Tambah</a>

@foreach ($greenhouses as $g)
    <div>
        {{ $g->nama_greenhouse }}
        <a href="{{ route('greenhouse.edit', $g->id) }}">Edit</a>
        <form action="{{ route('greenhouse.destroy', $g->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </div>
@endforeach
