<?php

use App\Services\HarvestConversionService;

test('mengonversi kg, ons, dan g ke kg untuk aktivitas panen', function (float|int|string $jumlah, string $satuan, float $expectedKg) {
    $service = new HarvestConversionService();

    expect($service->normalize(true, $jumlah, $satuan))->toBe([
        'jumlah_panen' => $expectedKg,
        'satuan' => 'kg',
    ]);
})->with([
    '1 kg' => [1, 'kg', 1.0],
    '2 ons' => [2, 'ons', 0.2],
    '125 g' => [125, 'g', 0.125],
    'huruf besar KG' => [2.5, 'KG', 2.5],
    'huruf campuran Ons' => ['5', 'Ons', 0.5],
    'huruf besar G' => ['500', 'G', 0.5],
]);

test('mengembalikan null untuk aktivitas nonpanen', function () {
    $service = new HarvestConversionService();

    expect($service->normalize(false, 10, 'kg'))->toBe([
        'jumlah_panen' => null,
        'satuan' => null,
    ]);
});

test('mengembalikan jumlah null dengan satuan kg untuk satuan tidak dikenal', function () {
    $service = new HarvestConversionService();

    expect($service->normalize(true, 3, 'ton'))->toBe([
        'jumlah_panen' => null,
        'satuan' => 'kg',
    ]);
});
