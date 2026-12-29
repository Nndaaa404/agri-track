<?php

namespace App\Http\Controllers;

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MonitoringAktivitasSiswaController extends Controller
{
    // [MR-02] Helper baru untuk validasi format tanggal secara ketat (Y-m-d).
    // Sebelum: validasi dilakukan langsung di dalam buildQuery() tanpa cek kecocokan string,
    // sehingga tanggal invalid seperti "2026-02-31" bisa bergeser diam-diam menjadi "2026-03-03".
    private function parseDate(mixed $value): ?Carbon
    {
        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $value);
        } catch (\Throwable) {
            return null;
        }

        // Pastikan hasil parsing benar-benar sama dengan input asli (tolak tanggal yang bergeser).
        return $parsed?->format('Y-m-d') === $value
            ? $parsed->startOfDay()
            : null;
    }

    // [MR-02] Helper kecil untuk mengubah ID filter numerik menjadi integer atau null.
    private function parseNullableInt(mixed $value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }

    // [MR-02] Menormalkan rentang tanggal SATU KALI: parse ketat + tukar bila tanggal awal > akhir.
    // Dipisah dari buildQuery() agar logika percabangan tetap sederhana (kompleksitas rendah).
    private function normalizeDateRange(mixed $rawFrom, mixed $rawTo): array
    {
        $from = $this->parseDate($rawFrom);
        $to = $this->parseDate($rawTo);

        if ($from && $to && $from->greaterThan($to)) {
            return [$to, $from];
        }

        return [$from, $to];
    }

    // [MR-02] Helper baru memakai match (menggantikan rangkaian if) untuk membentuk label periode
    // yang konsisten di halaman monitoring, respons JSON search(), dan header PDF.
    private function formatPeriodeLabel(?Carbon $tanggalDari, ?Carbon $tanggalSampai): string
    {
        return match ([(bool) $tanggalDari, (bool) $tanggalSampai]) {
            [true, true] => $tanggalDari->format('d/m/Y') . ' - ' . $tanggalSampai->format('d/m/Y'),
            [true, false] => 'Mulai ' . $tanggalDari->format('d/m/Y'),
            [false, true] => 'Sampai ' . $tanggalSampai->format('d/m/Y'),
            default => 'Semua periode',
        };
    }

    // [MR-02] Single Source of Truth untuk semua filter & normalisasi tanggal (dilakukan SATU KALI).
    // Sebelum: buildQuery() menukar tanggal terbalik (CCN = 15), sedangkan pdf() mengambil tanggal mentah dari Request.
    // Sesudah: index(), search(), dan pdf() sama-sama menggunakan hasil array dari method ini (CCN = 1).
    private function normalizeFilters(Request $request): array
    {
        [$tanggalDari, $tanggalSampai] = $this->normalizeDateRange(
            $request->query('tanggal_dari'),
            $request->query('tanggal_sampai')
        );

        return [
            'q' => trim((string) $request->query('q', '')),
            'greenhouse_id' => $this->parseNullableInt($request->query('greenhouse_id')),
            'jenis_aktivitas_id' => $this->parseNullableInt($request->query('jenis_aktivitas_id')),
            'tanggal_dari' => $tanggalDari?->toDateString(),
            'tanggal_sampai' => $tanggalSampai?->toDateString(),
            'periode_label' => $this->formatPeriodeLabel($tanggalDari, $tanggalSampai),
        ];
    }

    // [MR-02] Pencarian teks dipisah ke helper tersendiri agar buildQuery() tetap ringkas dan mudah dibaca.
    private function applySearchTerm(Builder $query, string $term): void
    {
        $query->where(function (Builder $q) use ($term) {
            $q->where('deskripsi', 'like', "%{$term}%")
                ->orWhereHas('user', function (Builder $u) use ($term) {
                    $u->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                })
                ->orWhereHas('jenisAktivitas', fn (Builder $ja) => $ja->where('nama_aktivitas', 'like', "%{$term}%"))
                ->orWhereHas('greenhouse', fn (Builder $gh) => $gh->where('nama_greenhouse', 'like', "%{$term}%"))
                ->orWhereHas('tanaman', fn (Builder $t) => $t->where('nama_tanaman', 'like', "%{$term}%"));
        });
    }

    // [MR-02] Kompleksitas disederhanakan drastis dari 15 (baseline) menjadi 1 dengan Laravel when().
    // Sebelum: mencampur pembacaan request, parsing/tukar tanggal, dan 8+ blok if.
    // Sesudah: fokus murni menyusun query database dari $filters yang sudah dinormalisasi.
    private function buildQuery(array $filters): Builder
    {
        return AktivitasPraktik::query()
            ->with(['user', 'jenisAktivitas', 'greenhouse', 'tanaman'])
            ->whereHas('user', fn (Builder $q) => $q->where('role', 'siswa'))
            ->when($filters['q'] !== '', fn (Builder $q) => $this->applySearchTerm($q, $filters['q']))
            ->when($filters['greenhouse_id'] !== null, fn (Builder $q) => $q->where('greenhouse_id', $filters['greenhouse_id']))
            ->when($filters['jenis_aktivitas_id'] !== null, fn (Builder $q) => $q->where('jenis_aktivitas_id', $filters['jenis_aktivitas_id']))
            ->when($filters['tanggal_dari'] !== null, fn (Builder $q) => $q->whereDate('tanggal', '>=', $filters['tanggal_dari']))
            ->when($filters['tanggal_sampai'] !== null, fn (Builder $q) => $q->whereDate('tanggal', '<=', $filters['tanggal_sampai']))
            ->orderByDesc('tanggal');
    }

    public function index(Request $request)
    {
        // [MR-02] Normalisasi filter satu kali, lalu kirim $filters ke view agar label periode
        // dan tautan awal tombol Export PDF memakai rentang tanggal yang sudah dinormalisasi.
        $filters = $this->normalizeFilters($request);
        $aktivitas = $this->buildQuery($filters)->get();

        $greenhouses = Greenhouse::orderBy('nama_greenhouse')->get();
        $jenisAktivitas = JenisAktivitas::orderBy('nama_aktivitas')->get();

        return view('aktivitas-siswa.index', compact('aktivitas', 'greenhouses', 'jenisAktivitas', 'filters'));
    }

    public function search(Request $request)
    {
        // [MR-02] Selain HTML baris tabel, kembalikan periode_label dan tanggal hasil normalisasi
        // supaya JS bisa memperbarui teks periode aktif & link Export PDF secara sinkron.
        $filters = $this->normalizeFilters($request);
        $aktivitas = $this->buildQuery($filters)->get();

        return response()->json([
            'html' => view('aktivitas-siswa.partials.rows', compact('aktivitas'))->render(),
            'periode_label' => $filters['periode_label'],
            'tanggal_dari' => $filters['tanggal_dari'],
            'tanggal_sampai' => $filters['tanggal_sampai'],
        ]);
    }

    public function show(AktivitasPraktik $aktivitas)
    {
        $aktivitas->load(['user', 'jenisAktivitas', 'greenhouse', 'tanaman']);

        if (!$aktivitas->user || $aktivitas->user->role !== 'siswa') {
            abort(404);
        }

        return view('aktivitas-siswa.show', compact('aktivitas'));
    }

    public function pdf(Request $request)
    {
        // [MR-02] Perbaikan bug utama:
        // Sebelum: $filters dibangun ulang dari $request->query(...) mentah sehingga tanggal terbalik tidak ikut tertukar di PDF.
        // Sesudah: $filters yang dikirim ke template PDF sama persis dengan $filters yang dipakai buildQuery().
        $filters = $this->normalizeFilters($request);
        $aktivitas = $this->buildQuery($filters)->get();

        $generatedAt = now();

        $pdf = Pdf::loadView('pdf.monitoring-aktivitas-siswa', [
            'aktivitas' => $aktivitas,
            'filters' => $filters,
            'generatedAt' => $generatedAt,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('report-monitoring-aktivitas-siswa-' . $generatedAt->format('Ymd-His') . '.pdf');
    }
}
