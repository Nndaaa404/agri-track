<?php

namespace Database\Seeders;

use App\Models\Greenhouse;
use Illuminate\Database\Seeder;

class GreenhouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $greenhouses = [
            ['nama_greenhouse' => 'Greenhouse A - Sayuran Hidroponik'],
            ['nama_greenhouse' => 'Greenhouse B - Tanaman Herbal'],
            ['nama_greenhouse' => 'Greenhouse C - Tomat'],
            ['nama_greenhouse' => 'Greenhouse D - Cabai'],
            ['nama_greenhouse' => 'Greenhouse E - Paprika'],
            ['nama_greenhouse' => 'Greenhouse F - Selada'],
            ['nama_greenhouse' => 'Greenhouse G - Sawi'],
            ['nama_greenhouse' => 'Greenhouse H - Bayam'],
        ];

        foreach ($greenhouses as $greenhouse) {
            Greenhouse::create($greenhouse);
        }
    }
}
