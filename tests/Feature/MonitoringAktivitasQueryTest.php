<?php

// [MR-07] Feature test perilaku query monitoring siswa memakai data AT26.
// Tes ini mengunci hasil sebelum Extract Class agar refactoring tidak mengubah perilaku.

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Database\Seeders\AktivitasPraktikSeeder;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    expect(app()->environment('testing'))->toBeTrue()
        ->and(config('database.default'))->toBe('sqlite')
        ->and(config('database.connections.sqlite.database'))->toBe(':memory:')
        ->and(config('database.connections.sqlite.url'))->toBeEmpty();

    $this->artisan('migrate')->assertExitCode(0);
    $this->seed(DatabaseSeeder::class);
    $this->seed(AktivitasPraktikSeeder::class);
});

function mr07Guru(): User
{
    $guru = User::where('email', 'guru@agritrack.com')->firstOrFail();
    $guru->forceFill(['must_change_password' => false])->save();

    return $guru;
}

function mr07CapturePdfView(callable $callback): array
{
    $captured = [];

    Pdf::shouldReceive('loadView')
        ->once()
        ->andReturnUsing(function (string $view, array $data) use (&$captured) {
            $captured = [
                'view' => $view,
                'data' => $data,
            ];

            $pdfMock = \Mockery::mock(\Barryvdh\DomPDF\PDF::class);
            $pdfMock->shouldReceive('setPaper')
                ->once()
                ->with('a4', 'landscape')
                ->andReturnSelf();
            $pdfMock->shouldReceive('download')
                ->once()
                ->andReturn(response('PDF_OK', 200, ['Content-Type' => 'application/pdf']));

            return $pdfMock;
        });

    $callback();

    return $captured;
}

function mr07MonitoringDetailIds(string $html): array
{
    preg_match_all('#/monitoring/aktivitas-siswa/(\d+)#', $html, $matches);

    return array_map('intval', $matches[1]);
}

function mr07SummarizeActivities($aktivitas): array
{
    return [
        'ids' => $aktivitas->pluck('id')->map(fn ($id) => (int) $id)->all(),
        'count' => $aktivitas->count(),
        'grams' => (int) round($aktivitas->sum(fn ($item) => (float) ($item->jumlah_panen ?? 0)) * 1000),
        'dates' => $aktivitas->map(fn ($item) => $item->tanggal?->toDateString())->all(),
    ];
}

function mr07InspectMonitoringEndpoints($test, User $user, array $params): array
{
    $indexResponse = $test->actingAs($user)->get(route('monitoring.aktivitas-siswa.index', $params));
    $indexResponse->assertOk();

    $aktivitas = $indexResponse->viewData('aktivitas');

    $searchResponse = $test->actingAs($user)->getJson(route('monitoring.aktivitas-siswa.search', $params));
    $searchResponse->assertOk();

    $capturedPdf = mr07CapturePdfView(function () use ($test, $user, $params) {
        $test->actingAs($user)->get(route('monitoring.aktivitas-siswa.pdf', $params))->assertOk();
    });

    return [
        'filters' => $indexResponse->viewData('filters'),
        'index' => mr07SummarizeActivities($aktivitas),
        'index_detail_ids' => mr07MonitoringDetailIds($indexResponse->getContent()),
        'index_html' => $indexResponse->getContent(),
        'search' => [
            'periode_label' => $searchResponse->json('periode_label'),
            'tanggal_dari' => $searchResponse->json('tanggal_dari'),
            'tanggal_sampai' => $searchResponse->json('tanggal_sampai'),
            'detail_ids' => mr07MonitoringDetailIds((string) $searchResponse->json('html')),
            'html' => (string) $searchResponse->json('html'),
        ],
        'pdf' => [
            'view' => $capturedPdf['view'] ?? null,
            'filters' => $capturedPdf['data']['filters'] ?? [],
            'aktivitas' => mr07SummarizeActivities($capturedPdf['data']['aktivitas'] ?? collect()),
            'html' => isset($capturedPdf['data'])
                ? view($capturedPdf['view'], $capturedPdf['data'])->render()
                : '',
        ],
    ];
}

