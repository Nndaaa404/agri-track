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
        $aktivitas = AktivitasPraktik::with(['jenisAktivitas', 'greenhouse', 'tanaman'])
            ->orderBy('tanggal', 'desc')
            ->get();

        $greenhouses = Greenhouse::orderBy('nama_greenhouse')->get();
        $jenisAktivitas = JenisAktivitas::orderBy('nama_aktivitas')->get();

        return view('aktivitas.index', compact('aktivitas', 'greenhouses', 'jenisAktivitas'));
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $greenhouseId = $request->query('greenhouse_id');
        $jenisAktivitasId = $request->query('jenis_aktivitas_id');
        $isPanen = $request->query('is_panen');

        $query = AktivitasPraktik::query()
            ->with(['jenisAktivitas', 'greenhouse', 'tanaman'])
            ->orderBy('tanggal', 'desc');

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('deskripsi', 'like', "%{$term}%")
                    ->orWhereHas('jenisAktivitas', function ($ja) use ($term) {
                        $ja->where('nama_aktivitas', 'like', "%{$term}%");
                    });
            });
        }

        if (is_numeric($greenhouseId)) {
            $query->where('greenhouse_id', (int) $greenhouseId);
        }

        if (is_numeric($jenisAktivitasId)) {
            $query->where('jenis_aktivitas_id', (int) $jenisAktivitasId);
        }

        if ($isPanen === '0' || $isPanen === '1') {
            $query->whereHas('jenisAktivitas', function ($ja) use ($isPanen) {
                $ja->where('is_panen', (int) $isPanen);
            });
        }

        $aktivitas = $query->get();

        return response()->json([
            'html' => view('aktivitas.partials.rows', compact('aktivitas'))->render(),
        ]);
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
            $rules['satuan'] = 'required|in:kg,ons,g';
        } else {
            $rules['jumlah_panen'] = 'nullable|numeric';
            $rules['satuan'] = 'nullable|in:kg,ons,g';
        }

        $data = $request->validate($rules);

        if ($jenis && $jenis->is_panen) {
            $jumlahPanen = (float) $data['jumlah_panen'];
            $satuan = strtolower((string) $data['satuan']);

            $jumlahKg = null;

            if ($satuan === 'kg') {
                $jumlahKg = $jumlahPanen;
            } elseif ($satuan === 'ons') {
                $jumlahKg = $jumlahPanen * 0.1;
            } elseif ($satuan === 'g') {
                $jumlahKg = $jumlahPanen / 1000;
            }

            // Simpan hasil konversi agar semua panen bisa dijumlahkan (dalam kg)
            $data['jumlah_panen'] = $jumlahKg;
            $data['satuan'] = 'kg';
        } else {
            $data['jumlah_panen'] = null;
            $data['satuan'] = null;
        }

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
            $rules['satuan'] = 'required|in:kg,ons,g';
        } else {
            $rules['jumlah_panen'] = 'nullable|numeric';
            $rules['satuan'] = 'nullable|in:kg,ons,g';
        }

        $data = $request->validate($rules);

        if ($jenis && $jenis->is_panen) {
            $jumlahPanen = (float) $data['jumlah_panen'];
            $satuan = strtolower((string) $data['satuan']);

            $jumlahKg = null;

            if ($satuan === 'kg') {
                $jumlahKg = $jumlahPanen;
            } elseif ($satuan === 'ons') {
                $jumlahKg = $jumlahPanen * 0.1;
            } elseif ($satuan === 'g') {
                $jumlahKg = $jumlahPanen / 1000;
            }

            $data['jumlah_panen'] = $jumlahKg;
            $data['satuan'] = 'kg';
        } else {
            $data['jumlah_panen'] = null;
            $data['satuan'] = null;
        }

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
