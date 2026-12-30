<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Services\OpenWeatherMapService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private OpenWeatherMapService $weather,
        private DashboardService $dashboardService,
    ) {}

    public function index()
    {
        $weatherCurrent = $this->weather->getCurrentWeather();
        $dashboardData = $this->dashboardService->buildForUser(Auth::user());

        return view('dashboard.index', [
            'weatherCurrent' => $weatherCurrent,
            ...$dashboardData,
        ]);
    }
}
