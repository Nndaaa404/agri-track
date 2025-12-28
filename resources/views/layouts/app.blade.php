<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') · AgriTrack</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    @vite('resources/css/app.css')

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 antialiased selection:bg-emerald-500 selection:text-white">
    <div class="min-h-screen flex">

        <aside class="w-72 bg-emerald-800 text-emerald-50 border-r border-emerald-700/50 flex flex-col shadow-xl z-20 relative">

            <div class="h-20 px-6 flex items-center gap-4 border-b border-emerald-700/50 flex-shrink-0">
                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center shadow-lg shadow-emerald-900/20 ring-1 ring-emerald-400/30">
                    <span class="text-white font-bold text-lg">AG</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-bold tracking-tight text-white">Greenhouse</span>
                    <span class="text-xs font-medium text-emerald-300/90 tracking-wider uppercase">AgriTrack System</span>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto scrollbar-hide">
                @php
                    $role = auth()->user()?->role;
                @endphp

                <a href="{{ route('dashboard') }}"
                   class="group flex items-center gap-3.5 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out
                   {{ request()->routeIs('dashboard')
                      ? 'bg-emerald-700/60 text-white shadow-md shadow-emerald-900/10 ring-1 ring-emerald-600/50'
                      : 'text-emerald-100 hover:bg-emerald-700/40 hover:text-white hover:translate-x-1' }}">
                    <svg class="h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-emerald-300' : 'text-emerald-400 group-hover:text-emerald-200' }} transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12l9-9 9 9" />
                        <path d="M9 21V9h6v12" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-emerald-400/80 uppercase tracking-wider">Menu Utama</p>
                </div>

                @if ($role === 'siswa')
                    <a href="{{ route('aktivitas.index') }}"
                       class="group flex items-center gap-3.5 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out
                       {{ request()->routeIs('aktivitas.*')
                          ? 'bg-emerald-700/60 text-white shadow-md ring-1 ring-emerald-600/50'
                          : 'text-emerald-100 hover:bg-emerald-700/40 hover:text-white hover:translate-x-1' }}">
                        <svg class="h-5 w-5 {{ request()->routeIs('aktivitas.*') ? 'text-emerald-300' : 'text-emerald-400 group-hover:text-emerald-200' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                        <span>Aktivitas</span>
                    </a>
                @endif

                @if ($role === 'guru' || $role === 'admin')
                    <a href="{{ route('monitoring.aktivitas-siswa.index') }}"
                        class="group flex items-center gap-3.5 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out
                       {{ request()->routeIs('monitoring.aktivitas-siswa.*')
                           ? 'bg-emerald-700/60 text-white shadow-md ring-1 ring-emerald-600/50'
                           : 'text-emerald-100 hover:bg-emerald-700/40 hover:text-white hover:translate-x-1' }}">
                        <svg class="h-5 w-5 {{ request()->routeIs('monitoring.aktivitas-siswa.*') ? 'text-emerald-300' : 'text-emerald-400 group-hover:text-emerald-200' }}"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                        <span>Monitoring Aktivitas</span>
                    </a>

                    <a href="{{ route('greenhouse.index') }}"
                       class="group flex items-center gap-3.5 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out
                       {{ request()->routeIs('greenhouse.*')
                          ? 'bg-emerald-700/60 text-white shadow-md ring-1 ring-emerald-600/50'
                          : 'text-emerald-100 hover:bg-emerald-700/40 hover:text-white hover:translate-x-1' }}">
                        <svg class="h-5 w-5 {{ request()->routeIs('greenhouse.*') ? 'text-emerald-300' : 'text-emerald-400 group-hover:text-emerald-200' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="7" width="18" height="13" rx="2" />
                            <path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" />
                        </svg>
                        <span>Greenhouse</span>
                    </a>

                    <a href="{{ route('jenis-aktivitas.index') }}"
                       class="group flex items-center gap-3.5 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out
                       {{ request()->routeIs('jenis-aktivitas.*')
                          ? 'bg-emerald-700/60 text-white shadow-md ring-1 ring-emerald-600/50'
                          : 'text-emerald-100 hover:bg-emerald-700/40 hover:text-white hover:translate-x-1' }}">
                        <svg class="h-5 w-5 {{ request()->routeIs('jenis-aktivitas.*') ? 'text-emerald-300' : 'text-emerald-400 group-hover:text-emerald-200' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 6h13" />
                            <path d="M8 12h13" />
                            <path d="M8 18h13" />
                            <path d="M3 6h.01" />
                            <path d="M3 12h.01" />
                            <path d="M3 18h.01" />
                        </svg>
                        <span>Jenis Aktivitas</span>
                    </a>

                    <a href="{{ route('tanaman.index') }}"
                       class="group flex items-center gap-3.5 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out
                       {{ request()->routeIs('tanaman.*')
                          ? 'bg-emerald-700/60 text-white shadow-md ring-1 ring-emerald-600/50'
                          : 'text-emerald-100 hover:bg-emerald-700/40 hover:text-white hover:translate-x-1' }}">
                        <svg class="h-5 w-5 {{ request()->routeIs('tanaman.*') ? 'text-emerald-300' : 'text-emerald-400 group-hover:text-emerald-200' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 22c0-4.418-3.582-8-8-8" />
                            <path d="M14 22c0-7.732 6.268-14 14-14" />
                            <path d="M10 10c0-2.761-2.239-5-5-5 0 2.761 2.239 5 5 5Z" />
                        </svg>
                        <span>Tanaman</span>
                    </a>
                @endif

                @if ($role === 'admin')
                    <div class="pt-4 pb-2">
                        <p class="px-4 text-xs font-semibold text-emerald-400/80 uppercase tracking-wider">Pengaturan</p>
                    </div>
                    <a href="{{ route('user.index') }}"
                       class="group flex items-center gap-3.5 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out
                       {{ request()->routeIs('user.*')
                          ? 'bg-emerald-700/60 text-white shadow-md ring-1 ring-emerald-600/50'
                          : 'text-emerald-100 hover:bg-emerald-700/40 hover:text-white hover:translate-x-1' }}">
                        <svg class="h-5 w-5 {{ request()->routeIs('user.*') ? 'text-emerald-300' : 'text-emerald-400 group-hover:text-emerald-200' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <span>Manajemen User</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-emerald-700/50">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="group w-full flex items-center gap-3.5 px-4 py-3 text-sm font-medium rounded-xl text-emerald-100 hover:text-red-100 transition-all duration-200 ease-in-out">
                        <svg class="h-5 w-5 text-emerald-400 group-hover:text-red-300 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <path d="M16 17l5-5-5-5" />
                            <path d="M21 12H9" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col min-w-0 overflow-hidden">

            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-200/80 sticky top-0 z-10 px-8 flex items-center justify-between shadow-sm transition-all duration-300">
                <div class="flex flex-col">
                    <h2 class="text-xl font-bold text-gray-800 tracking-tight">
                        Selamat Datang, <span class="text-emerald-700">{{ auth()->user() ? auth()->user()->name : 'Tamu' }}</span>
                    </h2>
                    <p class="text-sm text-gray-500">Semoga harimu menyenangkan!</p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 px-4 py-2 bg-gray-50 border border-gray-200 rounded-full">
                        <div class="h-8 w-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">
                            {{ substr(auth()->user() ? auth()->user()->name : 'G', 0, 1) }}
                        </div>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-gray-800 leading-none">
                                {{ auth()->user() ? auth()->user()->name : 'Guest' }}
                            </span>
                            <span class="text-xs text-gray-500 leading-none mt-1 capitalize">
                                {{ auth()->user() ? auth()->user()->role : 'Visitor' }}
                            </span>
                        </div>
                    </div>
                </div>
            </header>

            <section class="flex-1 overflow-y-auto p-8 scroll-smooth">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </section>

        </main>
    </div>
</body>

</html>
