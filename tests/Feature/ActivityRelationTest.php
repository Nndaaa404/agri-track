<?php

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

// MR-08: tanaman pada aktivitas praktik harus berasal dari greenhouse yang dipilih.

uses(RefreshDatabase::class);

beforeEach(function () {
    // Supaya tes tetap jalan di clone baru yang belum menjalankan npm run build.
    $this->withoutVite();

    $this->greenhouseA = Greenhouse::create(['nama_greenhouse' => 'Greenhouse A']);
    $this->greenhouseB = Greenhouse::create(['nama_greenhouse' => 'Greenhouse B']);

    $tanam = fn (Greenhouse $greenhouse, string $nama) => Tanaman::create([
        'greenhouse_id' => $greenhouse->id,
        'nama_tanaman' => $nama,
        'varietas' => 'Varietas Uji',
    ]);
    $this->tanamanA = $tanam($this->greenhouseA, 'Tanaman A');
    $this->tanamanA2 = $tanam($this->greenhouseA, 'Tanaman A kedua');
    $this->tanamanB = $tanam($this->greenhouseB, 'Tanaman B');

    $this->penyiraman = JenisAktivitas::create(['nama_aktivitas' => 'Penyiraman', 'butuh_tanaman' => true]);
    $this->pembersihan = JenisAktivitas::create(['nama_aktivitas' => 'Pembersihan Greenhouse', 'butuh_tanaman' => false]);

    $this->isian = [
        'greenhouse_id' => $this->greenhouseA->id,
        'jenis_aktivitas_id' => $this->penyiraman->id,
        'tanaman_id' => $this->tanamanA->id,
        'tanggal' => '2026-12-20',
        'deskripsi' => 'Kiriman baru',
    ];

    $siswa = User::factory()->create(['role' => 'siswa']);
    $this->actingAs($siswa);

    $this->dataLama = AktivitasPraktik::create([
        ...$this->isian,
        'user_id' => $siswa->id,
        'deskripsi' => 'Data lama',
    ]);

    // Isian yang sama dikirim langsung ke tambah atau edit, tanpa melewati form.
    $this->kirim = fn (string $aksi, array $isian) => $aksi === 'tambah'
        ? $this->post(route('aktivitas.store'), $isian)
        : $this->put(route('aktivitas.update', $this->dataLama), $isian);

    $this->isiTabel = fn () => DB::table('aktivitas_praktik')->orderBy('id')->get()->toArray();
});

dataset('aksi', ['tambah', 'edit']);

test('semua tanaman di greenhouse yang dipilih diterima', function (string $aksi, string $greenhouse, string $tanaman) {
    ($this->kirim)($aksi, [
        ...$this->isian,
        'greenhouse_id' => $this->{$greenhouse}->id,
        'tanaman_id' => $this->{$tanaman}->id,
    ])->assertSessionHasNoErrors()->assertRedirect(route('aktivitas.index'));

    $this->assertDatabaseHas('aktivitas_praktik', [
        'deskripsi' => 'Kiriman baru',
        'greenhouse_id' => $this->{$greenhouse}->id,
        'tanaman_id' => $this->{$tanaman}->id,
    ]);
})->with('aksi')->with([
    'tanaman pertama di A' => ['greenhouseA', 'tanamanA'],
    'tanaman kedua di A' => ['greenhouseA', 'tanamanA2'],
    'tanaman di B' => ['greenhouseB', 'tanamanB'],
]);

test('tanaman dari greenhouse lain ditolak tanpa mengubah data', function (string $aksi) {
    $sebelum = ($this->isiTabel)();

    ($this->kirim)($aksi, [...$this->isian, 'greenhouse_id' => $this->greenhouseB->id])
        ->assertSessionHasErrors(['tanaman_id' => 'Tanaman tidak terdaftar di greenhouse yang dipilih.']);

    expect(($this->isiTabel)())->toEqual($sebelum);
})->with('aksi');

test('ID yang tidak tersedia ditolak tanpa mengubah data', function (string $aksi, string $kolom, int|string $id) {
    $sebelum = ($this->isiTabel)();

    ($this->kirim)($aksi, [...$this->isian, $kolom => $id])->assertSessionHasErrors($kolom);

    expect(($this->isiTabel)())->toEqual($sebelum);
})->with('aksi')->with(['greenhouse_id', 'jenis_aktivitas_id', 'tanaman_id'])->with([
    'ID fiktif' => 999999,
    'bukan angka' => 'abc',
]);

test('tanaman tetap wajib untuk jenis yang membutuhkannya', function (string $aksi) {
    $sebelum = ($this->isiTabel)();

    ($this->kirim)($aksi, [...$this->isian, 'tanaman_id' => ''])->assertSessionHasErrors('tanaman_id');

    expect(($this->isiTabel)())->toEqual($sebelum);
})->with('aksi');

test('jenis yang tidak membutuhkan tanaman tersimpan tanpa tanaman', function (string $aksi, bool $tanamanDikirim) {
    $isian = [...$this->isian, 'jenis_aktivitas_id' => $this->pembersihan->id];

    if (! $tanamanDikirim) {
        // Form menonaktifkan pilihan tanaman, jadi browser tidak mengirim tanaman_id sama sekali.
        unset($isian['tanaman_id']);
        $isian['greenhouse_id'] = $this->greenhouseB->id;
    }

    ($this->kirim)($aksi, $isian)->assertSessionHasNoErrors()->assertRedirect(route('aktivitas.index'));

    $this->assertDatabaseHas('aktivitas_praktik', [
        'deskripsi' => 'Kiriman baru',
        'greenhouse_id' => $isian['greenhouse_id'],
        'tanaman_id' => null,
    ]);
})->with('aksi')->with([
    'tanaman tidak dikirim, greenhouse diganti' => false,
    'tanaman ikut dikirim' => true,
]);

test('data lama yang terlanjur silang hanya berubah setelah pasangannya diperbaiki', function () {
    $this->dataLama->update(['greenhouse_id' => $this->greenhouseB->id]);
    $sebelum = ($this->isiTabel)();
    $pasanganLama = [...$this->isian, 'greenhouse_id' => $this->greenhouseB->id];

    $this->get(route('aktivitas.edit', $this->dataLama))->assertOk();
    ($this->kirim)('edit', $pasanganLama)->assertSessionHasErrors('tanaman_id');
    expect(($this->isiTabel)())->toEqual($sebelum);

    ($this->kirim)('edit', [...$pasanganLama, 'tanaman_id' => $this->tanamanB->id])->assertSessionHasNoErrors();
    expect($this->dataLama->fresh()->tanaman_id)->toBe($this->tanamanB->id);
});
