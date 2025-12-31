@forelse($users as $u)
    <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
        <td class="px-6 py-4 whitespace-nowrap">
            <div class="flex items-center">
                <div class="h-8 w-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs font-bold mr-3">
                    {{ substr($u->name, 0, 1) }}
                </div>
                <div class="text-sm font-medium text-gray-900">{{ $u->name }}</div>
            </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $u->email }}</td>
        <td class="px-6 py-4 whitespace-nowrap">
            <form method="POST" action="{{ route('user.update', $u->id) }}" class="inline-block">
                @csrf
                @method('PUT')
                <div class="relative">
                    <select name="role" onchange="this.form.submit()"
                        class="appearance-none bg-white border border-gray-300 text-gray-700 py-1 pl-2 pr-8 rounded-md text-xs font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 cursor-pointer shadow-sm hover:bg-gray-50 transition-colors">
                        <option value="siswa" {{ $u->role === 'siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="guru" {{ $u->role === 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </form>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
            <div class="flex items-center justify-end gap-2">
                <form method="POST" action="{{ route('user.reset-password', $u->id) }}" class="inline">
                    @csrf
                    <button type="submit"
                        onclick="return confirm('Reset password user ini? Password sementara akan dibuat dan user wajib mengganti saat login.');"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-md text-xs font-medium text-amber-700 bg-amber-50 border border-amber-200 hover:bg-amber-100 transition-colors"
                        title="Reset Password">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 2v6h-6" />
                            <path d="M3 12a9 9 0 0 1 15-6.7L21 8" />
                            <path d="M3 22v-6h6" />
                            <path d="M21 12a9 9 0 0 1-15 6.7L3 16" />
                        </svg>
                        Reset
                    </button>
                </form>

                <form method="POST" action="{{ route('user.destroy', $u->id) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin ingin menghapus user ini?')"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-md text-xs font-medium text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 transition-colors"
                        title="Hapus User">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18" />
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                            <path d="M10 11v6" />
                            <path d="M14 11v6" />
                        </svg>
                        Hapus
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
            <div class="flex flex-col items-center justify-center">
                <svg class="h-12 w-12 text-gray-300 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <p class="text-base font-medium text-gray-900">Tidak ada user ditemukan</p>
                <p class="text-sm text-gray-500 mt-1">Coba ubah filter pencarian Anda</p>
            </div>
        </td>
    </tr>
@endforelse
