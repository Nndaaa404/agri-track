@extends('layouts.app')

@section('title', 'Edit Aktivitas')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Edit Aktivitas Praktik</h1>
        <p class="text-sm text-gray-500 mt-1">Ubah data aktivitas praktik yang dipilih</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 max-w-2xl">
        <form method="POST" action="{{ route('aktivitas.update', $aktivitas->id) }}" enctype="multipart/form-data" class="space-y-5">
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
                    <select name="greenhouse_id" id="greenhouse_id"
                        class="w-full h-11 px-3 pr-10 rounded-lg border border-gray-300 bg-white text-gray-900 appearance-none focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60" required>
                        <option value="">-- Pilih Greenhouse --</option>
                        @foreach ($greenhouses as $g)
                            <option value="{{ $g->id }}" {{ old('greenhouse_id', $aktivitas->greenhouse_id) == $g->id ? 'selected' : '' }}>{{ $g->nama_greenhouse }}</option>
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Aktivitas</label>
                <div class="relative">
                    <select name="jenis_aktivitas_id" id="jenis_aktivitas_id"
                        class="w-full h-11 px-3 pr-10 rounded-lg border border-gray-300 bg-white text-gray-900 appearance-none focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60" required>
                        <option value="">-- Pilih Jenis Aktivitas --</option>
                        @foreach ($jenis as $j)
                            <option value="{{ $j->id }}" data-butuh="{{ $j->butuh_tanaman ? 1 : 0 }}" data-ispanen="{{ $j->is_panen ? 1 : 0 }}" {{ old('jenis_aktivitas_id', $aktivitas->jenis_aktivitas_id) == $j->id ? 'selected' : '' }}>
                                {{ $j->nama_aktivitas }}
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
            </div>

            <div id="tanaman_wrapper">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanaman</label>
                <div class="relative">
                    <select name="tanaman_id" id="tanaman_id"
                        class="w-full h-11 px-3 pr-10 rounded-lg border border-gray-300 bg-white text-gray-900 appearance-none focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60">
                        <option value="">-- Pilih Tanaman --</option>
                        @foreach ($tanaman as $t)
                            <option value="{{ $t->id }}" data-greenhouse="{{ $t->greenhouse_id }}" {{ old('tanaman_id', $aktivitas->tanaman_id) == $t->id ? 'selected' : '' }}>{{ $t->nama_tanaman }}</option>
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $aktivitas->tanggal->format('Y-m-d')) }}"
                    class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60 resize-vertical"
                    placeholder="Jelaskan aktivitas yang dilakukan...">{{ old('deskripsi', $aktivitas->deskripsi) }}</textarea>
            </div>

            <div id="panen_wrapper" class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Panen</label>
                    <input type="number" name="jumlah_panen" step="0.001" min="0" value="{{ old('jumlah_panen', $aktivitas->jumlah_panen) }}"
                        class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                        placeholder="kg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                    <div class="relative">
                        <select name="satuan"
                            class="w-full h-11 px-3 pr-10 rounded-lg border border-gray-300 bg-white text-gray-900 appearance-none focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60">
                            <option value="">-- Pilih Satuan --</option>
                            <option value="kg" {{ old('satuan', $aktivitas->satuan) === 'kg' ? 'selected' : '' }}>kg</option>
                            <option value="ons" {{ old('satuan', $aktivitas->satuan) === 'ons' ? 'selected' : '' }}>ons</option>
                            <option value="g" {{ old('satuan', $aktivitas->satuan) === 'g' ? 'selected' : '' }}>g</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                            <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Nilai akan dikonversi dan disimpan dalam kg agar bisa ditotal.</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto <span class="text-gray-500">(opsional - upload untuk mengganti foto)</span></label>
                <input type="file" name="foto" accept="image/*"
                    class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60">
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Maksimal 5MB. Biarkan kosong jika tidak ingin mengubah foto.</p>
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
                <a href="{{ route('aktivitas.index') }}"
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

    <script>
        function refreshVisibility() {
            const jenisSelect = document.getElementById('jenis_aktivitas_id');
            const tanamanWrapper = document.getElementById('tanaman_wrapper');
            const panenWrapper = document.getElementById('panen_wrapper');
            const tanamanSelect = document.getElementById('tanaman_id');
            const jumlahPanenInput = document.querySelector('input[name="jumlah_panen"]');
            const satuanSelect = document.querySelector('select[name="satuan"]');

            const selectedOption = jenisSelect.options[jenisSelect.selectedIndex];
            
            if (!selectedOption || !selectedOption.value) {
                // Jika tidak ada yang dipilih, sembunyikan semua field opsional
                tanamanWrapper.style.display = 'none';
                panenWrapper.style.display = 'none';
                return;
            }

            const butuh = selectedOption.getAttribute('data-butuh') === '1';
            const ispanen = selectedOption.getAttribute('data-ispanen') === '1';

            // Atur visibility field tanaman
            if (butuh) {
                tanamanWrapper.style.display = '';
                tanamanSelect.removeAttribute('disabled');
            } else {
                tanamanWrapper.style.display = 'none';
                tanamanSelect.value = '';
                tanamanSelect.setAttribute('disabled', 'disabled');
            }

            // Atur visibility field panen
            if (ispanen) {
                panenWrapper.style.display = '';
                jumlahPanenInput.removeAttribute('disabled');
                satuanSelect.removeAttribute('disabled');
            } else {
                panenWrapper.style.display = 'none';
                jumlahPanenInput.value = '';
                satuanSelect.value = '';
                jumlahPanenInput.setAttribute('disabled', 'disabled');
                satuanSelect.setAttribute('disabled', 'disabled');
            }
        }

        // Event listener untuk perubahan jenis aktivitas
        document.getElementById('jenis_aktivitas_id').addEventListener('change', refreshVisibility);
        
        // Jalankan saat halaman dimuat untuk set initial state
        window.addEventListener('DOMContentLoaded', function() {
            refreshVisibility();
        });
    </script>
@endsection
