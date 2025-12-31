<?php

namespace Database\Seeders;

use App\Models\JenisAktivitas;
use Illuminate\Database\Seeder;

class JenisAktivitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisAktivitas = [
            // Aktivitas yang butuh tanaman
            ['nama_aktivitas' => 'Penanaman', 'butuh_tanaman' => true, 'is_panen' => false],
            ['nama_aktivitas' => 'Penyiraman', 'butuh_tanaman' => true, 'is_panen' => false],
            ['nama_aktivitas' => 'Pemupukan', 'butuh_tanaman' => true, 'is_panen' => false],
            ['nama_aktivitas' => 'Penyiangan Gulma', 'butuh_tanaman' => true, 'is_panen' => false],
            ['nama_aktivitas' => 'Pemangkasan', 'butuh_tanaman' => true, 'is_panen' => false],
            ['nama_aktivitas' => 'Pengendalian Hama', 'butuh_tanaman' => true, 'is_panen' => false],
            ['nama_aktivitas' => 'Monitoring Pertumbuhan', 'butuh_tanaman' => true, 'is_panen' => false],
            ['nama_aktivitas' => 'Pemberian Nutrisi', 'butuh_tanaman' => true, 'is_panen' => false],
            ['nama_aktivitas' => 'Penjarangan', 'butuh_tanaman' => true, 'is_panen' => false],
            ['nama_aktivitas' => 'Panen', 'butuh_tanaman' => true, 'is_panen' => true],
            
            // Aktivitas umum (tidak butuh tanaman spesifik)
            ['nama_aktivitas' => 'Persiapan Lahan', 'butuh_tanaman' => false, 'is_panen' => false],
            ['nama_aktivitas' => 'Pembersihan Greenhouse', 'butuh_tanaman' => false, 'is_panen' => false],
            ['nama_aktivitas' => 'Perawatan Sistem Irigasi', 'butuh_tanaman' => false, 'is_panen' => false],
            ['nama_aktivitas' => 'Sterilisasi Alat', 'butuh_tanaman' => false, 'is_panen' => false],
            ['nama_aktivitas' => 'Pengukuran pH Air', 'butuh_tanaman' => false, 'is_panen' => false],
            ['nama_aktivitas' => 'Pengecakan Suhu', 'butuh_tanaman' => false, 'is_panen' => false],
            ['nama_aktivitas' => 'Pengaturan Ventilasi', 'butuh_tanaman' => false, 'is_panen' => false],
            ['nama_aktivitas' => 'Pengecekan Kelembaban', 'butuh_tanaman' => false, 'is_panen' => false],
            ['nama_aktivitas' => 'Perbaikan Struktur', 'butuh_tanaman' => false, 'is_panen' => false],
        ];

        foreach ($jenisAktivitas as $jenis) {
            JenisAktivitas::create($jenis);
        }
    }
}
