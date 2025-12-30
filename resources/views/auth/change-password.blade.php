@extends('layouts.auth')

@section('title', 'Ganti Password')

@section('content')
    <h2 class="text-2xl font-semibold tracking-tight mb-2 text-center text-gray-800">Ganti Password</h2>
    <p class="text-sm text-center mb-6 text-gray-600">Silakan buat password baru untuk melanjutkan</p>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-2 mb-4 rounded">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.change.update') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
            <input type="password" name="current_password"
                class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                autocomplete="current-password" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
            <input type="password" name="password"
                class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                autocomplete="new-password" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation"
                class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                autocomplete="new-password" required>
        </div>

        <button
            class="w-full h-11 inline-flex items-center justify-center rounded-lg bg-emerald-600 text-white font-medium shadow-sm border border-emerald-700/30 hover:bg-emerald-700 transition">
            Simpan Password Baru
        </button>
    </form>
@endsection
