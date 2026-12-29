@extends('layouts.app')

@section('title', 'Monitoring Aktivitas Siswa')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Monitoring Aktivitas Siswa</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau dan analisis semua aktivitas praktikum siswa secara real-time</p>
        </div>
        {{-- [MR-02] Sebelum: tombol Export PDF tidak membawa filter awal saat halaman dibuka dengan query string.
             Sesudah: query tombol PDF dibangun dari $filters hasil normalisasi controller (tanggal terbalik sudah rapi). --}}
        @php
            $initialPdfParams = array_filter([
                'q' => $filters['q'],
                'greenhouse_id' => $filters['greenhouse_id'],
                'jenis_aktivitas_id' => $filters['jenis_aktivitas_id'],
                'tanggal_dari' => $filters['tanggal_dari'],
                'tanggal_sampai' => $filters['tanggal_sampai'],
            ], fn ($v) => $v !== null && $v !== '');
        @endphp
        <a id="printPdfBtn" href="{{ route('monitoring.aktivitas-siswa.pdf', $initialPdfParams) }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-600 text-white font-medium shadow-sm border border-emerald-700/30 hover:bg-emerald-700 transition">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            <span>Export PDF</span>
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Cari Siswa</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-500 transition-colors duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <input id="aktivitasSearch" name="q" type="text" placeholder="Ketik nama siswa..." value="{{ request('q') }}"
                        class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Greenhouse</label>
                <div class="relative">
                    <select id="aktivitasGreenhouse" name="greenhouse_id"
                        class="w-full h-11 pl-4 pr-10 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm cursor-pointer">
                        <option value="">Semua</option>
                        @foreach ($greenhouses as $g)
                            <option value="{{ $g->id }}" @selected((string) $g->id === (string) request('greenhouse_id'))>{{ $g->nama_greenhouse }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Jenis Aktivitas</label>
                <div class="relative">
                    <select id="aktivitasJenis" name="jenis_aktivitas_id"
                        class="w-full h-11 pl-4 pr-10 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm cursor-pointer">
                        <option value="">Semua</option>
                        @foreach ($jenisAktivitas as $ja)
                            <option value="{{ $ja->id }}" @selected((string) $ja->id === (string) request('jenis_aktivitas_id'))>{{ $ja->nama_aktivitas }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Dari Tanggal</label>
                <div class="relative">
                    <input id="aktivitasTanggalDari" name="tanggal_dari" type="date" value="{{ request('tanggal_dari') }}"
                        class="w-full h-11 pl-4 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Sampai Tanggal</label>
                <div class="relative">
                    <input id="aktivitasTanggalSampai" name="tanggal_sampai" type="date" value="{{ request('tanggal_sampai') }}"
                        class="w-full h-11 pl-4 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm">
                </div>
            </div>
        </div>
    </div>

    {{-- [MR-02] Penambahan baru: menampilkan periode aktif hasil normalisasi agar konsisten dengan hasil query & PDF. --}}
    <div class="flex items-center justify-between mb-3 px-1">
        <p class="text-sm text-gray-600">
            Periode aktif:
            <span id="periodeLabel" class="font-semibold text-gray-800">{{ $filters['periode_label'] }}</span>
        </p>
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
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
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
            const tanggalDari = document.getElementById('aktivitasTanggalDari');
            const tanggalSampai = document.getElementById('aktivitasTanggalSampai');
            const tbody = document.getElementById('aktivitasSiswaTbody');
            const printBtn = document.getElementById('printPdfBtn');
            const periodeLabel = document.getElementById('periodeLabel');

            if (!input || !greenhouse || !jenis || !tbody) return;

            let timer = null;

            async function runSearch() {
                const params = new URLSearchParams();
                if (input.value.trim() !== '') params.set('q', input.value.trim());
                if (greenhouse.value !== '') params.set('greenhouse_id', greenhouse.value);
                if (jenis.value !== '') params.set('jenis_aktivitas_id', jenis.value);
                if (tanggalDari.value !== '') params.set('tanggal_dari', tanggalDari.value);
                if (tanggalSampai.value !== '') params.set('tanggal_sampai', tanggalSampai.value);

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

                        // [MR-02] Perbarui teks "Periode aktif" berdasarkan hasil normalisasi dari server.
                        if (periodeLabel && data.periode_label) {
                            periodeLabel.textContent = data.periode_label;
                        }

                        // [MR-02] Sebelum: link PDF langsung memakai input tanggal mentah dari form.
                        // Sesudah: link PDF memakai data.tanggal_dari & data.tanggal_sampai yang sudah dinormalisasi server.
                        if (printBtn) {
                            const pdfParams = new URLSearchParams();
                            if (input.value.trim() !== '') pdfParams.set('q', input.value.trim());
                            if (greenhouse.value !== '') pdfParams.set('greenhouse_id', greenhouse.value);
                            if (jenis.value !== '') pdfParams.set('jenis_aktivitas_id', jenis.value);
                            if (data.tanggal_dari) pdfParams.set('tanggal_dari', data.tanggal_dari);
                            if (data.tanggal_sampai) pdfParams.set('tanggal_sampai', data.tanggal_sampai);
                            printBtn.href = @json(route('monitoring.aktivitas-siswa.pdf')) + (pdfParams.toString() ? ('?' + pdfParams.toString()) : '');
                        }
                    }
                } catch (error) {
                    console.error('Search error:', error);
                }
            }

            input.addEventListener('input', function() {
                clearTimeout(timer);
                timer = setTimeout(runSearch, 400);
            });

            greenhouse.addEventListener('change', runSearch);
            jenis.addEventListener('change', runSearch);
            tanggalDari.addEventListener('change', runSearch);
            tanggalSampai.addEventListener('change', runSearch);
        })();
    </script>
@endsection
