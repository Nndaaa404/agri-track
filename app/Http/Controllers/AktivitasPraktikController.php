<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AktivitasPraktik;

class AktivitasPraktikController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|integer',
            'greenhouse_id' => 'required|integer',
            'jenis_aktivitas_id' => 'required|integer',
            'tanaman_id' => 'nullable|integer',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|string',
            'jumlah_panen' => 'nullable|numeric',
            'satuan' => 'nullable|string',
        ]);

        AktivitasPraktik::create($data);

        return redirect()->back()->with('success', 'Aktivitas berhasil disimpan.');
    }

    public function update(Request $request, AktivitasPraktik $aktivitas_praktik)
    {
        $data = $request->validate([
            'user_id' => 'required|integer',
            'greenhouse_id' => 'required|integer',
            'jenis_aktivitas_id' => 'required|integer',
            'tanaman_id' => 'nullable|integer',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|string',
            'jumlah_panen' => 'nullable|numeric',
            'satuan' => 'nullable|string',
        ]);

        $aktivitas_praktik->update($data);

        return redirect()->back()->with('success', 'Aktivitas berhasil diperbarui.');
    }
}
