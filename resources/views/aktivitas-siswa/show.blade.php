@extends('layouts.app')

@section('title', 'Detail Monitoring Aktivitas')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Detail Aktivitas Siswa</h1>
        <p class="text-sm text-gray-500 mt-1">Halaman detail monitoring (read-only) untuk guru/admin.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 max-w-4xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Siswa</label>
                    <div class="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                        {{ optional($aktivitas->user)->name ?? '-' }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <div class="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                        {{ \Carbon\Carbon::parse($aktivitas->tanggal)->format('d F Y') }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Aktivitas</label>
                    <div class="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                        {{ optional($aktivitas->jenisAktivitas)->nama_aktivitas ?? '-' }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Greenhouse</label>
                    <div class="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                        {{ optional($aktivitas->greenhouse)->nama_greenhouse ?? '-' }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanaman</label>
                    <div class="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                        {{ optional($aktivitas->tanaman)->nama_tanaman ?? '-' }}</div>
                </div>

                @if (optional($aktivitas->jenisAktivitas)->is_panen)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Panen (kg)</label>
                        <div class="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $aktivitas->jumlah_panen ?? '-' }} kg</div>
                    </div>
                @endif
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <div class="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-lg min-h-[80px] whitespace-pre-line">
                        {!! nl2br(e($aktivitas->deskripsi)) !!}</div>
                </div>

                @if ($aktivitas->foto)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <img src="{{ asset('storage/' . $aktivitas->foto) }}" alt="Foto Aktivitas"
                                class="w-full h-48 object-cover rounded-lg border border-gray-200">
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-3 pt-6 border-t border-gray-200 mt-6">
            <a href="{{ route('monitoring.aktivitas-siswa.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-white text-gray-700 font-medium border border-gray-300 hover:bg-gray-50 transition">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5" />
                    <path d="M12 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>
    </div>
@endsection
