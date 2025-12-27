@extends('layouts.app')

@section('title', 'Monitoring Aktivitas Siswa')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Monitoring Aktivitas Siswa</h1>
            <p class="text-sm text-gray-500 mt-1">Halaman monitoring (read-only) untuk guru/admin.</p>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Cari Siswa</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-500 transition-colors duration-200"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                    </div>
                    <input id="aktivitasSearch" name="q" type="text" placeholder="Cari nama siswa..."
                        class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm">
                </div>
            </div>
            <div class="sm:w-48">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Greenhouse</label>
                <div class="relative">
                    <select id="aktivitasGreenhouse" name="greenhouse_id"
                        class="w-full h-11 pl-4 pr-10 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm cursor-pointer">
                        <option value="">Semua Greenhouse</option>
                        <option value="1">Greenhouse A</option>
                        <option value="2">Greenhouse B</option>
                        <option value="3">Greenhouse C</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="sm:w-48">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Jenis Aktivitas</label>
                <div class="relative">
                    <select id="aktivitasJenis" name="jenis_aktivitas_id"
                        class="w-full h-11 pl-4 pr-10 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm cursor-pointer">
                        <option value="">Semua Jenis</option>
                        <option value="1">Penanaman</option>
                        <option value="2">Penyiraman</option>
                        <option value="3">Pemanenan</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Siswa</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aktivitas</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Greenhouse</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanaman</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Panen</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($aktivitas as $a)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->user)->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->jenisAktivitas)->nama_aktivitas ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->greenhouse)->nama_greenhouse ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->tanaman)->nama_tanaman ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            @if (optional($a->jenisAktivitas)->is_panen && $a->jumlah_panen !== null)
                                {{ $a->jumlah_panen }} {{ $a->satuan }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 text-right">
                            <a href="{{ route('monitoring.aktivitas-siswa.show', $a->id) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-100 border border-emerald-200 text-emerald-800 font-medium hover:bg-emerald-200 transition">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                                </svg>
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada aktivitas siswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection