@extends('layouts.app')

@section('title', 'Edit Tanaman')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Edit Tanaman</h1>
        <p class="text-sm text-gray-500 mt-1">Perbarui data tanaman yang sudah ada</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 max-w-2xl">
        <form method="POST" action="{{ route('tanaman.update', $tanaman->id) }}" class="space-y-5">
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Greenhouse</label>
                <div class="relative">
                    <select name="greenhouse_id"
                        class="w-full h-11 px-3 pr-10 rounded-lg border border-gray-300 bg-white text-gray-900 appearance-none focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                        required>
                        <option value="">Pilih Greenhouse</option>
                        @foreach ($greenhouses as $g)
                            <option value="{{ $g->id }}"
                                {{ old('greenhouse_id', $tanaman->greenhouse_id) == $g->id ? 'selected' : '' }}>
                                {{ $g->nama_greenhouse }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
                <p class="mt-1 text-xs text-gray-500">Pilih lokasi greenhouse untuk tanaman ini</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tanaman</label>
                <input type="text" name="nama_tanaman" value="{{ old('nama_tanaman', $tanaman->nama_tanaman) }}"
                    class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                    placeholder="Masukkan nama tanaman" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Varietas</label>
                <input type="text" name="varietas" value="{{ old('varietas', $tanaman->varietas) }}"
                    class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                    placeholder="Masukkan varietas tanaman" required>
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
                <a href="{{ route('tanaman.index') }}"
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
