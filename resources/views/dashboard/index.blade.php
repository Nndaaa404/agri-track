@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight text-gray-800 mb-6">Dashboard</h1>

    @if (!empty($weatherCurrent))
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <!-- Main Info -->
                <div class="flex items-center gap-4">
                    @if (isset($weatherCurrent['icon']))
                        <div class="bg-blue-50 rounded-lg p-2 border border-blue-100">
                            <img src="https://openweathermap.org/img/wn/{{ $weatherCurrent['icon'] }}@2x.png"
                                alt="{{ $weatherCurrent['weather_description'] }}" class="w-12 h-12">
                        </div>
                    @endif
                    <div>
                        <div class="text-xs font-medium text-gray-500 tracking-wide uppercase mb-1">Status Cuaca Terkini
                        </div>
                        <div class="flex items-baseline gap-2">
                            <h2 class="text-3xl font-semibold text-gray-900">{{ round($weatherCurrent['temp']) }}°C</h2>
                            <span
                                class="text-lg text-gray-600 capitalize">{{ $weatherCurrent['weather_description'] ?? ($weatherCurrent['weather_main'] ?? '-') }}</span>
                        </div>
                        <div class="flex items-center gap-1 text-gray-500 mt-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-sm">
                                {{ $weatherCurrent['name'] ?? '-' }}
                                {{ $weatherCurrent['country'] ? ', ' . $weatherCurrent['country'] : '' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-3 gap-8 w-full md:w-auto">
                    <div class="text-center">
                        <div class="text-xs text-gray-500 mb-1 uppercase tracking-wider">Terasa</div>
                        <div class="font-semibold text-gray-900">{{ round($weatherCurrent['feels_like'] ?? 0) }}°</div>
                    </div>
                    <div class="text-center border-l border-gray-200 pl-8">
                        <div class="text-xs text-gray-500 mb-1 uppercase tracking-wider">Lembab</div>
                        <div class="font-semibold text-gray-900">{{ $weatherCurrent['humidity'] ?? 0 }}%</div>
                    </div>
                    <div class="text-center border-l border-gray-200 pl-8">
                        <div class="text-xs text-gray-500 mb-1 uppercase tracking-wider">Angin</div>
                        <div class="font-semibold text-gray-900">{{ round($weatherCurrent['wind_speed'] ?? 0, 1) }} <span
                                class="text-xs font-normal text-gray-500">m/s</span></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 h-20 w-20 bg-blue-100/50 rounded-full"></div>
            <div class="flex items-start justify-between relative z-10">
                <div class="flex-1">
                    <div class="text-xs font-medium text-gray-500 tracking-wide uppercase">
                        {{ $card1Label ?? 'Jumlah User' }}</div>
                    <div class="mt-3 text-3xl font-semibold text-gray-900">{{ $card1Value ?? 0 }}</div>
                </div>
                <div
                    class="h-10 w-10 rounded-lg bg-blue-50 border border-blue-200 flex items-center justify-center shrink-0">
                    <svg class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 h-20 w-20 bg-emerald-100/50 rounded-full"></div>
            <div class="flex items-start justify-between relative z-10">
                <div class="flex-1">
                    <div class="text-xs font-medium text-gray-500 tracking-wide uppercase">
                        {{ $card2Label ?? 'Jumlah Aktivitas' }}</div>
                    <div class="mt-3 text-3xl font-semibold text-gray-900">{{ $card2Value ?? 0 }}</div>
                </div>
                <div
                    class="h-10 w-10 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center shrink-0">
                    <svg class="h-5 w-5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 6h13"></path>
                        <path d="M8 12h13"></path>
                        <path d="M8 18h13"></path>
                        <path d="M3 6h.01"></path>
                        <path d="M3 12h.01"></path>
                        <path d="M3 18h.01"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 h-20 w-20 bg-green-100/50 rounded-full"></div>
            <div class="flex items-start justify-between relative z-10">
                <div class="flex-1">
                    <div class="text-xs font-medium text-gray-500 tracking-wide uppercase">
                        {{ $card3Label ?? 'Greenhouse' }}</div>
                    <div class="mt-3 text-3xl font-semibold text-gray-900">{{ $card3Value ?? 0 }}</div>
                </div>
                <div
                    class="h-10 w-10 rounded-lg bg-green-50 border border-green-200 flex items-center justify-center shrink-0">
                    <svg class="h-5 w-5 text-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="7" width="18" height="13" rx="2"></rect>
                        <path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    @if (($dashboardRole ?? null) === 'admin')
        <div class="grid grid-cols-3 gap-6 mb-6">
            <div>
                <div class="text-xs font-medium text-gray-500 tracking-wide uppercase">Total Tanaman</div>
                <div class="mt-2 text-2xl font-semibold text-gray-900">{{ $adminTotalTanaman ?? 0 }}</div>
            </div>

            <div>
                <div class="text-xs font-medium text-gray-500 tracking-wide uppercase">Total Greenhouse</div>
                <div class="mt-2 text-2xl font-semibold text-gray-900">{{ $adminTotalGreenhouse ?? 0 }}</div>
            </div>

            <div>
                <div class="text-xs font-medium text-gray-500 tracking-wide uppercase">Jenis Aktivitas</div>
                <div class="mt-2 text-2xl font-semibold text-gray-900">{{ $adminTotalJenisAktivitas ?? 0 }}</div>
            </div>
        </div>

        <div class="mb-8">
            <div class="text-xs font-medium text-gray-500 tracking-wide uppercase">Total Aktivitas yang Telah Dilakukan
            </div>
            <div class="mt-2 text-2xl font-semibold text-gray-900">{{ $adminTotalAktivitas ?? 0 }}</div>
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
        @if (($dashboardRole ?? null) === 'admin')
            <h2 class="text-base font-semibold text-gray-800 mb-4">Ringkasan Admin</h2>

            <h3>Tanaman Terbaru</h3>
            @if (($latestTanaman ?? collect())->isEmpty())
                <p>Belum ada tanaman.</p>
            @else
                <ul>
                    @foreach ($latestTanaman as $tanaman)
                        <li>
                            {{ $tanaman->nama_tanaman }}
                            ({{ $tanaman->varietas }})
                            - Greenhouse: {{ $tanaman->greenhouse?->nama_greenhouse ?? '-' }}
                            - Dibuat: {{ $tanaman->created_at?->format('Y-m-d H:i') ?? '-' }}
                        </li>
                    @endforeach
                </ul>
            @endif

            <h3>User Terbaru</h3>
            @if (($latestUsers ?? collect())->isEmpty())
                <p>Belum ada user.</p>
            @else
                <ul>
                    @foreach ($latestUsers as $u)
                        <li>
                            {{ $u->name }} - {{ $u->email }}
                            (role: {{ $u->role }})
                            - Dibuat: {{ $u->created_at?->format('Y-m-d H:i') ?? '-' }}
                        </li>
                    @endforeach
                </ul>
            @endif

            <h3>Aktivitas Terbaru</h3>
            @if (($latestAktivitas ?? collect())->isEmpty())
                <p>Belum ada aktivitas.</p>
            @else
                <ul>
                    @foreach ($latestAktivitas as $a)
                        <li>
                            {{ $a->tanggal }}
                            - {{ $a->user?->name ?? '-' }}
                            - {{ $a->jenisAktivitas?->nama_aktivitas ?? '-' }}
                            - Greenhouse: {{ $a->greenhouse?->nama_greenhouse ?? '-' }}
                            - Tanaman: {{ $a->tanaman?->nama_tanaman ?? '-' }}
                            - {{ $a->deskripsi ?? '-' }}
                        </li>
                    @endforeach
                </ul>
            @endif
        @elseif(($dashboardRole ?? null) === 'guru')
            <h2 class="text-base font-semibold text-gray-800 mb-4">Aktivitas Siswa Terbaru</h2>

            @if (($latestAktivitas ?? collect())->isEmpty())
                <p>Belum ada aktivitas siswa.</p>
            @else
                <ul>
                    @foreach ($latestAktivitas as $a)
                        <li>
                            {{ $a->tanggal }}
                            - {{ $a->user?->name ?? '-' }}
                            - {{ $a->jenisAktivitas?->nama_aktivitas ?? '-' }}
                            - Greenhouse: {{ $a->greenhouse?->nama_greenhouse ?? '-' }}
                            - Tanaman: {{ $a->tanaman?->nama_tanaman ?? '-' }}
                            - {{ $a->deskripsi ?? '-' }}
                        </li>
                    @endforeach
                </ul>
            @endif
        @else
            <h2 class="text-base font-semibold text-gray-800 mb-4">Aktivitas Saya Terbaru</h2>

            @if (($latestAktivitas ?? collect())->isEmpty())
                <p>Belum ada aktivitas.</p>
            @else
                <ul>
                    @foreach ($latestAktivitas as $a)
                        <li>
                            {{ $a->tanggal }}
                            - {{ $a->jenisAktivitas?->nama_aktivitas ?? '-' }}
                            - Greenhouse: {{ $a->greenhouse?->nama_greenhouse ?? '-' }}
                            - Tanaman: {{ $a->tanaman?->nama_tanaman ?? '-' }}
                            - {{ $a->deskripsi ?? '-' }}
                        </li>
                    @endforeach
                </ul>
            @endif
        @endif
    </div>
@endsection
