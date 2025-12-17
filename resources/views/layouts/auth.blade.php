<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Auth') · AgriTrack</title>
    @vite('resources/css/app.css')
    <meta name="viewport" content="width=device-width, initial-scale=1" />
</head>

<body class="min-h-screen bg-emerald-50 text-gray-900 flex items-center justify-center">
    <div class="w-[420px]">
        <div class="mb-6 flex items-center justify-center gap-3 select-none">
            <div
                class="h-10 w-10 rounded-md bg-emerald-600/80 text-white flex items-center justify-center text-sm font-bold">
                AG</div>
            <div class="leading-tight text-gray-700">
                <div class="text-lg font-semibold tracking-wide">AgriTrack</div>
                <div class="text-xs text-gray-500">Greenhouse</div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-8">
            @yield('content')
        </div>
    </div>
</body>

</html>