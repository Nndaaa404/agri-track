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
    private function buildQuery(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $greenhouseId = $request->query('greenhouse_id');
        $jenisAktivitasId = $request->query('jenis_aktivitas_id');
        $tanggalDariRaw = $request->query('tanggal_dari');
        $tanggalSampaiRaw = $request->query('tanggal_sampai');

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

        if (is_numeric($greenhouseId)) {
            $query->where('greenhouse_id', (int) $greenhouseId);
        }

        if (is_numeric($jenisAktivitasId)) {
            $query->where('jenis_aktivitas_id', (int) $jenisAktivitasId);
        }

        $tanggalDari = null;
        $tanggalSampai = null;

        if (is_string($tanggalDariRaw) && $tanggalDariRaw !== '') {
            try {
                $tanggalDari = Carbon::createFromFormat('Y-m-d', $tanggalDariRaw)->startOfDay();
            } catch (\Throwable $e) {
                $tanggalDari = null;
            }
        }

        if (is_string($tanggalSampaiRaw) && $tanggalSampaiRaw !== '') {
            try {
                $tanggalSampai = Carbon::createFromFormat('Y-m-d', $tanggalSampaiRaw)->startOfDay();
            } catch (\Throwable $e) {
                $tanggalSampai = null;
            }
        }

        if ($tanggalDari && $tanggalSampai && $tanggalDari->greaterThan($tanggalSampai)) {
            [$tanggalDari, $tanggalSampai] = [$tanggalSampai, $tanggalDari];
        }

        if ($tanggalDari) {
            $query->whereDate('tanggal', '>=', $tanggalDari->toDateString());
        }

        if ($tanggalSampai) {
            $query->whereDate('tanggal', '<=', $tanggalSampai->toDateString());
        }

        return $query;
    }

    public function index(Request $request)
    {
        $aktivitas = $this->buildQuery($request)->get();

        $greenhouses = Greenhouse::orderBy('nama_greenhouse')->get();
        $jenisAktivitas = JenisAktivitas::orderBy('nama_aktivitas')->get();

        return view('aktivitas-siswa.index', compact('aktivitas', 'greenhouses', 'jenisAktivitas'));
    }

    public function search(Request $request)
    {
        $aktivitas = $this->buildQuery($request)->get();

        return response()->json([
            'html' => view('aktivitas-siswa.partials.rows', compact('aktivitas'))->render(),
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
        $aktivitas = $this->buildQuery($request)->get();

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'greenhouse_id' => $request->query('greenhouse_id'),
            'jenis_aktivitas_id' => $request->query('jenis_aktivitas_id'),
            'tanggal_dari' => $request->query('tanggal_dari'),
            'tanggal_sampai' => $request->query('tanggal_sampai'),
        ];

        $generatedAt = now();

        $pdf = Pdf::loadView('pdf.monitoring-aktivitas-siswa', [
            'aktivitas' => $aktivitas,
            'filters' => $filters,
            'generatedAt' => $generatedAt,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('report-monitoring-aktivitas-siswa-' . $generatedAt->format('Ymd-His') . '.pdf');
    }
}
