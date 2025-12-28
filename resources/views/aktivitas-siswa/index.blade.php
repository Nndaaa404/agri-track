@extends('layouts.app')

@section('title', 'Monitoring Aktivitas Siswa')

@section('content')
    <div class="flex justify-between items-center mb-6 gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Monitoring Aktivitas Siswa</h1>
            <p class="text-sm text-gray-500 mt-1">Halaman monitoring (read-only) untuk guru/admin.</p>
        </div>

        <a id="printPdfBtn" href="{{ route('monitoring.aktivitas-siswa.pdf') }}"
            class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
            Print PDF
        </a>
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
                        @foreach ($greenhouses as $g)
                            <option value="{{ $g->id }}">{{ $g->nama_greenhouse }}</option>
                        @endforeach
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
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Jenis
                    Aktivitas</label>
                <div class="relative">
                    <select id="aktivitasJenis" name="jenis_aktivitas_id"
                        class="w-full h-11 pl-4 pr-10 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm cursor-pointer">
                        <option value="">Semua Jenis</option>
                        @foreach ($jenisAktivitas as $ja)
                            <option value="{{ $ja->id }}">{{ $ja->nama_aktivitas }}</option>
                        @endforeach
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
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Dari Tanggal</label>
                <input id="aktivitasTanggalDari" name="tanggal_dari" type="date"
                    class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm">
            </div>
            <div class="sm:w-48">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Sampai Tanggal</label>
                <input id="aktivitasTanggalSampai" name="tanggal_sampai" type="date"
                    class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm">
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Siswa</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aktivitas
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Greenhouse
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanaman
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Panen</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider w-40">Aksi
                    </th>
                </tr>
            </thead>
            <tbody id="aktivitasSiswaTbody" class="divide-y divide-gray-200">
                @include('aktivitas-siswa.partials.rows', ['aktivitas' => $aktivitas])
            </tbody>
        </table>
    </div>

    <script>
        (function() {
            const input = document.getElementById('aktivitasSearch');
            const greenhouse = document.getElementById('aktivitasGreenhouse');
            const jenis = document.getElementById('aktivitasJenis');
            const tbody = document.getElementById('aktivitasSiswaTbody');
            const printBtn = document.getElementById('printPdfBtn');
            if (!input || !greenhouse || !jenis || !tbody) return;

            let timer = null;
            async function runSearch() {
                const params = new URLSearchParams();
                if (input.value.trim() !== '') params.set('q', input.value.trim());
                if (greenhouse.value !== '') params.set('greenhouse_id', greenhouse.value);
                if (jenis.value !== '') params.set('jenis_aktivitas_id', jenis.value);

                if (printBtn) {
                    printBtn.href = @json(route('monitoring.aktivitas-siswa.pdf')) + (params.toString() ? ('?' + params.toString()) : '');
                }

                const res = await fetch(@json(route('monitoring.aktivitas-siswa.search')) + '?' + params.toString(), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!res.ok) return;
                const data = await res.json();
                tbody.innerHTML = data.html;
            }

            // set initial PDF href
            (function syncPdfHref() {
                const params = new URLSearchParams();
                if (input.value.trim() !== '') params.set('q', input.value.trim());
                if (greenhouse.value !== '') params.set('greenhouse_id', greenhouse.value);
                if (jenis.value !== '') params.set('jenis_aktivitas_id', jenis.value);
                if (printBtn) {
                    printBtn.href = @json(route('monitoring.aktivitas-siswa.pdf')) + (params.toString() ? ('?' + params.toString()) : '');
                }
            })();

            input.addEventListener('input', function() {
                clearTimeout(timer);
                timer = setTimeout(runSearch, 300);
            });
            greenhouse.addEventListener('change', runSearch);
            jenis.addEventListener('change', runSearch);
        })();
    </script>
@endsection
