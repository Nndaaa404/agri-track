@extends('layouts.app')

@section('title', 'Edit Aktivitas')

@section('content')
    <h1>Edit Aktivitas Praktik</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('aktivitas.update', $aktivitas->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label>Greenhouse</label>
            <select name="greenhouse_id" id="greenhouse_id">
                <option value="">-- Pilih Greenhouse --</option>
                @foreach ($greenhouses as $g)
                    <option value="{{ $g->id }}" {{ old('greenhouse_id', $aktivitas->greenhouse_id) == $g->id ? 'selected' : '' }}>{{ $g->nama_greenhouse }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Jenis Aktivitas</label>
            <select name="jenis_aktivitas_id" id="jenis_aktivitas_id">
                <option value="">-- Pilih Jenis Aktivitas --</option>
                @foreach ($jenis as $j)
                    <option value="{{ $j->id }}" data-butuh="{{ $j->butuh_tanaman ? 1 : 0 }}" data-ispanen="{{ $j->is_panen ? 1 : 0 }}" {{ old('jenis_aktivitas_id', $aktivitas->jenis_aktivitas_id) == $j->id ? 'selected' : '' }}>
                        {{ $j->nama_aktivitas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="tanaman_wrapper">
            <label>Tanaman</label>
            <select name="tanaman_id" id="tanaman_id">
                <option value="">-- Pilih Tanaman --</option>
                @foreach ($tanaman as $t)
                    <option value="{{ $t->id }}" data-greenhouse="{{ $t->greenhouse_id }}" {{ old('tanaman_id', $aktivitas->tanaman_id) == $t->id ? 'selected' : '' }}>{{ $t->nama_tanaman }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', $aktivitas->tanggal) }}">
        </div>

        <div>
            <label>Deskripsi</label>
            <textarea name="deskripsi">{{ old('deskripsi', $aktivitas->deskripsi) }}</textarea>
        </div>

        <div id="panen_wrapper">
            <label>Jumlah Panen</label>
            <input type="number" step="0.01" name="jumlah_panen" value="{{ old('jumlah_panen', $aktivitas->jumlah_panen) }}">

            <label>Satuan</label>
            <input type="text" name="satuan" value="{{ old('satuan', $aktivitas->satuan) }}">
        </div>

        <div>
            <label>Foto</label>
            <input type="file" name="foto" accept="image/*">
        </div>

        <div>
            <button type="submit">Update</button>
            <a href="{{ route('aktivitas.index') }}">Batal</a>
        </div>
    </form>

    <script>
        function refreshVisibility() {
            const jenisSelect = document.getElementById('jenis_aktivitas_id');
            const tanamanWrapper = document.getElementById('tanaman_wrapper');
            const panenWrapper = document.getElementById('panen_wrapper');

            const selected = jenisSelect.options[jenisSelect.selectedIndex];
            if (!selected) return;
            const butuh = selected.getAttribute('data-butuh') === '1';
            const ispanen = selected.getAttribute('data-ispanen') === '1';

            if (butuh) {
                tanamanWrapper.style.display = '';
            } else {
                tanamanWrapper.style.display = 'none';
                document.getElementById('tanaman_id').value = '';
            }

            if (ispanen) {
                panenWrapper.style.display = '';
            } else {
                panenWrapper.style.display = 'none';
                document.querySelector('input[name="jumlah_panen"]').value = '';
                document.querySelector('input[name="satuan"]').value = '';
            }
        }

        document.getElementById('jenis_aktivitas_id').addEventListener('change', refreshVisibility);
        window.addEventListener('DOMContentLoaded', refreshVisibility);
    </script>
@endsection
