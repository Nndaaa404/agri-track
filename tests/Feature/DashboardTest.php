<?php

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Models\Tanaman;
use App\Models\User;
use App\Services\OpenWeatherMapService;
use Database\Seeders\AktivitasPraktikSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Pastikan pengujian tidak menyentuh file SQLite pengguna dan tidak memanggil API cuaca nyata.
    expect(app()->environment('testing'))->toBeTrue()
        ->and(config('database.default'))->toBe('sqlite')
        ->and(config('database.connections.sqlite.database'))->toBe(':memory:')
        ->and(config('database.connections.sqlite.url'))->toBeEmpty();

    $this->withoutVite();
    Http::preventStrayRequests();

    $this->mock(OpenWeatherMapService::class, function ($mock) {
        $mock->shouldReceive('getCurrentWeather')
            ->zeroOrMoreTimes()
            ->andReturn(null);
    });
});

test('dashboard AT26 menampilkan cakupan dan total panen yang tepat untuk guru, siswa, dan admin', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(AktivitasPraktikSeeder::class);
    // Akun hasil DatabaseSeeder mewajibkan ganti password; nonaktifkan hanya di SQLite :memory: setelah seed selesai.
    DB::table('users')->update(['must_change_password' => false]);

    $guru = User::query()->where('role', 'guru')->first()
        ?? User::factory()->create(['role' => 'guru']);

    $guruResponse = $this->actingAs($guru)->get(route('dashboard'))->assertOk();
    $guruResponse->assertViewHas('dashboardRole', 'guru')
        ->assertViewHas('card1Label', 'Total Panen Siswa (kg)')
        ->assertViewHas('card1Value', '13')
        ->assertViewHas('card2Label', 'Jumlah Siswa')
        ->assertViewHas('card2Value', 3)
        ->assertViewHas('card3Label', 'Aktivitas Siswa')
        ->assertViewHas('card3Value', 60)
        ->assertViewHas('adminTotalTanaman', null)
        ->assertViewHas('adminTotalGreenhouse', null)
        ->assertViewHas('adminTotalJenisAktivitas', null)
        ->assertViewHas('adminTotalAktivitas', null)
        ->assertViewHas('latestTanaman', fn ($items) => $items->isEmpty())
        ->assertViewHas('latestUsers', fn ($items) => $items->isEmpty())
        ->assertViewHas('latestAktivitas', fn ($items) => $items->count() === 10
            && $items->every(fn ($row) => $row->user?->role === 'siswa'));

    foreach (['ahmad' => '4', 'siti' => '4', 'budi' => '5'] as $name => $expectedKg) {
        $siswa = User::query()->where('email', $name.'@agritrack.com')->firstOrFail();

        $siswaResponse = $this->actingAs($siswa)->get(route('dashboard'))->assertOk();
        $siswaResponse->assertViewHas('dashboardRole', 'siswa')
            ->assertViewHas('card1Label', 'Total Panen Saya (kg)')
            ->assertViewHas('card1Value', $expectedKg)
            ->assertViewHas('card2Label', 'Aktivitas Saya')
            ->assertViewHas('card2Value', 20)
            ->assertViewHas('card3Label', 'Greenhouse')
            ->assertViewHas('card3Value', Greenhouse::query()->count())
            ->assertViewHas('latestAktivitas', fn ($items) => $items->count() === 10
                && $items->every(fn ($row) => $row->user_id === $siswa->id));
    }

    $admin = User::query()->where('role', 'admin')->first()
        ?? User::factory()->create(['role' => 'admin']);

    $adminResponse = $this->actingAs($admin)->get(route('dashboard'))->assertOk();
    $adminResponse->assertViewHas('dashboardRole', 'admin')
        ->assertViewHas('card1Label', 'Total Panen (kg)')
        ->assertViewHas('card1Value', '13')
        ->assertViewHas('card2Label', 'Jumlah Guru')
        ->assertViewHas('card2Value', User::query()->where('role', 'guru')->count())
        ->assertViewHas('card3Label', 'Jumlah Siswa')
        ->assertViewHas('card3Value', 3)
        ->assertViewHas('adminTotalTanaman', Tanaman::query()->count())
        ->assertViewHas('adminTotalGreenhouse', Greenhouse::query()->count())
        ->assertViewHas('adminTotalJenisAktivitas', JenisAktivitas::query()->count())
        ->assertViewHas('adminTotalAktivitas', 60)
        ->assertViewHas('latestTanaman', fn ($items) => $items->count() === 5)
        ->assertViewHas('latestUsers', fn ($items) => $items->count() === 5)
        ->assertViewHas('latestAktivitas', fn ($items) => $items->count() === 5);
});

