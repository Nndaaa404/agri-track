<?php

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

// MR-01: berat panen dicatat dengan ketelitian 1 gram dan tidak boleh negatif.

uses(RefreshDatabase::class);

beforeEach(function () {
    // Supaya tes tetap jalan di clone baru yang belum menjalankan npm run build.
    $this->withoutVite();

    $greenhouse = Greenhouse::create(['nama_greenhouse' => 'Greenhouse Uji']);

    $this->isian = [
        'greenhouse_id' => $greenhouse->id,
        'jenis_aktivitas_id' => JenisAktivitas::create([
            'nama_aktivitas' => 'Panen',
            'butuh_tanaman' => true,
            'is_panen' => true,
        ])->id,
        'tanaman_id' => Tanaman::create([
            'greenhouse_id' => $greenhouse->id,
            'nama_tanaman' => 'Tanaman Uji',
            'varietas' => 'Varietas Uji',
        ])->id,
        'tanggal' => '2026-12-20',
        'deskripsi' => 'Data uji',
    ];

    $this->siswa = User::factory()->create(['role' => 'siswa']);
    $this->actingAs($this->siswa);

    $this->tambahPanen = fn (string $jumlah, string $satuan) => $this->post(
        route('aktivitas.store'),
        [...$this->isian, 'jumlah_panen' => $jumlah, 'satuan' => $satuan],
    );

    // Nilai mentah di kolom, tanpa melewati cast model.
    $this->beratDiDatabase = fn () => (float) DB::table('aktivitas_praktik')->value('jumlah_panen');
});

test('berat panen tersimpan utuh sampai 1 gram', function (string $jumlah, string $satuan, float $kg) {
    ($this->tambahPanen)($jumlah, $satuan)->assertRedirect(route('aktivitas.index'));

    expect(($this->beratDiDatabase)())->toBe($kg)
        ->and((float) AktivitasPraktik::sole()->jumlah_panen)->toBe($kg);
})->with([
    '125 g' => ['125', 'g', 0.125],
    '5 g' => ['5', 'g', 0.005],
    '1 g' => ['1', 'g', 0.001],
    '2 ons' => ['2', 'ons', 0.2],
    '0,01 ons' => ['0.01', 'ons', 0.001],
    '1 kg' => ['1', 'kg', 1.0],
    '0,125 kg' => ['0.125', 'kg', 0.125],
]);

test('total 125 g dan 5 g di dashboard adalah 0,130 kg', function () {
    ($this->tambahPanen)('125', 'g');
    ($this->tambahPanen)('5', 'g');

    $this->get(route('dashboard'))->assertSeeInOrder(['Total Panen Saya (kg)', '>0,13<'], false);
});

test('total panen di dashboard ditampilkan sampai 1 gram', function (string $role) {
    ($this->tambahPanen)('125', 'g');

    $this->actingAs($role === 'siswa' ? $this->siswa : User::factory()->create(['role' => $role]))
        ->get(route('dashboard'))
        ->assertSeeInOrder(['Total Panen', '>0,125<'], false);
})->with(['siswa', 'guru', 'admin']);

test('menyimpan ulang form edit tanpa perubahan tidak menggeser berat', function (string $jumlah, string $satuan, float $kg) {
    ($this->tambahPanen)($jumlah, $satuan);
    $aktivitas = AktivitasPraktik::sole();

    $halaman = new DOMDocument;
    @$halaman->loadHTML($this->get(route('aktivitas.edit', $aktivitas))->getContent());
    $xpath = new DOMXPath($halaman);

    $this->put(route('aktivitas.update', $aktivitas), [
        ...$this->isian,
        'jumlah_panen' => $xpath->evaluate('string(//input[@name="jumlah_panen"]/@value)'),
        'satuan' => $xpath->evaluate('string(//select[@name="satuan"]/option[@selected]/@value)'),
    ])->assertRedirect(route('aktivitas.index'));

    expect(($this->beratDiDatabase)())->toBe($kg);
})->with([
    '125 g' => ['125', 'g', 0.125],
    '2 ons' => ['2', 'ons', 0.2],
    '1 kg' => ['1', 'kg', 1.0],
]);

test('berat negatif ditolak saat menambah aktivitas', function () {
    ($this->tambahPanen)('-5', 'kg')->assertSessionHasErrors('jumlah_panen');

    expect(AktivitasPraktik::count())->toBe(0);
});

test('berat negatif ditolak saat mengedit tanpa mengubah data lama', function () {
    ($this->tambahPanen)('1', 'kg');
    $aktivitas = AktivitasPraktik::sole();

    $this->put(route('aktivitas.update', $aktivitas), [
        ...$this->isian,
        'deskripsi' => 'Tidak boleh tersimpan',
        'jumlah_panen' => '-5',
        'satuan' => 'kg',
    ])->assertSessionHasErrors('jumlah_panen');

    expect(($this->beratDiDatabase)())->toBe(1.0)
        ->and($aktivitas->fresh()->deskripsi)->toBe('Data uji');
});

test('berat yang lebih halus dari 1 gram ditolak, bukan dibulatkan', function (string $jumlah, string $satuan) {
    ($this->tambahPanen)($jumlah, $satuan)->assertSessionHasErrors('jumlah_panen');

    expect(AktivitasPraktik::count())->toBe(0);
})->with([
    '0,5 g' => ['0.5', 'g'],
    '0,005 ons' => ['0.005', 'ons'],
    '0,0004 kg' => ['0.0004', 'kg'],
]);

test('berat nol tetap diterima untuk panen yang gagal', function () {
    ($this->tambahPanen)('0', 'kg')->assertSessionHasNoErrors();

    expect(($this->beratDiDatabase)())->toBe(0.0);
});

test('aktivitas nonpanen tetap tersimpan tanpa berat', function () {
    $this->post(route('aktivitas.store'), [
        ...$this->isian,
        'jenis_aktivitas_id' => JenisAktivitas::create([
            'nama_aktivitas' => 'Penyiraman',
            'butuh_tanaman' => true,
            'is_panen' => false,
        ])->id,
    ])->assertSessionHasNoErrors();

    expect(AktivitasPraktik::sole()->jumlah_panen)->toBeNull();
});

test('kolom berat di form menerima kelipatan 1 gram dan menahan nilai negatif', function (string $form) {
    ($this->tambahPanen)('1', 'kg');

    $halaman = new DOMDocument;
    @$halaman->loadHTML($this->get(match ($form) {
        'tambah' => route('aktivitas.create'),
        'edit' => route('aktivitas.edit', AktivitasPraktik::sole()),
    })->getContent());
    $input = (new DOMXPath($halaman))->query('//input[@name="jumlah_panen"]')->item(0);

    expect($input->getAttribute('step'))->toBe('0.001')
        ->and($input->getAttribute('min'))->toBe('0');
})->with(['tambah', 'edit']);

test('berat tampil tiga desimal dengan koma di semua halaman dan laporan', function (string $jumlah, string $satuan, string $tampil) {
    ($this->tambahPanen)($jumlah, $satuan);
    $aktivitas = AktivitasPraktik::sole();

    $this->get(route('aktivitas.show', $aktivitas))->assertSeeText($tampil);

    $this->actingAs(User::factory()->create(['role' => 'guru']));
    $this->get(route('monitoring.aktivitas-siswa.index'))->assertSeeText($tampil);
    $this->get(route('monitoring.aktivitas-siswa.show', $aktivitas))->assertSeeText($tampil);

    // Isi PDF terkompresi, jadi yang diperiksa adalah view yang dirender rute PDF.
    $laporan = null;
    View::composer('pdf.monitoring-aktivitas-siswa', function ($view) use (&$laporan) {
        $laporan = $view;
    });
    $this->get(route('monitoring.aktivitas-siswa.pdf'))->assertOk();
    expect($laporan->render())->toContain($tampil);
})->with([
    '125 g' => ['125', 'g', '0,125 kg'],
    // Tanpa koma, "1.000 kg" terbaca seribu kilogram dalam penulisan Indonesia.
    '1 kg' => ['1', 'kg', '1,000 kg'],
]);
