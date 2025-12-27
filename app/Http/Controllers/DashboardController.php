<?php

namespace App\Http\Controllers;

use App\Services\OpenWeatherMapService;

class DashboardController extends Controller
{
    public function index()
    {
        $weatherCurrent = app(OpenWeatherMapService::class)->getCurrentWeather();

        return view('dashboard.index', compact('weatherCurrent'));
    }
}
