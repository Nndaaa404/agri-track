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
            <div class="mb-6 bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-sm shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="h-5 w-5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-emerald-900 mb-1">Password sementara berhasil dibuat</div>
                        <div class="flex items-center gap-2 max-w-md">
                            <div class="relative flex-1">
                                <input id="tmpPwdEdit" type="text" readonly value="{{ session('temporary_password') }}"
                                    class="w-full h-9 px-3 rounded-lg border border-emerald-200 bg-white font-mono text-sm text-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/50" />
                            </div>
                            <button type="button"
                                onclick="(function(btn){var el=document.getElementById('tmpPwdEdit'); if(!el) return; el.select(); el.setSelectionRange(0, 99999); if(navigator.clipboard && window.isSecureContext){ navigator.clipboard.writeText(el.value); } else { document.execCommand('copy'); } btn.dataset.orig=btn.dataset.orig||btn.innerText; btn.innerText='Copied'; setTimeout(function(){btn.innerText=btn.dataset.orig;},1200); })(this);"
                                class="px-3 py-2 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-medium hover:bg-emerald-200 transition-colors">
                                Copy
                            </button>
                        </div>
                        <div class="text-xs text-emerald-600 mt-2">Sampaikan password ini ke user. Saat login, user akan diminta membuat password baru.</div>
                    </div>
                </div>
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
                    <div class="relative">
                        <select name="role"
                            class="w-full h-11 px-3 pr-10 rounded-lg border border-gray-300 bg-white text-gray-900 appearance-none focus:outline-none focus:ring-2 focus:ring-emerald-500/60 focus:border-emerald-500/60">
                            <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="guru" {{ old('role', $user->role) == 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                            <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>
                    </div>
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
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h3 class="text-sm font-medium text-gray-900 mb-3">Area Berbahaya</h3>
                <form method="POST" action="{{ route('user.reset-password', $user->id) }}">
                    @csrf
                    <button type="submit"
                        onclick="return confirm('Reset password user ini? Password sementara akan dibuat dan user wajib mengganti saat login.');"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-amber-50 text-amber-700 font-medium shadow-sm border border-amber-200 hover:bg-amber-100 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 2v6h-6" />
                            <path d="M3 12a9 9 0 0 1 15-6.7L21 8" />
                            <path d="M3 22v-6h6" />
                            <path d="M21 12a9 9 0 0 1-15 6.7L3 16" />
                        </svg>
                        Reset Password User
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
