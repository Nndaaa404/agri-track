@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    @php
        $mode = $mode ?? 'admin';
    @endphp
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-gray-800">
            {{ $mode === 'profile' ? 'Edit Profile' : 'Edit User' }}
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            {{ $mode === 'profile' ? 'Ubah nama dan password akun Anda' : 'Admin hanya bisa mengubah role dan mereset password' }}
        </p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 max-w-2xl">
        @if ($mode !== 'profile' && session('temporary_password'))
            <div class="mb-5 border rounded p-4 text-sm">
                <div class="font-semibold mb-1">Password sementara berhasil dibuat</div>
                <div class="flex items-center gap-2">
                    <input id="tmpPwdEdit" type="text" readonly value="{{ session('temporary_password') }}"
                        class="flex-1 h-10 px-3 rounded border font-mono text-sm" />
                    <button type="button"
                        onclick="(function(btn){var el=document.getElementById('tmpPwdEdit'); if(!el) return; el.select(); el.setSelectionRange(0, 99999); if(navigator.clipboard && window.isSecureContext){ navigator.clipboard.writeText(el.value); } else { document.execCommand('copy'); } btn.dataset.orig=btn.dataset.orig||btn.innerText; btn.innerText='Copied'; setTimeout(function(){btn.innerText=btn.dataset.orig;},1200); })(this);"
                        class="px-3 py-2 border rounded">
                        Copy
                    </button>
                </div>
                <div class="text-xs mt-2">Sampaikan password ini ke user. Saat login, user akan diminta membuat password baru.</div>
            </div>
        @endif

        @if ($mode === 'profile' && session('status'))
            <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ $mode === 'profile' ? route('profile.update') : route('user.update', $user->id) }}" class="space-y-5">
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                @if ($mode === 'profile')
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60">
                @else
                    <input type="text" value="{{ $user->name }}" disabled
                        class="w-full h-11 px-3 rounded-lg border border-gray-200 bg-gray-50 text-gray-800">
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" value="{{ $user->email }}" disabled
                    class="w-full h-11 px-3 rounded-lg border border-gray-200 bg-gray-50 text-gray-800">
            </div>

            @if ($mode === 'profile')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
                    <input type="password" name="current_password" autocomplete="current-password"
                        class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                        placeholder="Masukkan password saat ini">
                    <p class="text-xs text-gray-500 mt-1">Isi hanya jika ingin mengganti password.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                    <input type="password" name="password" autocomplete="new-password"
                        class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                        placeholder="Masukkan password baru">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password"
                        class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60"
                        placeholder="Konfirmasi password baru">
                </div>
            @else
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <select name="role"
                        class="w-full h-11 px-3 rounded-lg border border-gray-300 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60">
                        <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="guru" {{ old('role', $user->role) == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
            @endif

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
                <a href="{{ $mode === 'profile' ? route('dashboard') : route('user.index') }}"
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

        @if ($mode !== 'profile')
            <form method="POST" action="{{ route('user.reset-password', $user->id) }}" class="mt-3">
                @csrf
                <button type="submit"
                    onclick="return confirm('Reset password user ini? Password sementara akan dibuat dan user wajib mengganti saat login.');"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-amber-600 text-white font-medium shadow-sm border border-amber-700/30 hover:bg-amber-700 transition">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 2v6h-6" />
                        <path d="M3 12a9 9 0 0 1 15-6.7L21 8" />
                        <path d="M3 22v-6h6" />
                        <path d="M21 12a9 9 0 0 1-15 6.7L3 16" />
                    </svg>
                    Reset Password
                </button>
            </form>
        @endif
    </div>
@endsection
