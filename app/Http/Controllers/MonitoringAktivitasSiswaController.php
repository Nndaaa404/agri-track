<?php

namespace App\Http\Controllers;

use App\Models\AktivitasPraktik;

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

        return view('aktivitas-siswa.index', compact('aktivitas'));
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