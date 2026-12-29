<?php

// [MR-02] File feature test baru (sebelum refactor belum ada test untuk monitoring/PDF).
// Menggunakan data sintetis tanpa identitas siswa asli untuk memverifikasi 4 skenario tanggal + filter lain.

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Models\Tanaman;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Membuat data dummy lengkap (guru, 2 siswa, 2 greenhouse, 2 jenis aktivitas, dan 5 aktivitas berbeda tanggal).
// Sebaran tanggal sengaja dipilih agar mudah menguji rentang 10-20 Des (1 data sebelum, 3 di dalam, 1 sesudah).
function seedMonitoringFixture(): array
{
    $guru = User::factory()->create([
        'name' => 'Guru Uji',
        'email' => 'guru.uji@example.test',
        'role' => 'guru',
    ]);
    $guru->forceFill(['must_change_password' => false])->save();

    $siswaA = User::factory()->create([
        'name' => 'Siswa Uji Satu',
        'email' => 'siswa1.uji@example.test',
        'role' => 'siswa',
    ]);

    $siswaB = User::factory()->create([
        'name' => 'Siswa Uji Dua',
        'email' => 'siswa2.uji@example.test',
        'role' => 'siswa',
    ]);

    $gh1 = Greenhouse::create(['nama_greenhouse' => 'GH Uji A']);
    $gh2 = Greenhouse::create(['nama_greenhouse' => 'GH Uji B']);

    $jenisSiram = JenisAktivitas::create([
        'nama_aktivitas' => 'Penyiraman Uji',
        'butuh_tanaman' => true,
        'is_panen' => false,
    ]);

    $jenisPanen = JenisAktivitas::create([
        'nama_aktivitas' => 'Panen Uji',
        'butuh_tanaman' => true,
        'is_panen' => true,
    ]);

    $tanaman1 = Tanaman::create([
        'greenhouse_id' => $gh1->id,
        'nama_tanaman' => 'Cabai Uji',
        'varietas' => 'V1',
    ]);

    $tanaman2 = Tanaman::create([
        'greenhouse_id' => $gh2->id,
        'nama_tanaman' => 'Tomat Uji',
        'varietas' => 'V2',
    ]);

    $beforeRange = AktivitasPraktik::create([
        'user_id' => $siswaA->id,
        'greenhouse_id' => $gh1->id,
        'jenis_aktivitas_id' => $jenisSiram->id,
        'tanaman_id' => $tanaman1->id,
        'tanggal' => '2026-12-05',
        'deskripsi' => 'Aktivitas sebelum rentang',
    ]);

    $inRangeStart = AktivitasPraktik::create([
        'user_id' => $siswaA->id,
        'greenhouse_id' => $gh1->id,
        'jenis_aktivitas_id' => $jenisSiram->id,
        'tanaman_id' => $tanaman1->id,
        'tanggal' => '2026-12-10',
        'deskripsi' => 'Aktivitas awal rentang',
    ]);

    $inRangeMid = AktivitasPraktik::create([
        'user_id' => $siswaB->id,
        'greenhouse_id' => $gh2->id,
        'jenis_aktivitas_id' => $jenisPanen->id,
        'tanaman_id' => $tanaman2->id,
        'tanggal' => '2026-12-15',
        'deskripsi' => 'Aktivitas tengah rentang',
        'jumlah_panen' => 1.50,
    ]);

    $inRangeEnd = AktivitasPraktik::create([
        'user_id' => $siswaA->id,
        'greenhouse_id' => $gh1->id,
        'jenis_aktivitas_id' => $jenisSiram->id,
        'tanaman_id' => $tanaman1->id,
        'tanggal' => '2026-12-20',
        'deskripsi' => 'Aktivitas akhir rentang',
    ]);

    $afterRange = AktivitasPraktik::create([
        'user_id' => $siswaB->id,
        'greenhouse_id' => $gh2->id,
        'jenis_aktivitas_id' => $jenisPanen->id,
        'tanaman_id' => $tanaman2->id,
        'tanggal' => '2026-12-25',
        'deskripsi' => 'Aktivitas sesudah rentang',
        'jumlah_panen' => 2.00,
    ]);

    return compact(
        'guru',
        'siswaA',
        'siswaB',
        'gh1',
        'gh2',
        'jenisSiram',
        'jenisPanen',
        'beforeRange',
        'inRangeStart',
        'inRangeMid',
        'inRangeEnd',
        'afterRange'
    );
}

