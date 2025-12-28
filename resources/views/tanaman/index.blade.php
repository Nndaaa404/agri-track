@extends('layouts.app')

@section('title', 'Tanaman')

@section('content')
    <!-- Header Section with Gradient Background -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-2">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="p-2.5 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl shadow-lg shadow-emerald-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4" />
                        </svg>
                    </div>
                    <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">
                        Data Tanaman
                    </h1>
                </div>
                <p class="text-sm text-gray-600 ml-14">Kelola data tanaman yang ada di greenhouse</p>
            </div>

            <a href="{{ route('tanaman.create') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-600/30 hover:shadow-xl hover:shadow-emerald-600/40 hover:-translate-y-0.5 transition-all duration-200">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                Tambah Tanaman
            </a>
        </div>
    </div>

    <!-- Advanced Search and Filter Card -->
    <div class="bg-gradient-to-br from-white to-gray-50/50 border border-gray-200/60 rounded-2xl shadow-xl shadow-gray-200/50 p-6 mb-6 backdrop-blur-sm">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-2.5">
                <div class="p-1.5 bg-emerald-100 rounded-lg">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Pencarian</h3>
            </div>
            <button id="resetFilters" type="button" 
                class="hidden items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-900 hover:border-gray-400 transition-all duration-200 shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Reset
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Cari Tanaman</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-600 transition-colors duration-200"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                    </div>
                    <input id="tanamanSearch" name="q" type="text" placeholder="Cari nama tanaman atau varietas..."
                        class="w-full h-12 pl-11 pr-4 rounded-xl border-2 border-gray-200 bg-white text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all duration-200 shadow-sm hover:border-gray-300">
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4" />
                                </svg>
                                Nama Tanaman
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                Varietas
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
                <tbody id="tanamanTbody" class="divide-y divide-gray-100">
                    @include('tanaman.partials.rows', ['tanaman' => $tanaman])
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="hidden py-16 px-6 text-center">
            <div class="max-w-sm mx-auto">
                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Tidak Ada Data</h3>
                <p class="text-sm text-gray-600 mb-6">Belum ada data tanaman. Klik tombol "Tambah Tanaman" untuk memulai.</p>
                <a href="{{ route('tanaman.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-emerald-600 bg-emerald-50 rounded-lg hover:bg-emerald-100 transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Tambah Tanaman
                </a>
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

        #tanamanTbody tr {
            animation: slideDown 0.3s ease-out;
        }

        #tanamanTbody tr:hover {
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
            const input = document.getElementById('tanamanSearch');
            const tbody = document.getElementById('tanamanTbody');
            const resetBtn = document.getElementById('resetFilters');
            const loadingOverlay = document.getElementById('loadingOverlay');
            const emptyState = document.getElementById('emptyState');
            
            if (!input || !tbody) return;

            let timer = null;
            let isLoading = false;

            // Check if any filter is active
            function checkFiltersActive() {
                const hasFilters = input.value.trim() !== '';
                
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

                try {
                    const res = await fetch(@json(route('tanaman.search')) + '?' + params.toString(), {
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

            // Initial sync
            (function syncInitial() {
                // Check if any initial search needed
                if (input.value.trim() !== '') {
                    runSearch();
                } else {
                    checkFiltersActive();
                }
            })();
        })();
    </script>
@endsection
