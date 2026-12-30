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

function fakeFailure(int|string $failure): void
{
    Http::fake([
        '*' => $failure === 'koneksi' ? Http::failedConnection() : Http::response([], $failure),
    ]);
}

test('dashboard tetap terbuka saat API cuaca gagal', function (int|string $failure) {
    fakeFailure($failure);
    $user = User::factory()->create(['role' => 'siswa', 'must_change_password' => false]);

    $this->withoutVite()
        ->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Total Panen Saya (kg)')
        ->assertDontSee('Lembab');
})->with([401, 500, 'koneksi']);

test('endpoint cuaca mengembalikan null saat gagal', function (int|string $failure) {
    fakeFailure($failure);
    $user = User::factory()->create(['role' => 'siswa', 'must_change_password' => false]);

    $this->actingAs($user)
        ->getJson(route('weather.current'))
        ->assertOk()
        ->assertExactJson(['data' => null]);
})->with([401, 500, 'koneksi']);

test('cuaca muncul lagi setelah API pulih', function () {
    Http::fake([
        '*' => Http::sequence()
            ->push([], 500)
            ->push([], 500)
            ->push(['name' => 'Lembang']),
    ]);
    $service = app(OpenWeatherMapService::class);

    expect($service->getCurrentWeather())->toBeNull();
    expect($service->getCurrentWeather()['name'])->toBe('Lembang');
});