// Menangkap $view dan $data yang dikirim ke Pdf::loadView() menggunakan mock DomPDF,
// sehingga isi filter & baris aktivitas PDF dapat diverifikasi langsung tanpa mengurai file biner PDF.
function capturePdfView(callable $callback): array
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

// Skenario 1: Tanggal lengkap berurutan (10-20 Des 2026) harus menampilkan 3 data di dalam rentang.
it('menampilkan periode dan data yang sesuai untuk tanggal berurutan 10-20 Desember', function () {
    $fx = seedMonitoringFixture();

    $indexResponse = $this->actingAs($fx['guru'])->get(route('monitoring.aktivitas-siswa.index', [
        'tanggal_dari' => '2026-12-10',
        'tanggal_sampai' => '2026-12-20',
    ]));

    $indexResponse->assertOk();
    $indexResponse->assertViewHas('filters', function (array $filters) {
        return $filters['tanggal_dari'] === '2026-12-10'
            && $filters['tanggal_sampai'] === '2026-12-20'
            && $filters['periode_label'] === '10/12/2026 - 20/12/2026';
    });
    $indexResponse->assertViewHas('aktivitas', function ($aktivitas) use ($fx) {
        return $aktivitas->pluck('id')->all() === [
            $fx['inRangeEnd']->id,
            $fx['inRangeMid']->id,
            $fx['inRangeStart']->id,
        ];
    });
    $indexResponse->assertSee('10/12/2026 - 20/12/2026');

    $searchResponse = $this->actingAs($fx['guru'])->getJson(route('monitoring.aktivitas-siswa.search', [
        'tanggal_dari' => '2026-12-10',
        'tanggal_sampai' => '2026-12-20',
    ]));

    $searchResponse->assertOk()
        ->assertJsonPath('tanggal_dari', '2026-12-10')
        ->assertJsonPath('tanggal_sampai', '2026-12-20')
        ->assertJsonPath('periode_label', '10/12/2026 - 20/12/2026');

    $captured = capturePdfView(function () use ($fx) {
        $this->actingAs($fx['guru'])->get(route('monitoring.aktivitas-siswa.pdf', [
            'tanggal_dari' => '2026-12-10',
            'tanggal_sampai' => '2026-12-20',
        ]))->assertOk();
    });

    expect($captured['view'])->toBe('pdf.monitoring-aktivitas-siswa')
        ->and($captured['data']['filters']['tanggal_dari'])->toBe('2026-12-10')
        ->and($captured['data']['filters']['tanggal_sampai'])->toBe('2026-12-20')
        ->and($captured['data']['filters']['periode_label'])->toBe('10/12/2026 - 20/12/2026')
        ->and($captured['data']['aktivitas']->pluck('id')->all())->toBe([
            $fx['inRangeEnd']->id,
            $fx['inRangeMid']->id,
            $fx['inRangeStart']->id,
        ]);
});

