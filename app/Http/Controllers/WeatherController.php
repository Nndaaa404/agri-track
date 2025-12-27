<?php

namespace App\Http\Controllers;

use App\Services\OpenWeatherMapService;

class WeatherController extends Controller
{
    public function current(OpenWeatherMapService $weather)
    {
        return response()->json([
            'data' => $weather->getCurrentWeather(),
        ]);
    }
}
