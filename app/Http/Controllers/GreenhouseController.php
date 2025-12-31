<?php

namespace App\Http\Controllers;

use App\Models\Greenhouse;
use Illuminate\Http\Request;

class GreenhouseController extends Controller
{
    public function index()
    {
        $greenhouses = Greenhouse::all();
        return view('greenhouse.index', compact('greenhouses'));
    }

    public function create()
    {
        return view('greenhouse.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_greenhouse' => 'required|string|max:255',
        ]);

        Greenhouse::create($request->only('nama_greenhouse'));

        return redirect()->route('greenhouse.index')
            ->with('success', 'Data greenhouse berhasil ditambahkan.');
    }

    public function edit(Greenhouse $greenhouse)
    {
        return view('greenhouse.edit', compact('greenhouse'));
    }

    public function update(Request $request, Greenhouse $greenhouse)
    {
        $request->validate([
            'nama_greenhouse' => 'required|string|max:255',
        ]);

        $greenhouse->update($request->only('nama_greenhouse'));

        return redirect()->route('greenhouse.index')
            ->with('success', 'Data greenhouse berhasil diperbarui.');
    }

    public function destroy(Greenhouse $greenhouse)
    {
        $greenhouse->delete();

        return redirect()->route('greenhouse.index')
            ->with('success', 'Data greenhouse berhasil dihapus.');
    }
}
