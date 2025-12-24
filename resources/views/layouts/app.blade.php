<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard') · AgriTrack</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-72 bg-emerald-800 text-emerald-50 border-r border-emerald-700/50 flex flex-col">
            <div class="h-16 px-5 flex items-center gap-3 border-b border-emerald-700/50 select-none">
                <div class="h-8 w-8 rounded-md bg-emerald-600/70 flex items-center justify-center">
                    <span class="text-sm font-bold">AG</span>
                </div>
                <div class="leading-tight">
                    <div class="text-lg font-semibold tracking-wide">Greenhouse</div>
                    <div class="text-xs text-emerald-200/80">AgriTrack</div>
                </div>
            </div>

            <nav class="px-3 py-4 space-y-1 text-sm font-medium">
                @php
                    $role = auth()->user()?->role;
                @endphp
                <a href="{{ route('dashboard') }}"
                    class="group flex items-center gap-3 px-4 py-2 rounded-md transition
                   {{ request()->routeIs('dashboard') ? 'bg-emerald-700/70 text-white shadow-inner' : 'hover:bg-emerald-700/50 hover:text-white' }}">
                    <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12l9-9 9 9" />
                        <path d="M9 21V9h6v12" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                @if ($role === 'siswa')
                    <a href="{{ route('aktivitas.index') }}"
                        class="group flex items-center gap-3 px-4 py-2 rounded-md transition
                       {{ request()->routeIs('aktivitas.*') ? 'bg-emerald-700/70 text-white shadow-inner' : 'hover:bg-emerald-700/50 hover:text-white' }}">
                        <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 11l3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                        <span>Aktivitas</span>
                    </a>
                @endif

                @if ($role === 'guru' || $role === 'admin')
                    <a href="{{ route('greenhouse.index') }}"
                        class="group flex items-center gap-3 px-4 py-2 rounded-md transition
                       {{ request()->routeIs('greenhouse.*') ? 'bg-emerald-700/70 text-white shadow-inner' : 'hover:bg-emerald-700/50 hover:text-white' }}">
                        <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="7" width="18" height="13" rx="2" />
                            <path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" />
                        </svg>
                        <span>Greenhouse</span>
                    </a>

                    <a href="{{ route('jenis-aktivitas.index') }}"
                        class="group flex items-center gap-3 px-4 py-2 rounded-md transition
                       {{ request()->routeIs('jenis-aktivitas.*') ? 'bg-emerald-700/70 text-white shadow-inner' : 'hover:bg-emerald-700/50 hover:text-white' }}">
                        <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                        class="group flex items-center gap-3 px-4 py-2 rounded-md transition
                       {{ request()->routeIs('tanaman.*') ? 'bg-emerald-700/70 text-white shadow-inner' : 'hover:bg-emerald-700/50 hover:text-white' }}">
                        <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 22c0-4.418-3.582-8-8-8" />
                            <path d="M14 22c0-7.732 6.268-14 14-14" />
                            <path d="M10 10c0-2.761-2.239-5-5-5 0 2.761 2.239 5 5 5Z" />
                        </svg>
                        <span>Tanaman</span>
                    </a>
                @endif

                @if ($role === 'admin')
                    <a href="{{ route('user.index') }}"
                        class="group flex items-center gap-3 px-4 py-2 rounded-md transition
                       {{ request()->routeIs('user.*') ? 'bg-emerald-700/70 text-white shadow-inner' : 'hover:bg-emerald-700/50 hover:text-white' }}">
                        <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <span>User</span>
                    </a>
                @endif
            </nav>

            <div class="mt-auto p-4 border-t border-emerald-700/50 text-xs text-emerald-200/80">
                <div>© {{ date('Y') }} AgriTrack</div>
                <div class="opacity-80">Versi 1.0</div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0">
            <!-- Navbar -->
            <header class="h-16 bg-white border-b border-gray-200 px-6 flex items-center justify-between">
                <div class="font-semibold">Selamat datang{{ auth()->user() ? ', ' . auth()->user()->name : '' }}</div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md border border-red-200 text-red-700 hover:bg-red-50 hover:border-red-300 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <path d="M16 17l5-5-5-5" />
                            <path d="M21 12H9" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </header>

            <!-- Content -->
            <section class="p-8">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </section>
        </main>

    </div>
</body>

</html>
