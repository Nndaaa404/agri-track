@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <h2 class="text-2xl font-semibold tracking-tight mb-6 text-center text-gray-800">Masuk</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-2 mb-4 rounded">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email"
                class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                autocomplete="username" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password"
                class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                autocomplete="current-password" required>
        </div>

        <button
            class="w-full h-11 inline-flex items-center justify-center rounded-lg bg-emerald-600 text-white font-medium shadow-sm border border-emerald-700/30 hover:bg-emerald-700 transition">
            Masuk
        </button>
    </form>

    <p class="text-sm text-center mt-5 text-gray-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-emerald-700 hover:underline">Daftar</a>
    </p>
@endsection