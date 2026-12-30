<?php

namespace App\Http\Controllers;

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Queries\MonitoringAktivitasQuery;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MonitoringAktivitasSiswaController extends Controller
{
    // [MR-07] Extract Class: tanggung jawab query dipisahkan dari controller.
    // Sebelum: controller memiliki private buildQuery() dan applySearchTerm() sendiri.
    // Sesudah: controller menyuntikkan MonitoringAktivitasQuery lewat constructor.
    public function __construct(private MonitoringAktivitasQuery $monitoringQuery)
    {
    }

    // [MR-02] Helper baru untuk validasi format tanggal secara ketat (Y-m-d).
    // Sebelum: validasi dilakukan langsung di dalam penyusunan query tanpa cek kecocokan string,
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
    // Dipisah dari penyusunan query agar logika percabangan tetap sederhana (kompleksitas rendah).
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
    // Sebelum: penyusunan query menukar tanggal terbalik (CCN = 15), sedangkan pdf() mengambil tanggal mentah dari Request.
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

    public function index(Request $request)
    {
        // [MR-02] Normalisasi filter satu kali, lalu kirim $filters ke view agar label periode
        // dan tautan awal tombol Export PDF memakai rentang tanggal yang sudah dinormalisasi.
        $filters = $this->normalizeFilters($request);
        // [MR-07] Sebelum: $aktivitas = $this->buildQuery($filters)->get();
        // Sesudah: query memakai MonitoringAktivitasQuery yang sama dengan search() dan pdf().
        $aktivitas = $this->monitoringQuery->get($filters);

        $greenhouses = Greenhouse::orderBy('nama_greenhouse')->get();
        $jenisAktivitas = JenisAktivitas::orderBy('nama_aktivitas')->get();

        return view('aktivitas-siswa.index', compact('aktivitas', 'greenhouses', 'jenisAktivitas', 'filters'));
    }

    public function search(Request $request)
    {
        // [MR-02] Selain HTML baris tabel, kembalikan periode_label dan tanggal hasil normalisasi
        // supaya JS bisa memperbarui teks periode aktif & link Export PDF secara sinkron.
        $filters = $this->normalizeFilters($request);
        // [MR-07] Sebelum: $aktivitas = $this->buildQuery($filters)->get();
        // Sesudah: pencarian memakai query terpusat tanpa mengubah struktur JSON (html & periode_label).
        $aktivitas = $this->monitoringQuery->get($filters);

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
        // Sesudah: $filters yang dikirim ke template PDF sama persis dengan $filters yang dipakai MonitoringAktivitasQuery.
        $filters = $this->normalizeFilters($request);
        // [MR-07] Sebelum: aktivitas PDF diambil dari buildQuery() milik controller.
        // Sesudah: aktivitas PDF memakai MonitoringAktivitasQuery yang sama dengan index() dan search().
        $aktivitas = $this->monitoringQuery->get($filters);

        $generatedAt = now();

        $pdf = Pdf::loadView('pdf.monitoring-aktivitas-siswa', [
            'aktivitas' => $aktivitas,
            'filters' => $filters,
            'generatedAt' => $generatedAt,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('report-monitoring-aktivitas-siswa-' . $generatedAt->format('Ymd-His') . '.pdf');
    }
}
