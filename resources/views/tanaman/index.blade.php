<h1>Data Tanaman</h1>

<a href="{{ route('tanaman.create') }}">Tambah</a>

@foreach ($tanaman as $t)
    <div>
        {{ $t->nama_tanaman }} ({{ $t->varietas }}) -
        Greenhouse: {{ $t->greenhouse->nama_greenhouse }}

        <a href="{{ route('tanaman.edit', $t->id) }}">Edit</a>

        <form action="{{ route('tanaman.destroy', $t->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </div>
@endforeach