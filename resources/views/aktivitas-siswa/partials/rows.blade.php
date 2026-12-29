@forelse ($aktivitas as $a)
    <tr class="hover:bg-gray-50 transition">
        <td class="px-6 py-4 text-sm text-gray-900">{{ $a->tanggal?->format('d/m/Y') ?? '-' }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->user)->name ?? '-' }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->jenisAktivitas)->nama_aktivitas ?? '-' }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->greenhouse)->nama_greenhouse ?? '-' }}</td>
        <td class="px-6 py-4 text-sm text-gray-900">{{ optional($a->tanaman)->nama_tanaman ?? '-' }}</td>
        <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
            @if (optional($a->jenisAktivitas)->is_panen && $a->jumlah_panen !== null)
                {{ $a->jumlah_panen_tampil }} kg
            @else
                -
            @endif
        </td>
        <td class="px-6 py-4 text-right">
            <a href="{{ route('monitoring.aktivitas-siswa.show', $a->id) }}"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200 hover:bg-blue-100 transition">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                Detail
            </a>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">
            Belum ada aktivitas siswa.
        </td>
    </tr>
@endforelse
