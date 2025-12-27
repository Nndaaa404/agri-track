@forelse ($aktivitas as $a)
    <tr>
        <td class="px-6 py-4 text-sm text-gray-900">{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->user)->name ?? '-' }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->jenisAktivitas)->nama_aktivitas ?? '-' }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->greenhouse)->nama_greenhouse ?? '-' }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->tanaman)->nama_tanaman ?? '-' }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">
            @if (optional($a->jenisAktivitas)->is_panen && $a->jumlah_panen !== null)
                {{ $a->jumlah_panen }} {{ $a->satuan }}
            @else
                -
            @endif
        </td>
        <td class="px-6 py-4 text-sm text-gray-900 text-right">
            <a href="{{ route('monitoring.aktivitas-siswa.show', $a->id) }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-100 border border-emerald-200 text-emerald-800 font-medium hover:bg-emerald-200 transition">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                </svg>
                Detail
            </a>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada aktivitas siswa.</td>
    </tr>
@endforelse
