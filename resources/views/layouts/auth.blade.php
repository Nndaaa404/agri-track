<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Auth') · AgriTrack</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50 text-gray-900 flex items-center justify-center p-4 antialiased selection:bg-emerald-500 selection:text-white">
    <div class="w-full max-w-[420px]">
        <div class="mb-8 flex flex-col items-center justify-center gap-3 select-none">
            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center shadow-lg shadow-emerald-900/20 ring-1 ring-emerald-400/30">
                <span class="text-white font-bold text-xl">AG</span>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold tracking-tight text-gray-900">AgriTrack</div>
                <div class="text-sm font-medium text-emerald-600 tracking-wide uppercase">Aktivitas Praktik Siswa</div>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl shadow-xl shadow-gray-200/50 p-8 sm:p-10 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-emerald-400 to-emerald-600"></div>
            @yield('content')
        </div>

        <div class="mt-8 text-center">
            <p class="text-xs text-gray-400 font-medium">
                &copy; {{ date('Y') }} AgriTrack. All rights reserved.
            </p>
        </div>
    </div>
</body>

</html>
