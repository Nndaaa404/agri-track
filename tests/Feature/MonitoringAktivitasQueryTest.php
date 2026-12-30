<?php

// [MR-07] Feature test perilaku query monitoring siswa memakai data AT26.
// Tes ini mengunci hasil sebelum Extract Class agar refactoring tidak mengubah perilaku.

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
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

// [MR-07] Menyiapkan guru aktif (tanpa paksa ganti password) sebagai aktor halaman monitoring.
function mr07Guru(): User
{
    $guru = User::where('email', 'guru@agritrack.com')->firstOrFail();
    $guru->forceFill(['must_change_password' => false])->save();

    return $guru;
}

// [MR-07] Menangkap view & data PDF lewat mock DomPDF agar isi aktivitas dapat diverifikasi.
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

// [MR-07] Mengambil ID aktivitas dari tautan Detail di HTML (index maupun field html pada JSON search).
function mr07MonitoringDetailIds(string $html): array
{
    preg_match_all('#/monitoring/aktivitas-siswa/(\d+)#', $html, $matches);

    return array_map('intval', $matches[1]);
}

// [MR-07] Merangkum ID, jumlah baris, total gram, dan urutan tanggal untuk perbandingan before/after.
function mr07SummarizeActivities($aktivitas): array
{
    return [
        'ids' => $aktivitas->pluck('id')->map(fn ($id) => (int) $id)->all(),
        'count' => $aktivitas->count(),
        'grams' => (int) round($aktivitas->sum(fn ($item) => (float) ($item->jumlah_panen ?? 0)) * 1000),
        'dates' => $aktivitas->map(fn ($item) => $item->tanggal?->toDateString())->all(),
    ];
}

// [MR-07] Memeriksa konsistensi index, search, dan pdf dengan filter yang sama.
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

// [MR-07] Memeriksa konsistensi index dan search untuk skenario filter.
function mr07InspectIndexSearch($test, User $user, array $params): array
{
    $indexResponse = $test->actingAs($user)->get(route('monitoring.aktivitas-siswa.index', $params));
    $indexResponse->assertOk();

    $summary = mr07SummarizeActivities($indexResponse->viewData('aktivitas'));

    $searchResponse = $test->actingAs($user)->getJson(route('monitoring.aktivitas-siswa.search', $params));
    $searchResponse->assertOk();

    return [
        'filters' => $indexResponse->viewData('filters'),
        'ids' => $summary['ids'],
        'count' => $summary['count'],
        'grams' => $summary['grams'],
        'dates' => $summary['dates'],
        'index_detail_ids' => mr07MonitoringDetailIds($indexResponse->getContent()),
        'search_detail_ids' => mr07MonitoringDetailIds((string) $searchResponse->json('html')),
        'search_periode_label' => $searchResponse->json('periode_label'),
        'index_html' => $indexResponse->getContent(),
    ];
}

// [MR-07] Skenario 1: rentang 10-20 Des 2026 harus menghasilkan 21 baris, 4,45 kg, dan ID sama di tiga endpoint.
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

// [MR-07] Skenario 2: rentang terbalik 20-10 Des 2026 harus dinormalisasi dan identik dengan 10-20 Des 2026.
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

