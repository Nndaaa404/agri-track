<h1>Jenis Aktivitas</h1>

<a href="{{ route('jenis-aktivitas.create') }}">Tambah</a>

@foreach ($jenisAktivitas as $ja)
    <div>
        {{ $ja->nama_aktivitas }} |
        Butuh Tanaman: {{ $ja->butuh_tanaman ? 'Ya' : 'Tidak' }}

        <a href="{{ route('jenis-aktivitas.edit', $ja->id) }}">Edit</a>

        <form action="{{ route('jenis-aktivitas.destroy', $ja->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </div>
@endforeach