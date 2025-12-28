<?php

namespace App\Http\Controllers;

use App\Models\AktivitasPraktik;
use App\Models\Tanaman;
use App\Models\User;
use App\Services\OpenWeatherMapService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $weatherCurrent = app(OpenWeatherMapService::class)->getCurrentWeather();

        $user = Auth::user();
        $dashboardRole = $user?->role;

        $card1Label = 'Jumlah User';
        $card1Value = 0;
        $card2Label = 'Jumlah Aktivitas';
        $card2Value = 0;
        $card3Label = 'Greenhouse';
        $card3Value = 0;

        $latestTanaman = collect();
        $latestUsers = collect();
        $latestAktivitas = collect();

        if ($dashboardRole === 'admin') {
            $card1Label = 'Jumlah User';
            $card1Value = User::query()->count();
            $card2Label = 'Jumlah Tanaman';
            $card2Value = Tanaman::query()->count();
            $card3Label = 'Greenhouse';
            $card3Value = \App\Models\Greenhouse::query()->count();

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
            $card1Label = 'Jumlah Siswa';
            $card1Value = User::query()->where('role', 'siswa')->count();
            $card2Label = 'Aktivitas Siswa';
            $card2Value = AktivitasPraktik::query()
                ->whereHas('user', function ($query) {
                    $query->where('role', 'siswa');
                })
                ->count();
            $card3Label = 'Greenhouse';
            $card3Value = \App\Models\Greenhouse::query()->count();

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
            $card1Label = 'Panen Saya';
            $card1Value = AktivitasPraktik::query()
                ->where('user_id', $user->id)
                ->whereHas('jenisAktivitas', function ($ja) {
                    $ja->where('is_panen', 1);
                })
                ->count();
            $card2Label = 'Aktivitas Saya';
            $card2Value = AktivitasPraktik::query()->where('user_id', $user->id)->count();
            $card3Label = 'Greenhouse';
            $card3Value = \App\Models\Greenhouse::query()->count();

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
        ));
    }
}