test('dashboard menampilkan total 125 g + 5 g sebagai 0,13 tanpa mencampur cakupan antar peran', function () {
    $greenhouse = Greenhouse::create(['nama_greenhouse' => 'GH Uji']);
    $tanaman = Tanaman::create([
        'greenhouse_id' => $greenhouse->id,
        'nama_tanaman' => 'Cabai',
        'varietas' => 'Rawit',
    ]);
    $panen = JenisAktivitas::create([
        'nama_aktivitas' => 'Panen',
        'butuh_tanaman' => true,
        'is_panen' => true,
    ]);
    $nonPanen = JenisAktivitas::create([
        'nama_aktivitas' => 'Penyiraman',
        'butuh_tanaman' => true,
        'is_panen' => false,
    ]);

    $siswaA = User::factory()->create(['role' => 'siswa']);
    $siswaB = User::factory()->create(['role' => 'siswa']);
    $guru = User::factory()->create(['role' => 'guru']);
    $admin = User::factory()->create(['role' => 'admin']);

    // 125 g + 5 g milik siswa A = 0,13 kg.
    $a1 = AktivitasPraktik::create([
        'user_id' => $siswaA->id,
        'greenhouse_id' => $greenhouse->id,
        'jenis_aktivitas_id' => $panen->id,
        'tanaman_id' => $tanaman->id,
        'tanggal' => '2026-12-20',
        'deskripsi' => 'Panen A 125g',
        'jumlah_panen' => 0.125,
        'satuan' => 'kg',
    ]);
    $a2 = AktivitasPraktik::create([
        'user_id' => $siswaA->id,
        'greenhouse_id' => $greenhouse->id,
        'jenis_aktivitas_id' => $panen->id,
        'tanaman_id' => $tanaman->id,
        'tanggal' => '2026-12-21',
        'deskripsi' => 'Panen A 5g',
        'jumlah_panen' => 0.005,
        'satuan' => 'kg',
    ]);
    $aNonPanen = AktivitasPraktik::create([
        'user_id' => $siswaA->id,
        'greenhouse_id' => $greenhouse->id,
        'jenis_aktivitas_id' => $nonPanen->id,
        'tanaman_id' => $tanaman->id,
        'tanggal' => '2026-12-22',
        'deskripsi' => 'Siram A',
        'jumlah_panen' => null,
        'satuan' => null,
    ]);

    // Milik siswa B: 1 kg.
    $b1 = AktivitasPraktik::create([
        'user_id' => $siswaB->id,
        'greenhouse_id' => $greenhouse->id,
        'jenis_aktivitas_id' => $panen->id,
        'tanaman_id' => $tanaman->id,
        'tanggal' => '2026-12-22',
        'deskripsi' => 'Panen B 1kg',
        'jumlah_panen' => 1.0,
        'satuan' => 'kg',
    ]);

    // Milik guru (non-siswa): 2 kg — tidak boleh masuk hitungan guru/siswa, harus masuk admin.
    $g1 = AktivitasPraktik::create([
        'user_id' => $guru->id,
        'greenhouse_id' => $greenhouse->id,
        'jenis_aktivitas_id' => $panen->id,
        'tanaman_id' => $tanaman->id,
        'tanggal' => '2026-12-23',
        'deskripsi' => 'Panen Guru 2kg',
        'jumlah_panen' => 2.0,
        'satuan' => 'kg',
    ]);

    $this->actingAs($siswaA)->get(route('dashboard'))
        ->assertOk()
        ->assertSeeInOrder(['Total Panen Saya (kg)', '>0,13<'], false)
        ->assertViewHas('card1Value', '0,13')
        ->assertViewHas('card2Value', 3)
        ->assertViewHas('latestAktivitas', fn ($items) => $items->pluck('id')->sort()->values()->all() === collect([$a1->id, $a2->id, $aNonPanen->id])->sort()->values()->all())
        ->assertDontSeeText('Panen B 1kg')
        ->assertDontSeeText('Panen Guru 2kg');

    $this->actingAs($siswaB)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('card1Value', '1')
        ->assertViewHas('card2Value', 1)
        ->assertViewHas('latestAktivitas', fn ($items) => $items->pluck('id')->all() === [$b1->id])
        ->assertDontSeeText('Panen A 125g');

    $this->actingAs($guru)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('card1Value', '1,13')
        ->assertViewHas('card2Value', 2)
        ->assertViewHas('card3Value', 4)
        ->assertViewHas('latestAktivitas', fn ($items) => $items->pluck('id')->doesntContain($g1->id) && $items->count() === 4);

    $this->actingAs($admin)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('card1Value', '3,13')
        ->assertViewHas('card2Value', 1)
        ->assertViewHas('card3Value', 2)
        ->assertViewHas('adminTotalAktivitas', 5)
        ->assertViewHas('latestAktivitas', fn ($items) => $items->count() === 5);
});

