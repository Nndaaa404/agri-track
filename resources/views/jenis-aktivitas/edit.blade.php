@extends('layouts.app')

@section('title', 'Edit Jenis Aktivitas')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Edit Jenis Aktivitas</h1>
        <p class="text-sm text-gray-500 mt-1">Perbarui data jenis aktivitas yang sudah ada</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 max-w-2xl">
        <form method="POST" action="{{ route('jenis-aktivitas.update', $jenisAktivitas->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Aktivitas</label>
                <input type="text" name="nama_aktivitas"
                    value="{{ old('nama_aktivitas', $jenisAktivitas->nama_aktivitas) }}"
                    class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                    placeholder="Masukkan nama aktivitas" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Butuh Tanaman</label>
                <select name="butuh_tanaman"
                    class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60">
                    <option value="1"
                        {{ old('butuh_tanaman', $jenisAktivitas->butuh_tanaman) == 1 ? 'selected' : '' }}>Ya</option>
                    <option value="0"
                        {{ old('butuh_tanaman', $jenisAktivitas->butuh_tanaman) == 0 ? 'selected' : '' }}>Tidak</option>
                </select>
                <p class="mt-1 text-xs text-gray-500">Pilih "Ya" jika aktivitas ini memerlukan data tanaman</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Aktivitas Panen?</label>
                <input type="checkbox" name="is_panen" value="1" {{ old('is_panen', $jenisAktivitas->is_panen) ? 'checked' : '' }}>
                <p class="mt-1 text-xs text-gray-500">Centang jika aktivitas ini merupakan panen</p>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-600 text-white font-medium shadow-sm border border-emerald-700/30 hover:bg-emerald-700 transition">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    Update
                </button>
                <a href="{{ route('jenis-aktivitas.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-white text-gray-700 font-medium border border-gray-300 hover:bg-gray-50 transition">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5" />
                        <path d="M12 19l-7-7 7-7" />
                    </svg>
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
