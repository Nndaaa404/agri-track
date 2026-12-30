<?php

use App\Models\Greenhouse;
use App\Models\Tanaman;
use App\Models\User;

beforeEach(function () {
    expect(app()->environment('testing'))->toBeTrue()
        ->and(config('database.default'))->toBe('sqlite')
        ->and(config('database.connections.sqlite.database'))->toBe(':memory:')
        ->and(config('database.connections.sqlite.url'))->toBeEmpty();

    $this->artisan('migrate')->assertExitCode(0);
    $this->actingAs(User::factory()->create(['role' => 'guru', 'must_change_password' => false]));

    $this->original = [
        'greenhouse_id' => Greenhouse::create(['nama_greenhouse' => 'Lokasi A'])->id,
        'nama_tanaman' => 'Tomat',
        'varietas' => 'Cherry',
    ];
    $this->plant = Tanaman::create($this->original);
    $this->payload = [
        'greenhouse_id' => Greenhouse::create(['nama_greenhouse' => 'Lokasi B'])->id,
        'nama_tanaman' => 'Cabai',
        'varietas' => 'Rawit',
    ];
});

test('MR-06 tambah dan edit mempertahankan data, redirect dan pesan sukses', function (string $role) {
    if ($role === 'admin') {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'must_change_password' => false]));
    }

    $this->post(route('tanaman.store'), $this->payload)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('tanaman.index'))
        ->assertSessionHas('success', 'Data tanaman berhasil ditambahkan.');
    $this->assertDatabaseCount('tanaman', 2);
    $this->assertDatabaseHas('tanaman', $this->payload);

    $updated = array_replace($this->payload, ['varietas' => 'Keriting']);
    $this->put(route('tanaman.update', $this->plant), $updated)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('tanaman.index'))
        ->assertSessionHas('success', 'Data tanaman berhasil diperbarui.');
    $this->assertDatabaseCount('tanaman', 2);
    $this->assertDatabaseHas('tanaman', ['id' => $this->plant->id] + $updated);
})->with(['guru', 'admin']);

test('MR-06 batas 255 karakter diterima untuk nama dan varietas', function () {
    $data = array_replace($this->payload, [
        'nama_tanaman' => str_repeat('a', 255),
        'varietas' => str_repeat('b', 255),
    ]);
    $this->post(route('tanaman.store'), $data)->assertSessionHasNoErrors()->assertRedirect(route('tanaman.index'));
    $this->assertDatabaseHas('tanaman', $data);
    $this->put(route('tanaman.update', $this->plant), $data)->assertSessionHasNoErrors()->assertRedirect(route('tanaman.index'));
    $this->assertDatabaseHas('tanaman', ['id' => $this->plant->id] + $data);
    $this->assertDatabaseCount('tanaman', 2);
});

test('MR-06 input tidak valid ditolak tanpa menambah atau mengubah tanaman', function (string $field, mixed $value) {
    $data = array_replace($this->payload, [$field => $value]);
    $this->postJson(route('tanaman.store'), $data)->assertUnprocessable()->assertJsonValidationErrors($field);
    $this->assertDatabaseCount('tanaman', 1);
    $this->putJson(route('tanaman.update', $this->plant), $data)->assertUnprocessable()->assertJsonValidationErrors($field);
    $this->assertDatabaseHas('tanaman', ['id' => $this->plant->id] + $this->original);
    $this->assertDatabaseCount('tanaman', 1);
})->with([
    'greenhouse kosong' => ['greenhouse_id', null],
    'greenhouse tidak ada' => ['greenhouse_id', 999999],
    'nama kosong' => ['nama_tanaman', ''],
    'varietas kosong' => ['varietas', ''],
    'nama 256 karakter' => ['nama_tanaman', str_repeat('a', 256)],
    'varietas 256 karakter' => ['varietas', str_repeat('b', 256)],
    'nama bukan teks' => ['nama_tanaman', 123],
    'varietas bukan teks' => ['varietas', 123],
]);

test('MR-06 siswa tidak dapat menambah atau mengedit tanaman', function () {
    $this->actingAs(User::factory()->create(['role' => 'siswa', 'must_change_password' => false]));
    $this->post(route('tanaman.store'), $this->payload)->assertForbidden();
    $this->put(route('tanaman.update', $this->plant), $this->payload)->assertForbidden();
    $this->assertDatabaseCount('tanaman', 1);
    $this->assertDatabaseHas('tanaman', ['id' => $this->plant->id] + $this->original);
});
