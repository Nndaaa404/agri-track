<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Monitoring Aktivitas Siswa</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #374151;
            line-height: 1.5;
            font-size: 12px;
        }

        .header {
            margin-bottom: 30px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 20px;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            color: #111827;
            margin: 0;
        }

        .subtitle {
            font-size: 12px;
            color: #6b7280;
            margin-top: 5px;
        }

        .meta {
            margin-bottom: 25px;
            font-size: 11px;
            color: #4b5563;
        }

        .meta table {
            width: 100%;
            border: none;
        }

        .meta td {
            padding: 2px 0;
            border: none;
        }

        .label {
            font-weight: bold;
            color: #374151;
            width: 100px;
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background-color: #f9fafb;
            text-align: left;
            padding: 12px 8px;
            font-size: 10px;
            font-weight: bold;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 12px 8px;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: top;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            background-color: #f3f4f6;
            color: #374151;
        }

        .badge-panen {
            background-color: #dcfce7;
            color: #166534;
        }

        .text-gray {
            color: #6b7280;
        }

        .font-bold {
            font-weight: bold;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #9ca3af;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 10px;
            color: #9ca3af;
            border-top: 1px solid #f3f4f6;
            padding-top: 10px;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1 class="title">Laporan Monitoring Aktivitas Siswa</h1>
        <div class="subtitle">AgriTrack System Report</div>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td width="120"><span class="label">Tanggal Cetak:</span></td>
                <td>{{ $generatedAt }}</td>
            </tr>
            <tr>
                <td><span class="label">Total Data:</span></td>
                <td>{{ $aktivitas->count() }} records</td>
            </tr>
            {{-- [MR-02] Penambahan baru: menampilkan periode hasil normalisasi yang sama dengan halaman monitoring. --}}
            <tr>
                <td><span class="label">Periode:</span></td>
                <td>{{ $filters['periode_label'] }}</td>
            </tr>
            {{-- [MR-02] Nilai $filters['tanggal_dari'] & ['tanggal_sampai'] kini berasal dari normalizeFilters(),
                 bukan input mentah Request seperti sebelumnya. --}}
            @if ($filters['q'] || $filters['greenhouse_id'] || $filters['jenis_aktivitas_id'] || $filters['tanggal_dari'] || $filters['tanggal_sampai'])
                <tr>
                    <td><span class="label">Filter:</span></td>
                    <td>
                        @if ($filters['q'])
                            Pencarian: "{{ $filters['q'] }}"
                        @endif
                        @if ($filters['greenhouse_id'])
                            | Greenhouse ID: {{ $filters['greenhouse_id'] }}
                        @endif
                        @if ($filters['jenis_aktivitas_id'])
                            | Aktivitas ID: {{ $filters['jenis_aktivitas_id'] }}
                        @endif
                        @if ($filters['tanggal_dari'])
                            | Dari: {{ $filters['tanggal_dari'] }}
                        @endif
                        @if ($filters['tanggal_sampai'])
                            | Sampai: {{ $filters['tanggal_sampai'] }}
                        @endif
                    </td>
                </tr>
            @endif
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">Tanggal</th>
                <th width="20%">Siswa</th>
                <th width="15%">Aktivitas</th>
                <th width="20%">Lokasi & Tanaman</th>
                <th width="10%">Panen</th>
                <th width="20%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aktivitas as $a)
                <tr>
                    <td>{{ $a->tanggal?->format('d M Y') ?? '-' }}</td>
                    <td>
                        <div class="font-bold">{{ $a->user?->name ?? '-' }}</div>
                        <div class="text-gray" style="font-size: 10px;">{{ $a->user?->email ?? '' }}</div>
                    </td>
                    <td>
                        <span class="badge">{{ $a->jenisAktivitas?->nama_aktivitas ?? '-' }}</span>
                    </td>
                    <td>
                        <div>{{ $a->greenhouse?->nama_greenhouse ?? '-' }}</div>
                        <div class="text-gray" style="font-size: 10px;">{{ $a->tanaman?->nama_tanaman ?? '-' }}</div>
                    </td>
                    <td>
                        @if ($a->jenisAktivitas?->is_panen)
                            <span class="badge badge-panen">{{ $a->jumlah_panen_tampil }} kg</span>
                        @else
                            <span class="text-gray">-</span>
                        @endif
                    </td>
                    <td class="text-gray">
                        {{ $a->deskripsi ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="no-data">Tidak ada data aktivitas yang ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generated by AgriTrack
    </div>
</body>

</html>