// Skenario 2 (inti bug MR-02): Tanggal terbalik (20-10 Des 2026) wajib dinormalisasi menjadi 10-20 Des 2026
// agar identik dengan Skenario 1 di halaman index, tautan Export PDF, respons search JSON, dan tampilan PDF.
it('menormalkan tanggal terbalik 20-10 Desember agar identik dengan 10-20 Desember di halaman, search, dan PDF', function () {
    $fx = seedMonitoringFixture();

    $indexResponse = $this->actingAs($fx['guru'])->get(route('monitoring.aktivitas-siswa.index', [
        'tanggal_dari' => '2026-12-20',
        'tanggal_sampai' => '2026-12-10',
    ]));

    $indexResponse->assertOk();
    $indexResponse->assertViewHas('filters', function (array $filters) {
        return $filters['tanggal_dari'] === '2026-12-10'
            && $filters['tanggal_sampai'] === '2026-12-20'
            && $filters['periode_label'] === '10/12/2026 - 20/12/2026';
    });
    $indexResponse->assertViewHas('aktivitas', function ($aktivitas) use ($fx) {
        return $aktivitas->pluck('id')->all() === [
            $fx['inRangeEnd']->id,
            $fx['inRangeMid']->id,
            $fx['inRangeStart']->id,
        ];
    });
    $indexResponse->assertSee('tanggal_dari=2026-12-10&amp;tanggal_sampai=2026-12-20', false);

    $searchResponse = $this->actingAs($fx['guru'])->getJson(route('monitoring.aktivitas-siswa.search', [
        'tanggal_dari' => '2026-12-20',
        'tanggal_sampai' => '2026-12-10',
    ]));

    $searchResponse->assertOk()
        ->assertJsonPath('tanggal_dari', '2026-12-10')
        ->assertJsonPath('tanggal_sampai', '2026-12-20')
        ->assertJsonPath('periode_label', '10/12/2026 - 20/12/2026');

    $captured = capturePdfView(function () use ($fx) {
        $this->actingAs($fx['guru'])->get(route('monitoring.aktivitas-siswa.pdf', [
            'tanggal_dari' => '2026-12-20',
            'tanggal_sampai' => '2026-12-10',
        ]))->assertOk();
    });

    expect($captured['data']['filters']['tanggal_dari'])->toBe('2026-12-10')
        ->and($captured['data']['filters']['tanggal_sampai'])->toBe('2026-12-20')
        ->and($captured['data']['filters']['periode_label'])->toBe('10/12/2026 - 20/12/2026')
        ->and($captured['data']['aktivitas']->pluck('id')->all())->toBe([
            $fx['inRangeEnd']->id,
            $fx['inRangeMid']->id,
            $fx['inRangeStart']->id,
        ]);

    $pdfHtml = view('pdf.monitoring-aktivitas-siswa', $captured['data'])->render();
    expect($pdfHtml)
        ->toContain('10/12/2026 - 20/12/2026')
        ->toContain('Dari: 2026-12-10')
        ->toContain('Sampai: 2026-12-20');
});

// Skenario 3: Hanya tanggal awal diisi -> tampilkan semua data mulai tanggal tersebut ke atas tanpa error.
it('berjalan normal ketika hanya tanggal awal yang diisi', function () {
    $fx = seedMonitoringFixture();

    $indexResponse = $this->actingAs($fx['guru'])->get(route('monitoring.aktivitas-siswa.index', [
        'tanggal_dari' => '2026-12-15',
    ]));

    $indexResponse->assertOk();
    $indexResponse->assertViewHas('filters', function (array $filters) {
        return $filters['tanggal_dari'] === '2026-12-15'
            && $filters['tanggal_sampai'] === null
            && $filters['periode_label'] === 'Mulai 15/12/2026';
    });
    $indexResponse->assertViewHas('aktivitas', function ($aktivitas) use ($fx) {
        return $aktivitas->pluck('id')->all() === [
            $fx['afterRange']->id,
            $fx['inRangeEnd']->id,
            $fx['inRangeMid']->id,
        ];
    });

    $captured = capturePdfView(function () use ($fx) {
        $this->actingAs($fx['guru'])->get(route('monitoring.aktivitas-siswa.pdf', [
            'tanggal_dari' => '2026-12-15',
        ]))->assertOk();
    });

    expect($captured['data']['filters']['tanggal_dari'])->toBe('2026-12-15')
        ->and($captured['data']['filters']['tanggal_sampai'])->toBeNull()
        ->and($captured['data']['filters']['periode_label'])->toBe('Mulai 15/12/2026')
        ->and($captured['data']['aktivitas']->pluck('id')->all())->toBe([
            $fx['afterRange']->id,
            $fx['inRangeEnd']->id,
            $fx['inRangeMid']->id,
        ]);
});

