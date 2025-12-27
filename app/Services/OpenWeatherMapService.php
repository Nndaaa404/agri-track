<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class OpenWeatherMapService
{
    public function getCurrentWeather(): ?array
    {
        $apiKey = (string) config('services.openweathermap.key', '');
        $lat = (string) config('services.openweathermap.lat', '');
        $lon = (string) config('services.openweathermap.lon', '');
        $cacheTtl = (int) config('services.openweathermap.cache_ttl', 600);

        if ($apiKey === '' || $lat === '' || $lon === '') {
            return null;
        }

        $cacheKey = 'openweathermap.current:' . $lat . ',' . $lon;

        return Cache::remember($cacheKey, $cacheTtl, function () use ($apiKey, $lat, $lon) {
            $response = Http::timeout(8)
                ->retry(2, 200)
                ->acceptJson()
                ->get('https://api.openweathermap.org/data/2.5/weather', [
                    'lat' => $lat,
                    'lon' => $lon,
                    'appid' => $apiKey,
                    'units' => 'metric',
                    'lang' => 'id',
                ]);

            if (!$response->successful()) {
                return null;
            }

            $data = $response->json();
            if (!is_array($data)) {
                return null;
            }

            return [
                'name' => $data['name'] ?? null,
                'country' => $data['sys']['country'] ?? null,
                'temp' => $data['main']['temp'] ?? null,
                'feels_like' => $data['main']['feels_like'] ?? null,
                'humidity' => $data['main']['humidity'] ?? null,
                'weather_main' => $data['weather'][0]['main'] ?? null,
                'weather_description' => $data['weather'][0]['description'] ?? null,
                'icon' => $data['weather'][0]['icon'] ?? null,
                'wind_speed' => $data['wind']['speed'] ?? null,
                'observed_at' => $data['dt'] ?? null,
            ];
        });
    }
}
