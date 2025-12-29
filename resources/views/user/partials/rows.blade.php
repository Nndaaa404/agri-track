@forelse($users as $u)
    <tr class="hover:bg-gray-50 transition">
        <td class="px-6 py-4 text-sm text-gray-900">{{ $u->name }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">{{ $u->email }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">
            <form method="POST" action="{{ route('user.update', $u->id) }}" class="inline">
                @csrf
                @method('PUT')
                <select name="role" onchange="this.form.submit()"
                    class="border rounded px-2 py-1 text-sm">
                    <option value="siswa" {{ $u->role === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="guru" {{ $u->role === 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </form>
        </td>
        <td class="px-6 py-4 text-right">
            <div class="inline-flex items-center gap-2">
                <form method="POST" action="{{ route('user.reset-password', $u->id) }}" class="inline">
                    @csrf
                    <button type="submit"
                        onclick="return confirm('Reset password user ini? Password sementara akan dibuat dan user wajib mengganti saat login.');"
                        class="px-3 py-1.5 border rounded text-xs">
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
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 transition">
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
        <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
            Belum ada data user.
        </td>
    </tr>
@endforelse
