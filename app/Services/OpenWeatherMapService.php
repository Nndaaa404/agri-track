<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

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
            $data = $this->requestCurrentWeather($apiKey, $lat, $lon);

            return $data === null ? null : $this->parseCurrentWeather($data);
        });
    }

    private function requestCurrentWeather(string $apiKey, string $lat, string $lon): ?array
    {
        try {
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
        } catch (ConnectionException|RequestException) {
            return null;
        }

        if (!$response->successful()) {
            return null;
        }

        $data = $response->json();

        return is_array($data) ? $data : null;
    }

    private function parseCurrentWeather(array $data): array
    {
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
    }
}