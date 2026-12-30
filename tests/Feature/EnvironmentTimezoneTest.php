<?php

use App\Models\AktivitasPraktik;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\View\View as RenderedView;

test('MR-03 loads the requested application timezone with a UTC default', function () {
    $requested = env('APP_TIMEZONE', 'UTC');
    expect(config('app.timezone'))->toBe($requested)
        ->and(date_default_timezone_get())->toBe($requested);
});

test('MR-03 dashboard and report use the same local date at the UTC day boundary', function () {
    $zone = env('APP_TIMEZONE', 'UTC');
    $instant = Carbon::parse('2026-12-29 18:00:00', 'UTC');
    $local = $instant->copy()->setTimezone($zone);

    // Never migrate a persistent database in this test.
    expect(config('database.default'))->toBe('sqlite')
        ->and(config('database.connections.sqlite.database'))->toBe(':memory:')
        ->and(config('database.connections.sqlite.url'))->toBeEmpty();

    $this->artisan('migrate')->assertExitCode(0);
    $this->withoutVite();
    config(['services.openweathermap.key' => '']);
    $teacher = new User(['name' => 'Guru Uji', 'email' => 'guru@example.test', 'role' => 'guru']);
    $this->actingAs($teacher);

    $this->travelTo($instant, function () use ($local) {
        $this->get('/dashboard')->assertOk()
            ->assertSeeText($local->copy()->locale('id')->isoFormat('dddd, D MMMM YYYY'));

        $printedAt = null;
        View::composer('pdf.monitoring-aktivitas-siswa', function (RenderedView $view) use (&$printedAt) {
            $printedAt = $view->getData()['generatedAt']->format('Y-m-d H:i:s P');
        });

        $this->get('/monitoring/aktivitas-siswa/pdf')->assertOk()
            ->assertDownload('report-monitoring-aktivitas-siswa-'.$local->format('Ymd-His').'.pdf');
        expect($printedAt)->toBe($local->format('Y-m-d H:i:s P'));
    });
});

test('MR-03 preserves the calendar date entered for an activity', function () {
    $activity = new AktivitasPraktik(['tanggal' => '2026-12-29']);
    expect($activity->tanggal->toDateString())->toBe('2026-12-29');
});