it('AT26 periode 10-20 Desember 2026 menghasilkan 21 baris dan 4,45 kg konsisten di index, search, dan pdf', function () {
    $guru = mr07Guru();

    $result = mr07InspectMonitoringEndpoints($this, $guru, [
        'tanggal_dari' => '2026-12-10',
        'tanggal_sampai' => '2026-12-20',
    ]);

    $expectedLabel = '10/12/2026 - 20/12/2026';

    expect($result['filters']['tanggal_dari'])->toBe('2026-12-10')
        ->and($result['filters']['tanggal_sampai'])->toBe('2026-12-20')
        ->and($result['filters']['periode_label'])->toBe($expectedLabel)
        ->and($result['index']['count'])->toBe(21)
        ->and($result['index']['grams'])->toBe(4450)
        ->and($result['index']['ids'])->toBe($result['index_detail_ids'])
        ->and($result['search']['periode_label'])->toBe($expectedLabel)
        ->and($result['search']['tanggal_dari'])->toBe('2026-12-10')
        ->and($result['search']['tanggal_sampai'])->toBe('2026-12-20')
        ->and($result['search']['detail_ids'])->toBe($result['index']['ids'])
        ->and($result['pdf']['view'])->toBe('pdf.monitoring-aktivitas-siswa')
        ->and($result['pdf']['filters']['periode_label'])->toBe($expectedLabel)
        ->and($result['pdf']['aktivitas']['count'])->toBe(21)
        ->and($result['pdf']['aktivitas']['grams'])->toBe(4450)
        ->and($result['pdf']['aktivitas']['ids'])->toBe($result['index']['ids']);

    // Urutan tanggal tetap menurun dan seluruh data berada di dalam rentang.
    $sortedDates = $result['index']['dates'];
    rsort($sortedDates);
    expect($result['index']['dates'])->toBe($sortedDates)
        ->and(min($result['index']['dates']))->toBe('2026-12-10')
        ->and(max($result['index']['dates']))->toBe('2026-12-18');

    expect($result['index_html'])->toContain($expectedLabel)
        ->and($result['search']['html'])->toContain('Detail')
        ->and($result['pdf']['html'])
            ->toContain($expectedLabel)
            ->toContain('21 records')
            ->toContain('Dari: 2026-12-10')
            ->toContain('Sampai: 2026-12-20');
});

it('AT26 periode terbalik 20-10 Desember 2026 menghasilkan data yang identik dengan periode 10-20 Desember', function () {
    $guru = mr07Guru();

    $ordered = mr07InspectMonitoringEndpoints($this, $guru, [
        'tanggal_dari' => '2026-12-10',
        'tanggal_sampai' => '2026-12-20',
    ]);

    $reversed = mr07InspectMonitoringEndpoints($this, $guru, [
        'tanggal_dari' => '2026-12-20',
        'tanggal_sampai' => '2026-12-10',
    ]);

    expect($reversed['index']['count'])->toBe(21)
        ->and($reversed['index']['grams'])->toBe(4450)
        ->and($reversed['index']['ids'])->toBe($ordered['index']['ids'])
        ->and($reversed['index_detail_ids'])->toBe($ordered['index']['ids'])
        ->and($reversed['filters']['tanggal_dari'])->toBe('2026-12-10')
        ->and($reversed['filters']['tanggal_sampai'])->toBe('2026-12-20')
        ->and($reversed['filters']['periode_label'])->toBe('10/12/2026 - 20/12/2026')
        ->and($reversed['search']['tanggal_dari'])->toBe('2026-12-10')
        ->and($reversed['search']['tanggal_sampai'])->toBe('2026-12-20')
        ->and($reversed['search']['periode_label'])->toBe('10/12/2026 - 20/12/2026')
        ->and($reversed['search']['detail_ids'])->toBe($ordered['index']['ids'])
        ->and($reversed['pdf']['filters']['tanggal_dari'])->toBe('2026-12-10')
        ->and($reversed['pdf']['filters']['tanggal_sampai'])->toBe('2026-12-20')
        ->and($reversed['pdf']['filters']['periode_label'])->toBe('10/12/2026 - 20/12/2026')
        ->and($reversed['pdf']['aktivitas']['ids'])->toBe($ordered['index']['ids']);
});
