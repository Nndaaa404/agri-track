<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisAktivitas;

class JenisAktivitasController extends Controller
{
    public function index()
    {
        $jenisAktivitas = JenisAktivitas::all();
        return view('jenis-aktivitas.index', compact('jenisAktivitas'));
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->query('q', ''));

        $query = JenisAktivitas::query();

        if ($term !== '') {
            $query->where('nama_aktivitas', 'like', "%{$term}%");
        }

        $jenisAktivitas = $query->orderBy('nama_aktivitas')->get();

        return response()->json([
            'html' => view('jenis-aktivitas.partials.rows', compact('jenisAktivitas'))->render(),
        ]);
    }

    public function create()
    {
        return view('jenis-aktivitas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'butuh_tanaman' => 'required|boolean',
            'is_panen' => 'sometimes|boolean',
        ]);

        JenisAktivitas::create([
            'nama_aktivitas' => $request->nama_aktivitas,
            'butuh_tanaman' => $request->butuh_tanaman,
            'is_panen' => $request->has('is_panen') ? 1 : 0,
        ]);

        return redirect()->route('jenis-aktivitas.index')
            ->with('success', 'Jenis aktivitas berhasil ditambahkan.');
    }

    public function edit(JenisAktivitas $jenis_aktivita)
    {
        return view('jenis-aktivitas.edit', [
            'jenisAktivitas' => $jenis_aktivita
        ]);
    }

    public function update(Request $request, JenisAktivitas $jenis_aktivita)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'butuh_tanaman' => 'required|boolean',
            'is_panen' => 'sometimes|boolean',
        ]);

        $jenis_aktivita->update([
            'nama_aktivitas' => $request->nama_aktivitas,
            'butuh_tanaman' => $request->butuh_tanaman,
            'is_panen' => $request->has('is_panen') ? 1 : 0,
        ]);

        return redirect()->route('jenis-aktivitas.index')
            ->with('success', 'Jenis aktivitas berhasil diperbarui.');
    }

    public function destroy(JenisAktivitas $jenis_aktivita)
    {
        $jenis_aktivita->delete();

        return redirect()->route('jenis-aktivitas.index')
            ->with('success', 'Jenis aktivitas berhasil dihapus.');
    }
}
