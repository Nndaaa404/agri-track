<?php

use App\Models\User;
use App\Services\OpenWeatherMapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'cache.default' => 'array',
        'services.openweathermap.key' => 'kunci-uji',
        'services.openweathermap.lat' => '-6.8664',
        'services.openweathermap.lon' => '107.5908',
    ]);

    Cache::flush();
    Http::preventStrayRequests();
});

function fakeWeather(): void
{
    Http::fake([
        'api.openweathermap.org/*' => Http::response([
            'name' => 'Lembang',
            'sys' => ['country' => 'ID'],
            'main' => ['temp' => 24.6, 'feels_like' => 25.2, 'humidity' => 80],
            'weather' => [['main' => 'Rain', 'description' => 'hujan ringan', 'icon' => '10d']],
            'wind' => ['speed' => 1.5],
            'dt' => 1798540000,
        ]),
    ]);
}

test('respons valid menghasilkan format data yang sama', function () {
    fakeWeather();

    expect(app(OpenWeatherMapService::class)->getCurrentWeather())->toBe([
        'name' => 'Lembang',
        'country' => 'ID',
        'temp' => 24.6,
        'feels_like' => 25.2,
        'humidity' => 80,
        'weather_main' => 'Rain',
        'weather_description' => 'hujan ringan',
        'icon' => '10d',
        'wind_speed' => 1.5,
        'observed_at' => 1798540000,
    ]);
});

test('konfigurasi kosong tidak mengirim request', function (string $field) {
    fakeWeather();
    config(["services.openweathermap.$field" => '']);

    expect(app(OpenWeatherMapService::class)->getCurrentWeather())->toBeNull();

    Http::assertNothingSent();
})->with(['key', 'lat', 'lon']);

test('panggilan kedua memakai cache', function () {
    fakeWeather();
    $service = app(OpenWeatherMapService::class);

    $first = $service->getCurrentWeather();
    $second = $service->getCurrentWeather();

    expect($second)->toBe($first);
    Http::assertSentCount(1);
});

test('dashboard tetap menampilkan widget cuaca', function () {
    fakeWeather();
    $user = User::factory()->create(['role' => 'siswa', 'must_change_password' => false]);

    $this->withoutVite()
        ->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Lembang, ID')
        ->assertSee('25°C')
        ->assertSee('hujan ringan');
});

test('endpoint cuaca tetap mengembalikan data', function () {
    fakeWeather();
    $user = User::factory()->create(['role' => 'siswa', 'must_change_password' => false]);

    $this->actingAs($user)
        ->getJson(route('weather.current'))
        ->assertOk()
        ->assertJsonPath('data.name', 'Lembang');
});