<?php

namespace App\Http\Controllers;

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use Illuminate\Http\Request;

class MonitoringAktivitasSiswaController extends Controller
{
    public function index()
    {
        $aktivitas = AktivitasPraktik::query()
            ->with(['user', 'jenisAktivitas', 'greenhouse', 'tanaman'])
            ->whereHas('user', function ($query) {
                $query->where('role', 'siswa');
            })
            ->orderByDesc('tanggal')
            ->get();

        $greenhouses = Greenhouse::orderBy('nama_greenhouse')->get();
        $jenisAktivitas = JenisAktivitas::orderBy('nama_aktivitas')->get();

        return view('aktivitas-siswa.index', compact('aktivitas', 'greenhouses', 'jenisAktivitas'));
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $greenhouseId = $request->query('greenhouse_id');
        $jenisAktivitasId = $request->query('jenis_aktivitas_id');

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

        $aktivitas = $query->get();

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
}
