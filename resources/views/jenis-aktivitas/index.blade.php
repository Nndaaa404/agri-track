@extends('layouts.app')

@section('title', 'Jenis Aktivitas')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Jenis Aktivitas</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola dan atur jenis-jenis aktivitas praktikum siswa</p>
        </div>
        <a href="{{ route('jenis-aktivitas.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-600 text-white font-medium shadow-sm border border-emerald-700/30 hover:bg-emerald-700 transition">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M12 5v14" />
                <path d="M5 12h14" />
            </svg>
            <span>Tambah Jenis Aktivitas</span>
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Cari Jenis Aktivitas</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-500 transition-colors duration-200"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                    </div>
                    <input id="jenisAktivitasSearch" name="q" type="text" placeholder="Ketik nama aktivitas..."
                        class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm">
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Aktivitas</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider w-48">Butuh Tanaman</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider w-36">Panen?</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider w-40">Aksi</th>
                </tr>
            </thead>
            <tbody id="jenisAktivitasTbody" class="divide-y divide-gray-200">
                @include('jenis-aktivitas.partials.rows', ['jenisAktivitas' => $jenisAktivitas])
            </tbody>
        </table>
    </div>

    <script>
        (function() {
            const input = document.getElementById('jenisAktivitasSearch');
            const tbody = document.getElementById('jenisAktivitasTbody');

            if (!input || !tbody) return;

            let timer = null;

            async function runSearch() {
                const params = new URLSearchParams();
                if (input.value.trim() !== '') params.set('q', input.value.trim());

                try {
                    const res = await fetch(@json(route('jenis-aktivitas.search')) + '?' + params.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (res.ok) {
                        const data = await res.json();
                        tbody.innerHTML = data.html;
                    }
                } catch (error) {
                    console.error('Search error:', error);
                }
            }

            input.addEventListener('input', function() {
                clearTimeout(timer);
                timer = setTimeout(runSearch, 400);
            });
        })();
    </script>
@endsection
