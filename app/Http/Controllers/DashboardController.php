<?php

namespace App\Http\Controllers;

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Models\Tanaman;
use App\Models\User;
use App\Services\OpenWeatherMapService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(private OpenWeatherMapService $weather) {}

    public function index()
    {
        $weatherCurrent = $this->weather->getCurrentWeather();

        $user = Auth::user();
        $dashboardRole = $user?->role;

        $formatKg = function ($value) {
            $formatted = number_format((float) $value, 2, ',', '.');
            return rtrim(rtrim($formatted, '0'), ',');
        };

        $card1Label = 'Total Panen (kg)';
        $card1Value = '0';
        $card2Label = 'Jumlah Aktivitas';
        $card2Value = 0;
        $card3Label = 'Greenhouse';
        $card3Value = 0;

        $latestTanaman = collect();
        $latestUsers = collect();
        $latestAktivitas = collect();

        $adminTotalTanaman = null;
        $adminTotalGreenhouse = null;
        $adminTotalJenisAktivitas = null;
        $adminTotalAktivitas = null;

        if ($dashboardRole === 'admin') {
            $totalPanenKg = AktivitasPraktik::query()
                ->whereHas('jenisAktivitas', function ($ja) {
                    $ja->where('is_panen', 1);
                })
                ->sum('jumlah_panen');

            $card1Label = 'Total Panen (kg)';
            $card1Value = $formatKg($totalPanenKg);
            $card2Label = 'Jumlah Guru';
            $card2Value = User::query()->where('role', 'guru')->count();
            $card3Label = 'Jumlah Siswa';
            $card3Value = User::query()->where('role', 'siswa')->count();

            $adminTotalTanaman = Tanaman::query()->count();
            $adminTotalGreenhouse = Greenhouse::query()->count();
            $adminTotalJenisAktivitas = JenisAktivitas::query()->count();
            $adminTotalAktivitas = AktivitasPraktik::query()->count();

            $latestTanaman = Tanaman::query()
                ->with('greenhouse')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            $latestUsers = User::query()
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            $latestAktivitas = AktivitasPraktik::query()
                ->with(['user', 'jenisAktivitas', 'greenhouse', 'tanaman'])
                ->orderByDesc('tanggal')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();
        } elseif ($dashboardRole === 'guru') {
            $totalPanenSiswaKg = AktivitasPraktik::query()
                ->whereHas('user', function ($query) {
                    $query->where('role', 'siswa');
                })
                ->whereHas('jenisAktivitas', function ($ja) {
                    $ja->where('is_panen', 1);
                })
                ->sum('jumlah_panen');

            $card1Label = 'Total Panen Siswa (kg)';
            $card1Value = $formatKg($totalPanenSiswaKg);
            $card2Label = 'Jumlah Siswa';
            $card2Value = User::query()->where('role', 'siswa')->count();
            $card3Label = 'Aktivitas Siswa';
            $card3Value = AktivitasPraktik::query()
                ->whereHas('user', function ($query) {
                    $query->where('role', 'siswa');
                })
                ->count();

            $latestAktivitas = AktivitasPraktik::query()
                ->with(['user', 'jenisAktivitas', 'greenhouse', 'tanaman'])
                ->whereHas('user', function ($query) {
                    $query->where('role', 'siswa');
                })
                ->orderByDesc('tanggal')
                ->orderByDesc('created_at')
                ->limit(10)
                ->get();
        } elseif ($dashboardRole === 'siswa' && $user) {
            $totalPanenSayaKg = AktivitasPraktik::query()
                ->where('user_id', $user->id)
                ->whereHas('jenisAktivitas', function ($ja) {
                    $ja->where('is_panen', 1);
                })
                ->sum('jumlah_panen');

            $card1Label = 'Total Panen Saya (kg)';
            $card1Value = $formatKg($totalPanenSayaKg);
            $card2Label = 'Aktivitas Saya';
            $card2Value = AktivitasPraktik::query()->where('user_id', $user->id)->count();
            $card3Label = 'Greenhouse';
            $card3Value = Greenhouse::query()->count();

            $latestAktivitas = AktivitasPraktik::query()
                ->with(['jenisAktivitas', 'greenhouse', 'tanaman'])
                ->where('user_id', $user->id)
                ->orderByDesc('tanggal')
                ->orderByDesc('created_at')
                ->limit(10)
                ->get();
        }

        return view('dashboard.index', compact(
            'weatherCurrent',
            'dashboardRole',
            'card1Label',
            'card1Value',
            'card2Label',
            'card2Value',
            'card3Label',
            'card3Value',
            'latestTanaman',
            'latestUsers',
            'latestAktivitas',
            'adminTotalTanaman',
            'adminTotalGreenhouse',
            'adminTotalJenisAktivitas',
            'adminTotalAktivitas',
        ));
    }
}
