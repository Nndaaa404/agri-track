<?php

use Database\Seeders\AktivitasPraktikSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    // Jangan jalankan migrasi atau seeder pada berkas SQLite milik pengguna.
    expect(app()->environment('testing'))->toBeTrue()
        ->and(config('database.default'))->toBe('sqlite')
        ->and(config('database.connections.sqlite.database'))->toBe(':memory:')
        ->and(config('database.connections.sqlite.url'))->toBeEmpty();

    $this->artisan('migrate')->assertExitCode(0);
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
});

test('AT26 menghasilkan data lintas siswa dan tidak menggandakan baris', function () {
    $this->seed(AktivitasPraktikSeeder::class);
    $rows = DB::table('aktivitas_praktik')->orderBy('id')->get();
    expect($rows)->toHaveCount(60)
        ->and($rows->whereNotNull('jumlah_panen'))->toHaveCount(15)
        ->and($rows->unique('greenhouse_id'))->toHaveCount(8)
        ->and($rows->unique('jenis_aktivitas_id'))->toHaveCount(19)
        ->and($rows->whereNotNull('tanaman_id')->unique('tanaman_id'))->toHaveCount(21);

    $grams = fn ($items) => (int) round($items->sum('jumlah_panen') * 1000);
    foreach (['ahmad' => 4000, 'siti' => 4000, 'budi' => 5000] as $name => $weight) {
        $user = DB::table('users')->where('email', $name.'@agritrack.com')->value('id');
        $group = $rows->where('user_id', $user);
        expect($group)->toHaveCount(20)->and($grams($group))->toBe($weight);
    }

    $period = $rows->whereBetween('tanggal', ['2026-12-10', '2026-12-20']);
    expect($period)->toHaveCount(21)->and($grams($period))->toBe(4450);
    $this->seed(AktivitasPraktikSeeder::class);
    expect(DB::table('aktivitas_praktik')->orderBy('id')->get()->toJson())->toBe($rows->toJson());
});

test('AT26 mempertahankan perubahan anggota dan menolak data campuran', function () {
    $this->seed(AktivitasPraktikSeeder::class);
    $id = DB::table('aktivitas_praktik')->min('id');
    DB::table('aktivitas_praktik')->where('id', $id)->update(['deskripsi' => 'Edit anggota']);
    expect(fn () => (new AktivitasPraktikSeeder)->run())->toThrow(RuntimeException::class, 'Isi aktivitas berbeda');
    $this->assertDatabaseHas('aktivitas_praktik', ['id' => $id, 'deskripsi' => 'Edit anggota']);
    DB::table('aktivitas_praktik')->where('id', $id)->delete();
    expect(fn () => (new AktivitasPraktikSeeder)->run())->toThrow(RuntimeException::class, 'Ada aktivitas lain');
    $this->assertDatabaseCount('aktivitas_praktik', 59);
});
