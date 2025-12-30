@extends('layouts.auth')

@section('title', 'Ganti Password')

@section('content')
    <h2 class="text-2xl font-semibold mb-2 text-center">Ganti Password</h2>
    <p class="text-sm text-center mb-6">Silakan buat password baru untuk melanjutkan</p>

    @if ($errors->any())
        <div class="border rounded p-2 mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.change.update') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Password Saat Ini</label>
            <input type="password" name="current_password"
                class="w-full h-11 px-3 border rounded"
                autocomplete="current-password" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Password Baru</label>
            <input type="password" name="password"
                class="w-full h-11 px-3 border rounded"
                autocomplete="new-password" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation"
                class="w-full h-11 px-3 border rounded"
                autocomplete="new-password" required>
        </div>

        <button
            class="w-full h-11 border rounded">
            Simpan Password Baru
        </button>
    </form>
@endsection
