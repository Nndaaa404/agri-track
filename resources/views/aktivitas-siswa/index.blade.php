@extends('layouts.app')

@section('title', 'Monitoring Aktivitas Siswa')

@section('content')
    <!-- Header Section with Gradient Background -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-2">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="p-2.5 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl shadow-lg shadow-emerald-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">
                        Monitoring Aktivitas Siswa
                    </h1>
                </div>
                <p class="text-sm text-gray-600 ml-14">Pantau dan analisis semua aktivitas praktikum siswa secara real-time</p>
            </div>

            <a id="printPdfBtn" href="{{ route('monitoring.aktivitas-siswa.pdf') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-gray-900 to-gray-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-gray-900/30 hover:shadow-xl hover:shadow-gray-900/40 hover:-translate-y-0.5 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Export PDF
            </a>
        </div>
    </div>

    <!-- Advanced Search and Filter Card -->
    <div class="bg-gradient-to-br from-white to-gray-50/50 border border-gray-200/60 rounded-2xl shadow-xl shadow-gray-200/50 p-6 mb-6 backdrop-blur-sm">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-2.5">
                <div class="p-1.5 bg-emerald-100 rounded-lg">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Filter & Pencarian</h3>
            </div>
            <button id="resetFilters" type="button" 
                class="hidden items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-900 hover:border-gray-400 transition-all duration-200 shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Reset
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Cari Siswa</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-600 transition-colors duration-200"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                    </div>
                    <input id="aktivitasSearch" name="q" type="text" placeholder="Ketik nama siswa..." value="{{ request('q') }}"
                        class="w-full h-12 pl-11 pr-4 rounded-xl border-2 border-gray-200 bg-white text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-200 shadow-sm hover:border-gray-300">
                </div>
            </div>
            
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Greenhouse</label>
                <div class="relative">
                    <select id="aktivitasGreenhouse" name="greenhouse_id"
                        class="w-full h-12 pl-4 pr-10 rounded-xl border-2 border-gray-200 bg-white text-gray-900 appearance-none focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-200 shadow-sm cursor-pointer hover:border-gray-300 font-medium">
                        <option value="">Semua</option>
                        @foreach ($greenhouses as $g)
                            <option value="{{ $g->id }}" @selected((string) $g->id === (string) request('greenhouse_id'))>{{ $g->nama_greenhouse }}</option>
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

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Jenis Aktivitas</label>
                <div class="relative">
                    <select id="aktivitasJenis" name="jenis_aktivitas_id"
                        class="w-full h-12 pl-4 pr-10 rounded-xl border-2 border-gray-200 bg-white text-gray-900 appearance-none focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-200 shadow-sm cursor-pointer hover:border-gray-300 font-medium">
                        <option value="">Semua</option>
                        @foreach ($jenisAktivitas as $ja)
                            <option value="{{ $ja->id }}" @selected((string) $ja->id === (string) request('jenis_aktivitas_id'))>{{ $ja->nama_aktivitas }}</option>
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

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Dari Tanggal</label>
                <div class="relative">
                    <input id="aktivitasTanggalDari" name="tanggal_dari" type="date" value="{{ request('tanggal_dari') }}"
                        class="w-full h-12 pl-4 pr-4 rounded-xl border-2 border-gray-200 bg-white text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-200 shadow-sm hover:border-gray-300 font-medium">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Sampai Tanggal</label>
                <div class="relative">
                    <input id="aktivitasTanggalSampai" name="tanggal_sampai" type="date" value="{{ request('tanggal_sampai') }}"
                        class="w-full h-12 pl-4 pr-4 rounded-xl border-2 border-gray-200 bg-white text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-200 shadow-sm hover:border-gray-300 font-medium">
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card with Enhanced Styling -->
    <div class="bg-white border border-gray-200/60 rounded-2xl shadow-xl shadow-gray-200/50 overflow-hidden relative">
        <!-- Loading Overlay -->
        <div id="loadingOverlay" class="hidden absolute inset-0 bg-white/80 backdrop-blur-sm z-10 flex items-center justify-center">
            <div class="flex flex-col items-center gap-3">
                <div class="relative">
                    <div class="w-12 h-12 rounded-full border-4 border-gray-200"></div>
                    <div class="w-12 h-12 rounded-full border-4 border-emerald-500 border-t-transparent animate-spin absolute top-0 left-0"></div>
                </div>
                <p class="text-sm font-medium text-gray-600">Memuat data...</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100/50 border-b-2 border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Tanggal
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Siswa
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                Aktivitas
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Greenhouse
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                Tanaman
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Panen
                            </div>
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center justify-end gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                </svg>
                                Aksi
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody id="aktivitasSiswaTbody" class="divide-y divide-gray-100">
                    @include('aktivitas-siswa.partials.rows', ['aktivitas' => $aktivitas])
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="hidden py-16 px-6 text-center">
            <div class="max-w-sm mx-auto">
                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Tidak Ada Data</h3>
                <p class="text-sm text-gray-600 mb-6">Tidak ada aktivitas yang sesuai dengan filter yang Anda pilih.</p>
                <button type="button" onclick="document.getElementById('resetFilters').click()"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-emerald-600 bg-emerald-50 rounded-lg hover:bg-emerald-100 transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Reset Filter
                </button>
            </div>
        </div>
    </div>

    <style>
        /* Custom animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #aktivitasSiswaTbody tr {
            animation: slideDown 0.3s ease-out;
        }

        #aktivitasSiswaTbody tr:hover {
            background: linear-gradient(to right, #f9fafb, #f3f4f6);
            transform: translateX(2px);
            transition: all 0.2s ease;
        }

        /* Smooth focus transitions */
        input:focus, select:focus {
            animation: focusPulse 0.3s ease-out;
        }

        @keyframes focusPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4);
            }
            100% {
                box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
            }
        }
    </style>

    <script>
        (function() {
            const input = document.getElementById('aktivitasSearch');
            const greenhouse = document.getElementById('aktivitasGreenhouse');
            const jenis = document.getElementById('aktivitasJenis');
            const tanggalDari = document.getElementById('aktivitasTanggalDari');
            const tanggalSampai = document.getElementById('aktivitasTanggalSampai');
            const tbody = document.getElementById('aktivitasSiswaTbody');
            const printBtn = document.getElementById('printPdfBtn');
            const resetBtn = document.getElementById('resetFilters');
            const loadingOverlay = document.getElementById('loadingOverlay');
            const emptyState = document.getElementById('emptyState');
            
            if (!input || !greenhouse || !jenis || !tbody) return;

            let timer = null;
            let isLoading = false;

            // Check if any filter is active
            function checkFiltersActive() {
                const hasFilters = input.value.trim() !== '' || 
                                 greenhouse.value !== '' || 
                                 jenis.value !== '' ||
                                 tanggalDari.value !== '' ||
                                 tanggalSampai.value !== '';
                
                if (hasFilters) {
                    resetBtn.classList.remove('hidden');
                    resetBtn.classList.add('inline-flex');
                } else {
                    resetBtn.classList.add('hidden');
                    resetBtn.classList.remove('inline-flex');
                }
            }

            // Reset all filters
            resetBtn.addEventListener('click', function() {
                input.value = '';
                greenhouse.value = '';
                jenis.value = '';
                tanggalDari.value = '';
                tanggalSampai.value = '';
                checkFiltersActive();
                runSearch();
            });

            async function runSearch() {
                if (isLoading) return;
                isLoading = true;

                // Show loading
                if (loadingOverlay) {
                    loadingOverlay.classList.remove('hidden');
                }

                const params = new URLSearchParams();
                if (input.value.trim() !== '') params.set('q', input.value.trim());
                if (greenhouse.value !== '') params.set('greenhouse_id', greenhouse.value);
                if (jenis.value !== '') params.set('jenis_aktivitas_id', jenis.value);
                if (tanggalDari.value !== '') params.set('tanggal_dari', tanggalDari.value);
                if (tanggalSampai.value !== '') params.set('tanggal_sampai', tanggalSampai.value);

                // Update PDF link
                if (printBtn) {
                    printBtn.href = @json(route('monitoring.aktivitas-siswa.pdf')) + (params.toString() ? ('?' + params.toString()) : '');
                }

                try {
                    const res = await fetch(@json(route('monitoring.aktivitas-siswa.search')) + '?' + params.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (res.ok) {
                        const data = await res.json();
                        tbody.innerHTML = data.html;

                        // Show empty state if no results
                        if (data.html.trim() === '' || tbody.children.length === 0) {
                            emptyState.classList.remove('hidden');
                            tbody.closest('table').classList.add('hidden');
                        } else {
                            emptyState.classList.add('hidden');
                            tbody.closest('table').classList.remove('hidden');
                        }
                    }
                } catch (error) {
                    console.error('Search error:', error);
                } finally {
                    // Hide loading
                    if (loadingOverlay) {
                        setTimeout(() => {
                            loadingOverlay.classList.add('hidden');
                            isLoading = false;
                        }, 200);
                    } else {
                        isLoading = false;
                    }
                }

                checkFiltersActive();
            }

            // Initial check
            checkFiltersActive();

            // Event listeners with debounce for text input
            input.addEventListener('input', function() {
                clearTimeout(timer);
                timer = setTimeout(runSearch, 400);
            });

            // Immediate search for dropdowns and dates
            greenhouse.addEventListener('change', runSearch);
            jenis.addEventListener('change', runSearch);
            tanggalDari.addEventListener('change', runSearch);
            tanggalSampai.addEventListener('change', runSearch);

            // Initial sync PDF href
            (function syncPdfHref() {
                const params = new URLSearchParams();
                if (input.value.trim() !== '') params.set('q', input.value.trim());
                if (greenhouse.value !== '') params.set('greenhouse_id', greenhouse.value);
                if (jenis.value !== '') params.set('jenis_aktivitas_id', jenis.value);
                if (tanggalDari.value !== '') params.set('tanggal_dari', tanggalDari.value);
                if (tanggalSampai.value !== '') params.set('tanggal_sampai', tanggalSampai.value);
                if (printBtn) {
                    printBtn.href = @json(route('monitoring.aktivitas-siswa.pdf')) + (params.toString() ? ('?' + params.toString()) : '');
                }
            })();
        })();
    </script>
@endsection
