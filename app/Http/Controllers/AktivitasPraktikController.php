<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Models\Tanaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AktivitasPraktikController extends Controller
{
    public function index()
    {
        $aktivitas = AktivitasPraktik::with(['jenisAktivitas', 'greenhouse', 'tanaman'])->orderBy('tanggal', 'desc')->get();
        return view('aktivitas.index', compact('aktivitas'));
    }

    public function create()
    {
        $greenhouses = Greenhouse::all();
        $jenis = JenisAktivitas::all();
        $tanaman = Tanaman::all();

        return view('aktivitas.create', compact('greenhouses', 'jenis', 'tanaman'));
    }

    public function store(Request $request)
    {
        $jenis = JenisAktivitas::find($request->jenis_aktivitas_id);

        $rules = [
            'greenhouse_id' => 'required|integer',
            'jenis_aktivitas_id' => 'required|integer',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:5120',
        ];

        if ($jenis && $jenis->butuh_tanaman) {
            $rules['tanaman_id'] = 'required|integer';
        } else {
            $rules['tanaman_id'] = 'nullable|integer';
        }

        if ($jenis && $jenis->is_panen) {
            $rules['jumlah_panen'] = 'required|numeric';
            $rules['satuan'] = 'required|string';
        } else {
            $rules['jumlah_panen'] = 'nullable|numeric';
            $rules['satuan'] = 'nullable|string';
        }

        $data = $request->validate($rules);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('aktivitas_foto', 'public');
            $data['foto'] = $path;
        }

        $data['user_id'] = Auth::id();

        AktivitasPraktik::create($data);

        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil disimpan.');
    }

    public function edit(AktivitasPraktik $aktivitas)
    {
        $greenhouses = Greenhouse::all();
        $jenis = JenisAktivitas::all();
        $tanaman = Tanaman::all();

        return view('aktivitas.edit', compact('aktivitas', 'greenhouses', 'jenis', 'tanaman'));
    }

    public function show(AktivitasPraktik $aktivitas)
    {
        return view('aktivitas.show', compact('aktivitas'));
    }

    public function update(Request $request, AktivitasPraktik $aktivitas)
    {
        $jenis = JenisAktivitas::find($request->jenis_aktivitas_id);

        $rules = [
            'greenhouse_id' => 'required|integer',
            'jenis_aktivitas_id' => 'required|integer',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:5120',
        ];

        if ($jenis && $jenis->butuh_tanaman) {
            $rules['tanaman_id'] = 'required|integer';
        } else {
            $rules['tanaman_id'] = 'nullable|integer';
        }

        if ($jenis && $jenis->is_panen) {
            $rules['jumlah_panen'] = 'required|numeric';
            $rules['satuan'] = 'required|string';
        } else {
            $rules['jumlah_panen'] = 'nullable|numeric';
            $rules['satuan'] = 'nullable|string';
        }

        $data = $request->validate($rules);

        if ($request->hasFile('foto')) {
            if ($aktivitas->foto && Storage::disk('public')->exists($aktivitas->foto)) {
                Storage::disk('public')->delete($aktivitas->foto);
            }
            $path = $request->file('foto')->store('aktivitas_foto', 'public');
            $data['foto'] = $path;
        }

        $data['user_id'] = Auth::id();

        $aktivitas->update($data);

        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil diperbarui.');
    }

    public function destroy(AktivitasPraktik $aktivitas)
    {
        $aktivitas->delete();
        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil dihapus.');
    }
}