test('dashboard menangani data kosong untuk admin, guru, dan siswa', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('card1Value', '0')
        ->assertViewHas('card2Value', 0)
        ->assertViewHas('card3Value', 0)
        ->assertViewHas('adminTotalTanaman', 0)
        ->assertViewHas('adminTotalGreenhouse', 0)
        ->assertViewHas('adminTotalJenisAktivitas', 0)
        ->assertViewHas('adminTotalAktivitas', 0)
        ->assertViewHas('latestTanaman', fn ($items) => $items->isEmpty())
        ->assertViewHas('latestUsers', fn ($items) => $items->pluck('id')->all() === [$admin->id])
        ->assertViewHas('latestAktivitas', fn ($items) => $items->isEmpty());

    $guru = User::factory()->create(['role' => 'guru']);
    $this->actingAs($guru)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('card1Value', '0')
        ->assertViewHas('card2Value', 0)
        ->assertViewHas('card3Value', 0)
        ->assertViewHas('latestAktivitas', fn ($items) => $items->isEmpty())
        ->assertViewHas('adminTotalTanaman', null);

    $siswa = User::factory()->create(['role' => 'siswa']);
    $this->actingAs($siswa)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('card1Value', '0')
        ->assertViewHas('card2Value', 0)
        ->assertViewHas('card3Value', 0)
        ->assertViewHas('latestAktivitas', fn ($items) => $items->isEmpty())
        ->assertViewHas('adminTotalAktivitas', null);
});