// Skenario 4: Tanpa filter tanggal -> tampilkan seluruh data ("Semua periode"),
// sekaligus memastikan filter lain (q, greenhouse_id, jenis_aktivitas_id) tetap berjalan normal bersama normalisasi tanggal.
it('berjalan normal tanpa filter tanggal dan mempertahankan filter lain', function () {
    $fx = seedMonitoringFixture();

    $noFilterResponse = $this->actingAs($fx['guru'])->get(route('monitoring.aktivitas-siswa.index'));
    $noFilterResponse->assertOk();
    $noFilterResponse->assertViewHas('filters', function (array $filters) {
        return $filters['tanggal_dari'] === null
            && $filters['tanggal_sampai'] === null
            && $filters['periode_label'] === 'Semua periode';
    });
    $noFilterResponse->assertViewHas('aktivitas', fn ($aktivitas) => $aktivitas->count() === 5);

    $combinedResponse = $this->actingAs($fx['guru'])->get(route('monitoring.aktivitas-siswa.index', [
        'q' => 'Siswa Uji Dua',
        'greenhouse_id' => $fx['gh2']->id,
        'jenis_aktivitas_id' => $fx['jenisPanen']->id,
        'tanggal_dari' => '2026-12-20',
        'tanggal_sampai' => '2026-12-10',
    ]));

    $combinedResponse->assertOk();
    $combinedResponse->assertViewHas('filters', function (array $filters) use ($fx) {
        return $filters['q'] === 'Siswa Uji Dua'
            && $filters['greenhouse_id'] === $fx['gh2']->id
            && $filters['jenis_aktivitas_id'] === $fx['jenisPanen']->id
            && $filters['tanggal_dari'] === '2026-12-10'
            && $filters['tanggal_sampai'] === '2026-12-20';
    });
    $combinedResponse->assertViewHas('aktivitas', function ($aktivitas) use ($fx) {
        return $aktivitas->pluck('id')->all() === [$fx['inRangeMid']->id];
    });
});

// Skenario tambahan (edge case): hanya tanggal akhir diisi dan input tanggal invalid (mis. 2026-02-31)
// harus ditangani aman tanpa bergeser ke tanggal lain atau memicu error.
it('menangani hanya tanggal akhir dan mengabaikan format tanggal tidak valid', function () {
    $fx = seedMonitoringFixture();

    $endOnlyResponse = $this->actingAs($fx['guru'])->get(route('monitoring.aktivitas-siswa.index', [
        'tanggal_sampai' => '2026-12-10',
    ]));

    $endOnlyResponse->assertOk();
    $endOnlyResponse->assertViewHas('filters', function (array $filters) {
        return $filters['tanggal_dari'] === null
            && $filters['tanggal_sampai'] === '2026-12-10'
            && $filters['periode_label'] === 'Sampai 10/12/2026';
    });
    $endOnlyResponse->assertViewHas('aktivitas', function ($aktivitas) use ($fx) {
        return $aktivitas->pluck('id')->all() === [
            $fx['inRangeStart']->id,
            $fx['beforeRange']->id,
        ];
    });

    $invalidDateResponse = $this->actingAs($fx['guru'])->get(route('monitoring.aktivitas-siswa.index', [
        'tanggal_dari' => '2026-02-31',
        'tanggal_sampai' => 'bukan-tanggal',
    ]));

    $invalidDateResponse->assertOk();
    $invalidDateResponse->assertViewHas('filters', function (array $filters) {
        return $filters['tanggal_dari'] === null
            && $filters['tanggal_sampai'] === null
            && $filters['periode_label'] === 'Semua periode';
    });
    $invalidDateResponse->assertViewHas('aktivitas', fn ($aktivitas) => $aktivitas->count() === 5);
});
