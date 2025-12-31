<?php

namespace Database\Seeders;

use App\Models\Tanaman;
use Illuminate\Database\Seeder;

class TanamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tanaman = [
            // Greenhouse A - Sayuran Hidroponik
            ['greenhouse_id' => 1, 'nama_tanaman' => 'Selada Hijau', 'varietas' => 'Butterhead'],
            ['greenhouse_id' => 1, 'nama_tanaman' => 'Selada Merah', 'varietas' => 'Lollo Rosso'],
            ['greenhouse_id' => 1, 'nama_tanaman' => 'Kangkung', 'varietas' => 'Bangkok'],
            
            // Greenhouse B - Tanaman Herbal
            ['greenhouse_id' => 2, 'nama_tanaman' => 'Kemangi', 'varietas' => 'Sweet Basil'],
            ['greenhouse_id' => 2, 'nama_tanaman' => 'Mint', 'varietas' => 'Peppermint'],
            ['greenhouse_id' => 2, 'nama_tanaman' => 'Oregano', 'varietas' => 'Italian'],
            
            // Greenhouse C - Tomat
            ['greenhouse_id' => 3, 'nama_tanaman' => 'Tomat Cherry', 'varietas' => 'Sweet 100'],
            ['greenhouse_id' => 3, 'nama_tanaman' => 'Tomat Beef', 'varietas' => 'Beefmaster'],
            ['greenhouse_id' => 3, 'nama_tanaman' => 'Tomat Roma', 'varietas' => 'San Marzano'],
            
            // Greenhouse D - Cabai
            ['greenhouse_id' => 4, 'nama_tanaman' => 'Cabai Merah', 'varietas' => 'Keriting'],
            ['greenhouse_id' => 4, 'nama_tanaman' => 'Cabai Rawit', 'varietas' => 'Hijau'],
            ['greenhouse_id' => 4, 'nama_tanaman' => 'Cabai Merah Besar', 'varietas' => 'TM 999'],
            
            // Greenhouse E - Paprika
            ['greenhouse_id' => 5, 'nama_tanaman' => 'Paprika Merah', 'varietas' => 'Red Baron'],
            ['greenhouse_id' => 5, 'nama_tanaman' => 'Paprika Kuning', 'varietas' => 'Golden Bell'],
            ['greenhouse_id' => 5, 'nama_tanaman' => 'Paprika Hijau', 'varietas' => 'California Wonder'],
            
            // Greenhouse F - Selada
            ['greenhouse_id' => 6, 'nama_tanaman' => 'Selada Keriting', 'varietas' => 'Green Oak'],
            ['greenhouse_id' => 6, 'nama_tanaman' => 'Selada Romaine', 'varietas' => 'Cos Lettuce'],
            
            // Greenhouse G - Sawi
            ['greenhouse_id' => 7, 'nama_tanaman' => 'Sawi Hijau', 'varietas' => 'Tosakan'],
            ['greenhouse_id' => 7, 'nama_tanaman' => 'Pak Choy', 'varietas' => 'Shanghai Green'],
            
            // Greenhouse H - Bayam
            ['greenhouse_id' => 8, 'nama_tanaman' => 'Bayam Hijau', 'varietas' => 'Giti'],
            ['greenhouse_id' => 8, 'nama_tanaman' => 'Bayam Merah', 'varietas' => 'Red Spinach'],
        ];

        foreach ($tanaman as $item) {
            Tanaman::create($item);
        }
    }
}
