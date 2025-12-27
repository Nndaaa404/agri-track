<?php

namespace App\Http\Controllers;

use App\Models\Tanaman;
use App\Models\Greenhouse;
use Illuminate\Http\Request;

class TanamanController extends Controller
{
    public function index()
    {
        $tanaman = Tanaman::with('greenhouse')->get();
        return view('tanaman.index', compact('tanaman'));
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->query('q', ''));

        $query = Tanaman::query()->with('greenhouse');

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('nama_tanaman', 'like', "%{$term}%")
                    ->orWhere('varietas', 'like', "%{$term}%");
            });
        }

        $tanaman = $query->orderBy('nama_tanaman')->get();

        return response()->json([
            'html' => view('tanaman.partials.rows', compact('tanaman'))->render(),
        ]);
    }

    public function create()
    {
        $greenhouses = Greenhouse::all();
        return view('tanaman.create', compact('greenhouses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'greenhouse_id' => 'required|exists:greenhouses,id',
            'nama_tanaman' => 'required|string|max:255',
            'varietas' => 'required|string|max:255',
        ]);

        Tanaman::create($request->only(
            'greenhouse_id',
            'nama_tanaman',
            'varietas'
        ));

        return redirect()->route('tanaman.index')
            ->with('success', 'Data tanaman berhasil ditambahkan.');
    }

    public function edit(Tanaman $tanaman)
    {
        $greenhouses = Greenhouse::all();
        return view('tanaman.edit', compact('tanaman', 'greenhouses'));
    }

    public function update(Request $request, Tanaman $tanaman)
    {
        $request->validate([
            'greenhouse_id' => 'required|exists:greenhouses,id',
            'nama_tanaman' => 'required|string|max:255',
            'varietas' => 'required|string|max:255',
        ]);

        $tanaman->update($request->only(
            'greenhouse_id',
            'nama_tanaman',
            'varietas'
        ));

        return redirect()->route('tanaman.index')
            ->with('success', 'Data tanaman berhasil diperbarui.');
    }

    public function destroy(Tanaman $tanaman)
    {
        $tanaman->delete();

        return redirect()->route('tanaman.index')
            ->with('success', 'Data tanaman berhasil dihapus.');
    }
}
