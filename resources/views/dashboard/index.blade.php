@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Ringkasan aktivitas dan status terkini.</p>
        </div>
        <div
            class="text-sm text-gray-500 bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm flex items-center gap-2 w-fit">
            <span class="material-symbols-rounded text-gray-400 text-lg">calendar_today</span>
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    @if (!empty($weatherCurrent))
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-5">
                <span class="material-symbols-rounded text-9xl text-blue-600 select-none">cloud</span>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-between gap-8 relative z-10">
                <!-- Main Info -->
                <div class="flex items-center gap-6">
                    @if (isset($weatherCurrent['icon']))
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-3 shadow-inner">
                            <img src="https://openweathermap.org/img/wn/{{ $weatherCurrent['icon'] }}@2x.png"
                                alt="{{ $weatherCurrent['weather_description'] }}" class="w-16 h-16 drop-shadow-sm">
                        </div>
                    @endif
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="material-symbols-rounded text-blue-500 text-lg">location_on</span>
                            <span class="text-sm font-medium text-gray-500 tracking-wide uppercase">
                                {{ $weatherCurrent['name'] ?? '-' }}{{ $weatherCurrent['country'] ? ', ' . $weatherCurrent['country'] : '' }}
                            </span>
                        </div>
                        <div class="flex items-baseline gap-3">
                            <h2 class="text-4xl font-bold text-gray-900 tracking-tight">
                                {{ round($weatherCurrent['temp']) }}°C</h2>
                            <span
                                class="text-lg text-gray-600 font-medium capitalize px-3 py-1 bg-gray-100 rounded-full text-sm">
                                {{ $weatherCurrent['weather_description'] ?? ($weatherCurrent['weather_main'] ?? '-') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-3 gap-8 w-full md:w-auto bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                    <div class="text-center">
                        <div
                            class="flex items-center justify-center gap-1 text-xs text-gray-500 mb-1 uppercase tracking-wider">
                            <span class="material-symbols-rounded text-base">thermostat</span> Terasa
                        </div>
                        <div class="font-bold text-gray-900 text-lg">{{ round($weatherCurrent['feels_like'] ?? 0) }}°</div>
                    </div>
                    <div class="text-center border-l border-gray-200 pl-8">
                        <div
                            class="flex items-center justify-center gap-1 text-xs text-gray-500 mb-1 uppercase tracking-wider">
                            <span class="material-symbols-rounded text-base">humidity_percentage</span> Lembab
                        </div>
                        <div class="font-bold text-gray-900 text-lg">{{ $weatherCurrent['humidity'] ?? 0 }}%</div>
                    </div>
                    <div class="text-center border-l border-gray-200 pl-8">
                        <div
                            class="flex items-center justify-center gap-1 text-xs text-gray-500 mb-1 uppercase tracking-wider">
                            <span class="material-symbols-rounded text-base">air</span> Angin
                        </div>
                        <div class="font-bold text-gray-900 text-lg">{{ round($weatherCurrent['wind_speed'] ?? 0, 1) }}
                            <span class="text-xs font-normal text-gray-500">m/s</span></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @php
        // Default values (fallback)
        $c1Icon = 'group';
        $c1Color = 'blue';
        $c2Icon = 'assignment';
        $c2Color = 'emerald';
        $c3Icon = 'home_work';
        $c3Color = 'green';

        if (($dashboardRole ?? null) === 'admin') {
            // Card 1: Total Panen
            $c1Icon = 'agriculture';
            $c1Color = 'amber';
            // Card 2: Jumlah Guru
            $c2Icon = 'school';
            $c2Color = 'blue';
            // Card 3: Jumlah Siswa
            $c3Icon = 'groups';
            $c3Color = 'indigo';
        } elseif (($dashboardRole ?? null) === 'guru') {
            // Card 1: Total Panen Siswa
            $c1Icon = 'agriculture';
            $c1Color = 'amber';
            // Card 2: Jumlah Siswa
            $c2Icon = 'groups';
            $c2Color = 'indigo';
            // Card 3: Aktivitas Siswa
            $c3Icon = 'assignment';
            $c3Color = 'emerald';
        } else {
            // Siswa / Default
            // Card 1: Panen Saya
            $c1Icon = 'agriculture';
            $c1Color = 'amber';
            // Card 2: Aktivitas Saya
            $c2Icon = 'assignment';
            $c2Color = 'emerald';
            // Card 3: Greenhouse
            $c3Icon = 'home_work';
            $c3Color = 'green';
        }
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 relative overflow-hidden">
            <div class="flex items-start justify-between relative z-10">
                <div>
                    <div class="text-sm font-medium text-gray-500 tracking-wide uppercase mb-1">
                        {{ $card1Label ?? 'Card 1' }}</div>
                    <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $card1Value ?? 0 }}</div>
                </div>
                <div
                    class="h-12 w-12 rounded-xl bg-{{ $c1Color }}-100 text-{{ $c1Color }}-600 flex items-center justify-center shadow-sm">
                    <span class="material-symbols-rounded text-2xl">{{ $c1Icon }}</span>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 relative overflow-hidden">
            <div class="flex items-start justify-between relative z-10">
                <div>
                    <div class="text-sm font-medium text-gray-500 tracking-wide uppercase mb-1">
                        {{ $card2Label ?? 'Card 2' }}</div>
                    <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $card2Value ?? 0 }}</div>
                </div>
                <div
                    class="h-12 w-12 rounded-xl bg-{{ $c2Color }}-100 text-{{ $c2Color }}-600 flex items-center justify-center shadow-sm">
                    <span class="material-symbols-rounded text-2xl">{{ $c2Icon }}</span>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 relative overflow-hidden">
            <div class="flex items-start justify-between relative z-10">
                <div>
                    <div class="text-sm font-medium text-gray-500 tracking-wide uppercase mb-1">
                        {{ $card3Label ?? 'Card 3' }}</div>
                    <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $card3Value ?? 0 }}</div>
                </div>
                <div
                    class="h-12 w-12 rounded-xl bg-{{ $c3Color }}-100 text-{{ $c3Color }}-600 flex items-center justify-center shadow-sm">
                    <span class="material-symbols-rounded text-2xl">{{ $c3Icon }}</span>
                </div>
            </div>
        </div>
    </div>

    @if (($dashboardRole ?? null) === 'admin')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Tanaman -->
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-5 flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-lime-100 text-lime-600 flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-rounded text-2xl">potted_plant</span>
                </div>
                <div>
                    <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Tanaman</div>
                    <div class="text-xl font-bold text-gray-900">{{ $adminTotalTanaman ?? 0 }}</div>
                </div>
            </div>

            <!-- Total Greenhouse -->
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-5 flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-teal-100 text-teal-600 flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-rounded text-2xl">store</span>
                </div>
                <div>
                    <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Greenhouse</div>
                    <div class="text-xl font-bold text-gray-900">{{ $adminTotalGreenhouse ?? 0 }}</div>
                </div>
            </div>

            <!-- Jenis Aktivitas -->
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-5 flex items-center gap-4">
                <div
                    class="h-12 w-12 rounded-xl bg-violet-100 text-violet-600 flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-rounded text-2xl">category</span>
                </div>
                <div>
                    <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Aktivitas</div>
                    <div class="text-xl font-bold text-gray-900">{{ $adminTotalJenisAktivitas ?? 0 }}</div>
                </div>
            </div>

            <!-- Total Aktivitas -->
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-5 flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-rounded text-2xl">history</span>
                </div>
                <div>
                    <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Aktivitas</div>
                    <div class="text-xl font-bold text-gray-900">{{ $adminTotalAktivitas ?? 0 }}</div>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-8">
        @if (($dashboardRole ?? null) === 'admin')
            <div class="flex items-center gap-3 mb-8">
                <div class="p-2 bg-slate-100 rounded-lg">
                    <span class="material-symbols-rounded text-slate-600">admin_panel_settings</span>
                </div>
                <h2 class="text-lg font-bold text-gray-900">Ringkasan Admin</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <!-- Tanaman Terbaru -->
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Tanaman Terbaru</h3>
                        <span class="text-xs px-2 py-1 bg-gray-100 rounded-md text-gray-500">Latest 5</span>
                    </div>
                    @if (($latestTanaman ?? collect())->isEmpty())
                        <div class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                            <span class="material-symbols-rounded text-gray-300 text-4xl mb-2">potted_plant</span>
                            <p class="text-sm text-gray-500">Belum ada tanaman.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($latestTanaman as $tanaman)
                                <div
                                    class="flex items-start gap-4 p-4 rounded-2xl border border-gray-100 bg-white shadow-sm">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-lime-50 flex items-center justify-center flex-shrink-0 text-lime-600 border border-lime-100">
                                        <span class="material-symbols-rounded text-2xl">local_florist</span>
                                    </div>
                                    <div class="flex-1 min-w-0 pt-1">
                                        <p class="text-sm font-bold text-gray-900 truncate">{{ $tanaman->nama_tanaman }}
                                        </p>
                                        <p class="text-xs text-gray-500 truncate mb-2">{{ $tanaman->varietas }}</p>
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="text-[10px] px-2 py-1 bg-gray-50 text-gray-600 rounded-md border border-gray-200 font-medium">
                                                {{ $tanaman->greenhouse?->nama_greenhouse ?? '-' }}
                                            </span>
                                            <span
                                                class="text-[10px] text-gray-400">{{ $tanaman->created_at?->format('d M Y') ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- User Terbaru -->
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">User Terbaru</h3>
                        <span class="text-xs px-2 py-1 bg-gray-100 rounded-md text-gray-500">Latest 5</span>
                    </div>
                    @if (($latestUsers ?? collect())->isEmpty())
                        <div class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                            <span class="material-symbols-rounded text-gray-300 text-4xl mb-2">group_add</span>
                            <p class="text-sm text-gray-500">Belum ada user.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($latestUsers as $u)
                                <div
                                    class="flex items-start gap-4 p-4 rounded-2xl border border-gray-100 bg-white shadow-sm">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-blue-600 border border-blue-100">
                                        <span class="material-symbols-rounded text-2xl">person</span>
                                    </div>
                                    <div class="flex-1 min-w-0 pt-1">
                                        <p class="text-sm font-bold text-gray-900 truncate">{{ $u->name }}</p>
                                        <p class="text-xs text-gray-500 truncate mb-2">{{ $u->email }}</p>
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="px-2 py-1 text-[10px] font-bold uppercase tracking-wide rounded-md border
                                                {{ $u->role === 'admin' ? 'bg-purple-50 text-purple-700 border-purple-100' : ($u->role === 'guru' ? 'bg-blue-50 text-blue-700 border-blue-100' : 'bg-gray-50 text-gray-700 border-gray-100') }}">
                                                {{ $u->role }}
                                            </span>
                                            <span
                                                class="text-[10px] text-gray-400">{{ $u->created_at?->format('d M Y') ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Aktivitas Terbaru -->
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Aktivitas Terbaru</h3>
                        <span class="text-xs px-2 py-1 bg-gray-100 rounded-md text-gray-500">Latest 5</span>
                    </div>
                    @if (($latestAktivitas ?? collect())->isEmpty())
                        <div class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                            <span class="material-symbols-rounded text-gray-300 text-4xl mb-2">assignment_late</span>
                            <p class="text-sm text-gray-500">Belum ada aktivitas.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($latestAktivitas as $a)
                                <div
                                    class="flex items-start gap-4 p-4 rounded-2xl border border-gray-100 bg-white shadow-sm">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0 text-emerald-600 border border-emerald-100">
                                        <span class="material-symbols-rounded text-2xl">task_alt</span>
                                    </div>
                                    <div class="flex-1 min-w-0 pt-1">
                                        <p class="text-sm font-bold text-gray-900 truncate">
                                            {{ $a->jenisAktivitas?->nama_aktivitas ?? 'Aktivitas' }}</p>
                                        <p class="text-xs text-gray-500 line-clamp-1 mb-2">{{ $a->deskripsi ?? '-' }}</p>
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="text-[10px] text-gray-500 font-medium bg-gray-50 px-2 py-1 rounded-md border border-gray-200">{{ $a->user?->name ?? '-' }}</span>
                                            <span
                                                class="text-[10px] text-gray-400">{{ $a->tanggal?->format('d M Y') ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @elseif(($dashboardRole ?? null) === 'guru')
            <div class="flex items-center gap-3 mb-6">
                <div class="p-2 bg-blue-50 rounded-lg">
                    <span class="material-symbols-rounded text-blue-600">school</span>
                </div>
                <h2 class="text-lg font-bold text-gray-900">Aktivitas Siswa Terbaru</h2>
            </div>

            @if (($latestAktivitas ?? collect())->isEmpty())
                <div class="text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                    <span class="material-symbols-rounded text-gray-300 text-5xl mb-3">assignment_late</span>
                    <p class="text-gray-500">Belum ada aktivitas siswa.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($latestAktivitas as $a)
                        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm h-full flex flex-col">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 border border-blue-100">
                                        <span class="material-symbols-rounded text-xl">person</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">{{ $a->user?->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">{{ $a->tanggal?->format('d M Y') ?? '-' }}</p>
                                    </div>
                                </div>
                                <span
                                    class="px-2.5 py-1 bg-gray-50 text-gray-600 text-[10px] rounded-lg border border-gray-200 font-semibold tracking-wide uppercase">
                                    {{ $a->jenisAktivitas?->nama_aktivitas ?? '-' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-4 line-clamp-2 flex-grow">{{ $a->deskripsi ?? '-' }}</p>
                            <div
                                class="flex items-center gap-3 text-xs text-gray-500 pt-4 border-t border-gray-100 mt-auto">
                                <span
                                    class="flex items-center gap-1.5 bg-gray-50 px-2 py-1 rounded-md border border-gray-100">
                                    <span class="material-symbols-rounded text-[14px] text-gray-400">home_work</span>
                                    {{ $a->greenhouse?->nama_greenhouse ?? '-' }}
                                </span>
                                <span
                                    class="flex items-center gap-1.5 bg-gray-50 px-2 py-1 rounded-md border border-gray-100">
                                    <span class="material-symbols-rounded text-[14px] text-gray-400">potted_plant</span>
                                    {{ $a->tanaman?->nama_tanaman ?? '-' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @else
            <div class="flex items-center gap-3 mb-6">
                <div class="p-2 bg-emerald-50 rounded-lg">
                    <span class="material-symbols-rounded text-emerald-600">history_edu</span>
                </div>
                <h2 class="text-lg font-bold text-gray-900">Aktivitas Saya Terbaru</h2>
            </div>

            @if (($latestAktivitas ?? collect())->isEmpty())
                <div class="text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                    <span class="material-symbols-rounded text-gray-300 text-5xl mb-3">edit_note</span>
                    <p class="text-gray-500">Belum ada aktivitas.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($latestAktivitas as $a)
                        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm h-full flex flex-col">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 border border-emerald-100">
                                        <span class="material-symbols-rounded text-xl">task_alt</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">
                                            {{ $a->jenisAktivitas?->nama_aktivitas ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">{{ $a->tanggal?->format('d M Y') ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mb-4 line-clamp-2 flex-grow">{{ $a->deskripsi ?? '-' }}</p>
                            <div
                                class="flex items-center gap-3 text-xs text-gray-500 pt-4 border-t border-gray-100 mt-auto">
                                <span
                                    class="flex items-center gap-1.5 bg-gray-50 px-2 py-1 rounded-md border border-gray-100">
                                    <span class="material-symbols-rounded text-[14px] text-gray-400">home_work</span>
                                    {{ $a->greenhouse?->nama_greenhouse ?? '-' }}
                                </span>
                                <span
                                    class="flex items-center gap-1.5 bg-gray-50 px-2 py-1 rounded-md border border-gray-100">
                                    <span class="material-symbols-rounded text-[14px] text-gray-400">potted_plant</span>
                                    {{ $a->tanaman?->nama_tanaman ?? '-' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
@endsection
