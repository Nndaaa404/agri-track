<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Models\Tanaman;
use App\Rules\HarvestWeight;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Services\HarvestConversionService;

class AktivitasPraktikController extends Controller
{
    public function __construct(
        private readonly HarvestConversionService $harvestConversionService
    ) {}

    public function index()
    {
        $query = AktivitasPraktik::with(['jenisAktivitas', 'greenhouse', 'tanaman', 'user']);

        if (Auth::user()->role === 'siswa') {
            $query->where('user_id', Auth::id());
        }

        $aktivitas = $query->orderBy('tanggal', 'desc')->get();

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
            ->with(['jenisAktivitas', 'greenhouse', 'tanaman', 'user'])
            ->orderBy('tanggal', 'desc');

        if (Auth::user()->role === 'siswa') {
            $query->where('user_id', Auth::id());
        }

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
        $jenis = JenisAktivitas::find($request->integer('jenis_aktivitas_id'));

        $rules = [
            ...$this->relationRules($request, $jenis),
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:5120',
        ];

        if ($jenis && $jenis->is_panen) {
            $rules['jumlah_panen'] = ['bail', 'required', 'numeric', new HarvestWeight($request->input('satuan'))];
            $rules['satuan'] = 'required|in:kg,ons,g';
        } else {
            $rules['jumlah_panen'] = 'nullable|numeric';
            $rules['satuan'] = 'nullable|in:kg,ons,g';
        }

        $data = $request->validate($rules, [
            'tanaman_id.exists' => 'Tanaman tidak terdaftar di greenhouse yang dipilih.',
        ]);

        // Tanaman yang ikut terkirim tidak disimpan jika jenis aktivitas tidak membutuhkannya.
        if (! $jenis->butuh_tanaman) {
            $data['tanaman_id'] = null;
        }

        $data = array_merge(
            $data,
            $this->harvestConversionService->normalize(
                (bool) ($jenis && $jenis->is_panen),
                $data['jumlah_panen'] ?? null,
                $data['satuan'] ?? null
            )
        );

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
        if (Auth::user()->role === 'siswa' && $aktivitas->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit aktivitas ini.');
        }

        $greenhouses = Greenhouse::all();
        $jenis = JenisAktivitas::all();
        $tanaman = Tanaman::all();

        return view('aktivitas.edit', compact('aktivitas', 'greenhouses', 'jenis', 'tanaman'));
    }

    public function show(AktivitasPraktik $aktivitas)
    {
        if (Auth::user()->role === 'siswa' && $aktivitas->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat aktivitas ini.');
        }

        return view('aktivitas.show', compact('aktivitas'));
    }

    public function update(Request $request, AktivitasPraktik $aktivitas)
    {
        $jenis = JenisAktivitas::find($request->integer('jenis_aktivitas_id'));

        $rules = [
            ...$this->relationRules($request, $jenis),
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:5120',
        ];

        if ($jenis && $jenis->is_panen) {
            $rules['jumlah_panen'] = ['bail', 'required', 'numeric', new HarvestWeight($request->input('satuan'))];
            $rules['satuan'] = 'required|in:kg,ons,g';
        } else {
            $rules['jumlah_panen'] = 'nullable|numeric';
            $rules['satuan'] = 'nullable|in:kg,ons,g';
        }

        $data = $request->validate($rules, [
            'tanaman_id.exists' => 'Tanaman tidak terdaftar di greenhouse yang dipilih.',
        ]);

        // Form tidak mengirim tanaman untuk jenis ini, jadi tanaman lama dikosongkan di sini.
        if (! $jenis->butuh_tanaman) {
            $data['tanaman_id'] = null;
        }

        $data = array_merge(
            $data,
            $this->harvestConversionService->normalize(
                (bool) ($jenis && $jenis->is_panen),
                $data['jumlah_panen'] ?? null,
                $data['satuan'] ?? null
            )
        );

        // Akses diperiksa sebelum foto diproses, supaya foto pemilik tidak ikut terhapus.
        if (Auth::user()->role === 'siswa' && $aktivitas->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengupdate aktivitas ini.');
        }

        if ($request->hasFile('foto')) {
            if ($aktivitas->foto && Storage::disk('public')->exists($aktivitas->foto)) {
                Storage::disk('public')->delete($aktivitas->foto);
            }
            $path = $request->file('foto')->store('aktivitas_foto', 'public');
            $data['foto'] = $path;
        }

        $aktivitas->update($data);

        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil diperbarui.');
    }

    public function destroy(AktivitasPraktik $aktivitas)
    {
        if (Auth::user()->role === 'siswa' && $aktivitas->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus aktivitas ini.');
        }

        $aktivitas->delete();
        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil dihapus.');
    }

    /**
     * Greenhouse dan jenis aktivitas harus tersedia, dan tanaman harus terdaftar
     * di greenhouse yang dipilih. Dipakai bersama oleh store() dan update().
     */
    private function relationRules(Request $request, ?JenisAktivitas $jenis): array
    {
        return [
            'greenhouse_id' => 'required|integer|exists:greenhouses,id',
            'jenis_aktivitas_id' => 'required|integer|exists:jenis_aktivitas,id',
            'tanaman_id' => [
                $jenis && $jenis->butuh_tanaman ? 'required' : 'nullable',
                'integer',
                Rule::exists('tanaman', 'id')->where('greenhouse_id', $request->integer('greenhouse_id')),
            ],
        ];
    }
}
