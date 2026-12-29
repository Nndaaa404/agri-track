<?php

namespace App\Http\Controllers;

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class MonitoringAktivitasSiswaController extends Controller
{
    // [MR-02] Helper baru untuk validasi format tanggal secara ketat (Y-m-d).
    // Sebelum: validasi dilakukan langsung di dalam buildQuery() tanpa cek kecocokan string,
    // sehingga tanggal invalid seperti "2026-02-31" bisa bergeser diam-diam menjadi "2026-03-03".
    private function parseDate(mixed $value): ?Carbon
    {
        if (!is_string($value) || $value === '') {
            return null;
        }

        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $value);

            // Pastikan hasil parsing benar-benar sama dengan input asli (tolak tanggal yang bergeser).
            if ($parsed && $parsed->format('Y-m-d') === $value) {
                return $parsed->startOfDay();
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    // [MR-02] Helper baru untuk membentuk label periode yang konsisten
    // dan dipakai bersama oleh halaman monitoring, respons JSON search(), dan header PDF.
    private function formatPeriodeLabel(?Carbon $tanggalDari, ?Carbon $tanggalSampai): string
    {
        if ($tanggalDari && $tanggalSampai) {
            return $tanggalDari->format('d/m/Y') . ' - ' . $tanggalSampai->format('d/m/Y');
        }

        if ($tanggalDari) {
            return 'Mulai ' . $tanggalDari->format('d/m/Y');
        }

        if ($tanggalSampai) {
            return 'Sampai ' . $tanggalSampai->format('d/m/Y');
        }

        return 'Semua periode';
    }

    // [MR-02] Single Source of Truth untuk semua filter & normalisasi tanggal (dilakukan SATU KALI).
    // Sebelum: buildQuery() menukar tanggal terbalik, sedangkan pdf() mengambil tanggal mentah dari Request.
    // Sesudah: index(), search(), dan pdf() sama-sama menggunakan hasil array dari method ini.
    private function normalizeFilters(Request $request): array
    {
        $term = trim((string) $request->query('q', ''));
        $greenhouseId = $request->query('greenhouse_id');
        $jenisAktivitasId = $request->query('jenis_aktivitas_id');

        $tanggalDari = $this->parseDate($request->query('tanggal_dari'));
        $tanggalSampai = $this->parseDate($request->query('tanggal_sampai'));

        // Jika pengguna memasukkan tanggal terbalik (mis. 20 Des - 10 Des), tukar satu kali di sini.
        if ($tanggalDari && $tanggalSampai && $tanggalDari->greaterThan($tanggalSampai)) {
            [$tanggalDari, $tanggalSampai] = [$tanggalSampai, $tanggalDari];
        }

        return [
            'q' => $term,
            'greenhouse_id' => is_numeric($greenhouseId) ? (int) $greenhouseId : null,
            'jenis_aktivitas_id' => is_numeric($jenisAktivitasId) ? (int) $jenisAktivitasId : null,
            'tanggal_dari' => $tanggalDari?->toDateString(),
            'tanggal_sampai' => $tanggalSampai?->toDateString(),
            'periode_label' => $this->formatPeriodeLabel($tanggalDari, $tanggalSampai),
        ];
    }

    // [MR-02] Parameter diubah dari (Request $request) menjadi (array $filters).
    // Sebelum: method ini mencampur pembacaan request, parsing/tukar tanggal, dan penyusunan query.
    // Sesudah: fokus murni menyusun query database dari filter yang sudah dinormalisasi.
    private function buildQuery(array $filters)
    {
        $term = $filters['q'];
        $greenhouseId = $filters['greenhouse_id'];
        $jenisAktivitasId = $filters['jenis_aktivitas_id'];
        $tanggalDari = $filters['tanggal_dari'];
        $tanggalSampai = $filters['tanggal_sampai'];

        $query = AktivitasPraktik::query()
            ->with(['user', 'jenisAktivitas', 'greenhouse', 'tanaman'])
            ->whereHas('user', function ($q) {
                $q->where('role', 'siswa');
            })
            ->orderByDesc('tanggal');

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('deskripsi', 'like', "%{$term}%")
                    ->orWhereHas('user', function ($u) use ($term) {
                        $u->where('name', 'like', "%{$term}%")
                            ->orWhere('email', 'like', "%{$term}%");
                    })
                    ->orWhereHas('jenisAktivitas', function ($ja) use ($term) {
                        $ja->where('nama_aktivitas', 'like', "%{$term}%");
                    })
                    ->orWhereHas('greenhouse', function ($gh) use ($term) {
                        $gh->where('nama_greenhouse', 'like', "%{$term}%");
                    })
                    ->orWhereHas('tanaman', function ($t) use ($term) {
                        $t->where('nama_tanaman', 'like', "%{$term}%");
                    });
            });
        }

        if ($greenhouseId !== null) {
            $query->where('greenhouse_id', $greenhouseId);
        }

        if ($jenisAktivitasId !== null) {
            $query->where('jenis_aktivitas_id', $jenisAktivitasId);
        }

        if ($tanggalDari !== null) {
            $query->whereDate('tanggal', '>=', $tanggalDari);
        }

        if ($tanggalSampai !== null) {
            $query->whereDate('tanggal', '<=', $tanggalSampai);
        }

        return $query;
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
