<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Berat panen tidak boleh negatif dan tidak boleh lebih halus dari 1 gram,
 * karena berat disimpan dalam kg dengan tiga desimal.
 *
 * Nilai nol tetap diterima untuk mencatat panen yang gagal.
 */
class HarvestWeight implements ValidationRule
{
    public function __construct(private mixed $satuan) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value < 0) {
            $fail('Jumlah panen tidak boleh negatif.');

            return;
        }

        // Banyaknya desimal yang setara dengan 1 gram pada tiap satuan.
        $desimal = match ($this->satuan) {
            'g' => 0,
            'ons' => 2,
            default => 3,
        };

        if (round((float) $value, $desimal) !== (float) $value) {
            $fail('Jumlah panen dicatat dengan ketelitian 1 gram: maksimal 3 desimal untuk kg, 2 desimal untuk ons, dan tanpa desimal untuk g.');
        }
    }
}
