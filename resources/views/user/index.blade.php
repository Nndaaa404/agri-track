@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Data User</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data user aplikasi</p>
        </div>
    </div>

    @if (session('temporary_password'))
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
                    @if (session('temporary_password_user'))
                        <div class="text-xs text-emerald-700 mb-3">Untuk user: <span class="font-medium">{{ session('temporary_password_user') }}</span></div>
                    @endif
                    <div class="flex items-center gap-2 max-w-md">
                        <div class="relative flex-1">
                            <input id="tmpPwd" type="text" readonly value="{{ session('temporary_password') }}"
                                class="w-full h-9 px-3 rounded-lg border border-emerald-200 bg-white font-mono text-sm text-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/50" />
                        </div>
                        <button type="button"
                            onclick="(function(btn){var el=document.getElementById('tmpPwd'); if(!el) return; el.select(); el.setSelectionRange(0, 99999); if(navigator.clipboard && window.isSecureContext){ navigator.clipboard.writeText(el.value); } else { document.execCommand('copy'); } btn.dataset.orig=btn.dataset.orig||btn.innerText; btn.innerText='Copied'; setTimeout(function(){btn.innerText=btn.dataset.orig;},1200); })(this);"
                            class="px-3 py-2 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-medium hover:bg-emerald-200 transition-colors">
                            Copy
                        </button>
                    </div>
                    <div class="text-xs text-emerald-600 mt-2">Sampaikan password ini ke user. Saat login, user akan diminta membuat password baru.</div>
                </div>
            </div>
        </div>
    @endif


    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">

            <div class="flex-1">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Cari User</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-500 transition-colors duration-200"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                    </div>
                    <input id="userSearch" name="q" type="text" placeholder="Cari nama atau email..."
                        class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm">
                </div>
            </div>

            <div class="sm:w-48">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Filter Role</label>
                <div class="relative">
                    <select id="userRole" name="role"
                        class="w-full h-11 pl-4 pr-10 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm cursor-pointer">
                        <option value="">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="guru">Guru</option>
                        <option value="siswa">Siswa</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="sm:w-48">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Urutkan</label>
                <div class="relative">
                    <select id="userSort" name="sort"
                        class="w-full h-11 pl-4 pr-10 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 shadow-sm cursor-pointer">
                        <option value="newest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider w-40">Aksi
                    </th>
                </tr>
            </thead>
            <tbody id="userTbody" class="divide-y divide-gray-200">
                @include('user.partials.rows', ['users' => $users])
            </tbody>
        </table>
    </div>

    <script>
        (function() {
            const input = document.getElementById('userSearch');
            const role = document.getElementById('userRole');
            const sort = document.getElementById('userSort');
            const tbody = document.getElementById('userTbody');
            if (!input || !role || !sort || !tbody) return;

            let timer = null;
            async function runSearch() {
                const params = new URLSearchParams();
                if (input.value.trim() !== '') params.set('q', input.value.trim());
                if (role.value !== '') params.set('role', role.value);
                if (sort.value !== '') params.set('sort', sort.value);

                const res = await fetch(@json(route('user.search')) + '?' + params.toString(), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!res.ok) return;
                const data = await res.json();
                tbody.innerHTML = data.html;
            }

            input.addEventListener('input', function() {
                clearTimeout(timer);
                timer = setTimeout(runSearch, 300);
            });
            role.addEventListener('change', runSearch);
            sort.addEventListener('change', runSearch);
        })();
    </script>
@endsection
