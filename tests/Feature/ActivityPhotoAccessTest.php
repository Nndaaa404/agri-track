<?php

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

// Foto lama hanya boleh diganti oleh siswa pemilik aktivitas.

uses(RefreshDatabase::class);

beforeEach(function () {
    // Supaya tes tetap jalan di clone baru yang belum menjalankan npm run build.
    $this->withoutVite();
    Storage::fake('public');

    $this->isian = [
        'greenhouse_id' => Greenhouse::create(['nama_greenhouse' => 'Greenhouse Uji'])->id,
        'jenis_aktivitas_id' => JenisAktivitas::create([
            'nama_aktivitas' => 'Pembersihan Greenhouse',
            'butuh_tanaman' => false,
        ])->id,
        'tanggal' => '2026-12-20',
        'deskripsi' => 'Hasil edit',
    ];

    $this->pemilik = User::factory()->create(['role' => 'siswa']);
    $this->siswaLain = User::factory()->create(['role' => 'siswa']);

    $this->fotoLama = 'aktivitas_foto/lama.jpg';
    Storage::disk('public')->put($this->fotoLama, 'isi foto lama');
    $this->aktivitas = AktivitasPraktik::create([
        ...$this->isian,
        'user_id' => $this->pemilik->id,
        'deskripsi' => 'Data lama',
        'foto' => $this->fotoLama,
    ]);

    $this->edit = fn (User $pengirim, array $tambahan = []) => $this->actingAs($pengirim)
        ->put(route('aktivitas.update', $this->aktivitas), [...$this->isian, ...$tambahan]);
    $this->fotoBaru = fn () => ['foto' => UploadedFile::fake()->create('baru.jpg', 10, 'image/jpeg')];
});

test('siswa lain ditolak tanpa menghapus foto dan data pemilik', function (bool $denganFoto) {
    ($this->edit)($this->siswaLain, $denganFoto ? ($this->fotoBaru)() : [])->assertForbidden();

    expect(Storage::disk('public')->allFiles())->toBe([$this->fotoLama])
        ->and($this->aktivitas->fresh()->foto)->toBe($this->fotoLama)
        ->and($this->aktivitas->fresh()->deskripsi)->toBe('Data lama');
})->with(['dengan foto baru' => true, 'tanpa foto' => false]);

test('pemilik tetap dapat mengganti foto', function () {
    ($this->edit)($this->pemilik, ($this->fotoBaru)())->assertRedirect(route('aktivitas.index'));

    $fotoSekarang = $this->aktivitas->fresh()->foto;
    expect($fotoSekarang)->not->toBe($this->fotoLama)
        ->and(Storage::disk('public')->allFiles())->toBe([$fotoSekarang]);
});

test('foto lama tetap ada saat pemilik mengedit tanpa foto baru', function () {
    ($this->edit)($this->pemilik)->assertRedirect(route('aktivitas.index'));

    expect(Storage::disk('public')->allFiles())->toBe([$this->fotoLama])
        ->and($this->aktivitas->fresh()->foto)->toBe($this->fotoLama)
        ->and($this->aktivitas->fresh()->deskripsi)->toBe('Hasil edit');
});