test('dashboard mengurutkan data terbaru dan menerapkan batas daftar admin 5 serta guru dan siswa 10', function () {
    $greenhouse = Greenhouse::create(['nama_greenhouse' => 'GH Urut']);
    $jenis = JenisAktivitas::create([
        'nama_aktivitas' => 'Monitoring',
        'butuh_tanaman' => false,
        'is_panen' => false,
    ]);

    $admin = User::factory()->create(['role' => 'admin']);
    DB::table('users')->where('id', $admin->id)->update(['created_at' => '2026-12-01 08:00:00']);

    $guru = User::factory()->create(['role' => 'guru']);
    DB::table('users')->where('id', $guru->id)->update(['created_at' => '2026-12-02 08:00:00']);

    $siswa = User::factory()->create(['role' => 'siswa']);
    DB::table('users')->where('id', $siswa->id)->update(['created_at' => '2026-12-03 08:00:00']);

    $userIdsByCreated = [];
    for ($i = 1; $i <= 6; $i++) {
        $extra = User::factory()->create(['role' => 'siswa']);
        DB::table('users')->where('id', $extra->id)->update([
            'created_at' => sprintf('2026-12-%02d 09:00:00', 3 + $i),
        ]);
        $userIdsByCreated[] = $extra->id;
    }

    $tanamanIdsByCreated = [];
    for ($i = 1; $i <= 7; $i++) {
        $tanaman = Tanaman::create([
            'greenhouse_id' => $greenhouse->id,
            'nama_tanaman' => 'Tanaman '.$i,
            'varietas' => 'Var '.$i,
        ]);
        DB::table('tanaman')->where('id', $tanaman->id)->update([
            'created_at' => sprintf('2026-12-%02d 10:00:00', $i),
        ]);
        $tanamanIdsByCreated[] = $tanaman->id;
    }

    // Buat 12 aktivitas siswa dengan tanggal sama pada 2026-12-20 untuk dua item terbaru agar urutan created_at teruji.
    $aktivitasIds = [];
    for ($i = 1; $i <= 12; $i++) {
        $tanggal = $i === 11 || $i === 12 ? '2026-12-20' : sprintf('2026-12-%02d', $i);
        $row = AktivitasPraktik::create([
            'user_id' => $siswa->id,
            'greenhouse_id' => $greenhouse->id,
            'jenis_aktivitas_id' => $jenis->id,
            'tanggal' => $tanggal,
            'deskripsi' => 'Aktivitas '.$i,
        ]);
        DB::table('aktivitas_praktik')->where('id', $row->id)->update([
            'created_at' => sprintf('2026-12-20 %02d:00:00', $i),
        ]);
        $aktivitasIds[] = $row->id;
    }

    // Tambahkan 1 aktivitas guru paling baru — harus muncul di admin, bukan guru/siswa.
    $guruRow = AktivitasPraktik::create([
        'user_id' => $guru->id,
        'greenhouse_id' => $greenhouse->id,
        'jenis_aktivitas_id' => $jenis->id,
        'tanggal' => '2026-12-25',
        'deskripsi' => 'Aktivitas Guru Terbaru',
    ]);
    DB::table('aktivitas_praktik')->where('id', $guruRow->id)->update([
        'created_at' => '2026-12-25 12:00:00',
    ]);

    $expectedTop10Siswa = array_reverse(array_slice($aktivitasIds, 2)); // 12, 11, 10, ..., 3
    $expectedTop5AdminAktivitas = [$guruRow->id, ...array_slice($expectedTop10Siswa, 0, 4)];
    $expectedTop5Tanaman = array_reverse(array_slice($tanamanIdsByCreated, 2));
    $expectedTop5Users = array_reverse(array_slice($userIdsByCreated, 1));

    $this->actingAs($admin)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('latestTanaman', fn ($items) => $items->pluck('id')->all() === $expectedTop5Tanaman)
        ->assertViewHas('latestUsers', fn ($items) => $items->pluck('id')->all() === $expectedTop5Users)
        ->assertViewHas('latestAktivitas', fn ($items) => $items->pluck('id')->all() === $expectedTop5AdminAktivitas);

    $this->actingAs($guru)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('latestAktivitas', fn ($items) => $items->pluck('id')->all() === $expectedTop10Siswa);

    $this->actingAs($siswa)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('latestAktivitas', fn ($items) => $items->pluck('id')->all() === $expectedTop10Siswa);
});

test('dashboard controller tetap memanggil OpenWeatherMapService dan meneruskan weatherCurrent ke view', function () {
    $this->mock(OpenWeatherMapService::class, function ($mock) {
        $mock->shouldReceive('getCurrentWeather')
            ->once()
            ->andReturn(null);
    });

    $siswa = User::factory()->create(['role' => 'siswa']);

    $this->actingAs($siswa)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('weatherCurrent', null);
});