// [MR-07] Skenario 3: pencarian nama, greenhouse, jenis aktivitas, dan kombinasi filter dibandingkan ID-nya.
it('memfilter pencarian nama, greenhouse, jenis aktivitas, dan kombinasi filter pada AT26', function () {
    $guru = mr07Guru();
    $ahmad = User::where('email', 'ahmad@agritrack.com')->firstOrFail();
    $ghCabai = Greenhouse::where('nama_greenhouse', 'Greenhouse D - Cabai')->firstOrFail();
    $jenisPanen = JenisAktivitas::where('nama_aktivitas', 'Panen')->firstOrFail();

    // Pencarian nama siswa.
    $byName = mr07InspectIndexSearch($this, $guru, ['q' => 'Ahmad']);
    $expectedNameIds = AktivitasPraktik::where('user_id', $ahmad->id)
        ->orderBy('id')
        ->pluck('id')
        ->map(fn ($id) => (int) $id)
        ->all();

    expect($byName['filters']['q'])->toBe('Ahmad')
        ->and($byName['count'])->toBe(20)
        ->and(collect($byName['ids'])->sort()->values()->all())->toBe($expectedNameIds)
        ->and($byName['index_detail_ids'])->toBe($byName['ids'])
        ->and($byName['search_detail_ids'])->toBe($byName['ids']);

    // Filter greenhouse.
    $byGreenhouse = mr07InspectIndexSearch($this, $guru, ['greenhouse_id' => $ghCabai->id]);
    $expectedGreenhouseIds = AktivitasPraktik::where('greenhouse_id', $ghCabai->id)
        ->whereHas('user', fn ($query) => $query->where('role', 'siswa'))
        ->orderBy('id')
        ->pluck('id')
        ->map(fn ($id) => (int) $id)
        ->all();

    expect($byGreenhouse['filters']['greenhouse_id'])->toBe($ghCabai->id)
        ->and($byGreenhouse['count'])->toBe(count($expectedGreenhouseIds))
        ->and(collect($byGreenhouse['ids'])->sort()->values()->all())->toBe($expectedGreenhouseIds)
        ->and($byGreenhouse['index_detail_ids'])->toBe($byGreenhouse['ids'])
        ->and($byGreenhouse['search_detail_ids'])->toBe($byGreenhouse['ids']);

    // Filter jenis aktivitas panen.
    $byJenis = mr07InspectIndexSearch($this, $guru, ['jenis_aktivitas_id' => $jenisPanen->id]);
    $expectedJenisIds = AktivitasPraktik::where('jenis_aktivitas_id', $jenisPanen->id)
        ->whereHas('user', fn ($query) => $query->where('role', 'siswa'))
        ->orderBy('id')
        ->pluck('id')
        ->map(fn ($id) => (int) $id)
        ->all();

    expect($byJenis['filters']['jenis_aktivitas_id'])->toBe($jenisPanen->id)
        ->and($byJenis['count'])->toBe(15)
        ->and(collect($byJenis['ids'])->sort()->values()->all())->toBe($expectedJenisIds)
        ->and($byJenis['index_detail_ids'])->toBe($byJenis['ids'])
        ->and($byJenis['search_detail_ids'])->toBe($byJenis['ids']);

    // Kombinasi pencarian nama + greenhouse + jenis aktivitas + tanggal terbalik.
    $sample = AktivitasPraktik::with(['user', 'greenhouse', 'jenisAktivitas'])
        ->whereHas('user', fn ($query) => $query->where('role', 'siswa'))
        ->whereDate('tanggal', '>=', '2026-12-10')
        ->whereDate('tanggal', '<=', '2026-12-20')
        ->orderBy('id')
        ->firstOrFail();

    $combined = mr07InspectIndexSearch($this, $guru, [
        'q' => $sample->user->name,
        'greenhouse_id' => $sample->greenhouse_id,
        'jenis_aktivitas_id' => $sample->jenis_aktivitas_id,
        'tanggal_dari' => '2026-12-20',
        'tanggal_sampai' => '2026-12-10',
    ]);

    $expectedCombinedIds = AktivitasPraktik::where('user_id', $sample->user_id)
        ->where('greenhouse_id', $sample->greenhouse_id)
        ->where('jenis_aktivitas_id', $sample->jenis_aktivitas_id)
        ->whereDate('tanggal', '>=', '2026-12-10')
        ->whereDate('tanggal', '<=', '2026-12-20')
        ->orderBy('id')
        ->pluck('id')
        ->map(fn ($id) => (int) $id)
        ->all();

    expect($combined['filters']['q'])->toBe($sample->user->name)
        ->and($combined['filters']['greenhouse_id'])->toBe($sample->greenhouse_id)
        ->and($combined['filters']['jenis_aktivitas_id'])->toBe($sample->jenis_aktivitas_id)
        ->and($combined['filters']['tanggal_dari'])->toBe('2026-12-10')
        ->and($combined['filters']['tanggal_sampai'])->toBe('2026-12-20')
        ->and($combined['search_periode_label'])->toBe('10/12/2026 - 20/12/2026')
        ->and($combined['count'])->toBeGreaterThanOrEqual(1)
        ->and($combined['count'])->toBe(count($expectedCombinedIds))
        ->and(collect($combined['ids'])->sort()->values()->all())->toBe($expectedCombinedIds)
        ->and($combined['search_detail_ids'])->toBe($combined['ids']);
});

// [MR-07] Skenario 4: pencarian tanpa hasil harus tetap aman di index, search, dan pdf.
it('menangani hasil pencarian kosong pada index, search, dan pdf', function () {
    $guru = mr07Guru();

    $result = mr07InspectMonitoringEndpoints($this, $guru, ['q' => 'tidak-ada-yang-cocok-999']);

    expect($result['index']['count'])->toBe(0)
        ->and($result['index']['ids'])->toBe([])
        ->and($result['index_detail_ids'])->toBe([])
        ->and($result['search']['detail_ids'])->toBe([])
        ->and($result['search']['html'])->toContain('Belum ada aktivitas siswa.')
        ->and($result['pdf']['aktivitas']['count'])->toBe(0)
        ->and($result['pdf']['html'])
            ->toContain('0 records')
            ->toContain('Tidak ada data aktivitas yang ditemukan.');
});

// [MR-07] Skenario 5: hanya aktivitas siswa yang tampil, siswa ditolak dari monitoring, urutan tanggal menurun.
it('membatasi hasil ke aktivitas siswa, menolak akses siswa, dan menjaga urutan tanggal', function () {
    $guru = mr07Guru();
    $siswa = User::where('email', 'ahmad@agritrack.com')->firstOrFail();
    $siswa->forceFill(['must_change_password' => false])->save();

    $greenhouse = Greenhouse::firstOrFail();
    $jenis = JenisAktivitas::where('butuh_tanaman', false)->firstOrFail();

    $aktivitasGuru = AktivitasPraktik::create([
        'user_id' => $guru->id,
        'greenhouse_id' => $greenhouse->id,
        'jenis_aktivitas_id' => $jenis->id,
        'tanaman_id' => null,
        'tanggal' => '2026-12-15',
        'deskripsi' => '[AT26-GURU] aktivitas milik guru',
    ]);

    $result = mr07InspectMonitoringEndpoints($this, $guru, []);

    $sortedDates = $result['index']['dates'];
    rsort($sortedDates);

    expect($result['index']['count'])->toBe(60)
        ->and($result['index']['ids'])->not->toContain($aktivitasGuru->id)
        ->and($result['search']['detail_ids'])->not->toContain($aktivitasGuru->id)
        ->and($result['pdf']['aktivitas']['count'])->toBe(60)
        ->and($result['pdf']['aktivitas']['ids'])->not->toContain($aktivitasGuru->id)
        ->and($result['index']['dates'])->toBe($sortedDates)
        ->and($result['filters']['periode_label'])->toBe('Semua periode');

    // Siswa tidak boleh mengakses halaman monitoring milik guru/admin.
    $this->actingAs($siswa)
        ->get(route('monitoring.aktivitas-siswa.index'))
        ->assertRedirect(route('aktivitas.index'));

    $this->actingAs($siswa)
        ->getJson(route('monitoring.aktivitas-siswa.search'))
        ->assertForbidden();
});
