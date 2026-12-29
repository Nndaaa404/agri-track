<?php

namespace App\Services;

class HarvestConversionService
{
    public function convertToKilograms(float $jumlahPanen, string $satuan): ?float
    {
        return match (strtolower($satuan)) {
            'kg' => $jumlahPanen,
            'ons' => $jumlahPanen * 0.1,
            'g' => $jumlahPanen / 1000,
            default => null,
        };
    }

    /**
     * @return array{jumlah_panen: float|null, satuan: string|null}
     */
    public function normalize(bool $isPanen, mixed $jumlahPanen, mixed $satuan): array
    {
        if (! $isPanen) {
            return [
                'jumlah_panen' => null,
                'satuan' => null,
            ];
        }

        return [
            'jumlah_panen' => $this->convertToKilograms((float) $jumlahPanen, (string) $satuan),
            'satuan' => 'kg',
        ];
    }
}
