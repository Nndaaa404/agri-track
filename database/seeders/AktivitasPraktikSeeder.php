<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AktivitasPraktikSeeder extends Seeder
{
    private const SISWA = ['ahmad@agritrack.com', 'siti@agritrack.com', 'budi@agritrack.com'];

    private const HARI = [1, 2, 3, 4, 7, 8, 9, 10, 11, 14, 15, 16, 17, 18, 21, 22, 23, 24, 28, 29];

    // AT26-v1. Urutan setiap hari: Ahmad, Siti, Budi. Berat dalam gram.
    // Setiap baris berisi jenis, greenhouse, tanaman, berat, dan keterangan.
    private const JADWAL = [
        ['Persiapan Lahan', 'Greenhouse A - Sayuran Hidroponik', null, null, 'Menyiapkan media tanam dan merapikan area kerja.'],
        ['Pembersihan Greenhouse', 'Greenhouse D - Cabai', null, null, 'Membersihkan lantai dan mengumpulkan sisa daun.'],
        ['Sterilisasi Alat', 'Greenhouse G - Sawi', null, null, 'Membersihkan dan mensterilkan alat praktik.'],
        ['Penanaman', 'Greenhouse B - Tanaman Herbal', 'Kemangi', null, 'Memindahkan bibit ke titik tanam dan memeriksa posisi akar.'],
        ['Penyiraman', 'Greenhouse E - Paprika', 'Paprika Merah', null, 'Memeriksa aliran air dan menyiram tanaman sesuai kondisi media.'],
        ['Panen', 'Greenhouse C - Tomat', 'Tomat Cherry', 250, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Penyiraman', 'Greenhouse D - Cabai', 'Cabai Merah', null, 'Memeriksa aliran air dan menyiram tanaman sesuai kondisi media.'],
        ['Panen', 'Greenhouse B - Tanaman Herbal', 'Mint', 5, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Pemupukan', 'Greenhouse A - Sayuran Hidroponik', 'Selada Hijau', null, 'Memberikan pupuk dan mencatat kondisi daun.'],
        ['Panen', 'Greenhouse A - Sayuran Hidroponik', 'Selada Merah', 125, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Penanaman', 'Greenhouse G - Sawi', 'Sawi Hijau', null, 'Memindahkan bibit ke titik tanam dan memeriksa posisi akar.'],
        ['Monitoring Pertumbuhan', 'Greenhouse F - Selada', 'Selada Keriting', null, 'Mengamati pertambahan daun serta tinggi tanaman.'],
        ['Monitoring Pertumbuhan', 'Greenhouse H - Bayam', 'Bayam Hijau', null, 'Mengamati pertambahan daun serta tinggi tanaman.'],
        ['Pengecakan Suhu', 'Greenhouse H - Bayam', null, null, 'Mencatat suhu udara saat pemeriksaan pagi.'],
        ['Perbaikan Struktur', 'Greenhouse C - Tomat', null, null, 'Mengencangkan pengikat rak dan memeriksa penyangga.'],
        ['Pembersihan Greenhouse', 'Greenhouse F - Selada', null, null, 'Membersihkan lantai dan mengumpulkan sisa daun.'],
        ['Monitoring Pertumbuhan', 'Greenhouse C - Tomat', 'Tomat Beef', null, 'Mengamati pertambahan daun serta tinggi tanaman.'],
        ['Panen', 'Greenhouse F - Selada', 'Selada Romaine', 350, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Pemberian Nutrisi', 'Greenhouse G - Sawi', 'Pak Choy', null, 'Memeriksa larutan nutrisi dan mengisi ulang sesuai kebutuhan.'],
        ['Panen', 'Greenhouse E - Paprika', 'Paprika Kuning', 195, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Penyiraman', 'Greenhouse H - Bayam', 'Bayam Merah', null, 'Memeriksa aliran air dan menyiram tanaman sesuai kondisi media.'],
        ['Panen', 'Greenhouse D - Cabai', 'Cabai Rawit', 500, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Pemberian Nutrisi', 'Greenhouse C - Tomat', 'Tomat Roma', null, 'Memeriksa larutan nutrisi dan mengisi ulang sesuai kebutuhan.'],
        ['Pengendalian Hama', 'Greenhouse F - Selada', 'Selada Keriting', null, 'Memeriksa bagian bawah daun dan mencatat tanda serangan hama.'],
        ['Pemangkasan', 'Greenhouse A - Sayuran Hidroponik', 'Kangkung', null, 'Memangkas daun tua dan membuang bagian yang rusak.'],
        ['Perawatan Sistem Irigasi', 'Greenhouse D - Cabai', null, null, 'Membersihkan saringan dan memeriksa aliran selang.'],
        ['Pengukuran pH Air', 'Greenhouse G - Sawi', null, null, 'Mengukur pH air dan mencatat hasil pengamatan.'],
        ['Perawatan Sistem Irigasi', 'Greenhouse B - Tanaman Herbal', null, null, 'Membersihkan saringan dan memeriksa aliran selang.'],
        ['Pemupukan', 'Greenhouse E - Paprika', 'Paprika Hijau', null, 'Memberikan pupuk dan mencatat kondisi daun.'],
        ['Panen', 'Greenhouse A - Sayuran Hidroponik', 'Selada Hijau', 900, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Pemupukan', 'Greenhouse D - Cabai', 'Cabai Merah Besar', null, 'Memberikan pupuk dan mencatat kondisi daun.'],
        ['Panen', 'Greenhouse H - Bayam', 'Bayam Hijau', 800, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Penanaman', 'Greenhouse B - Tanaman Herbal', 'Oregano', null, 'Memindahkan bibit ke titik tanam dan memeriksa posisi akar.'],
        ['Panen', 'Greenhouse G - Sawi', 'Sawi Hijau', 750, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Pemangkasan', 'Greenhouse G - Sawi', 'Pak Choy', null, 'Memangkas daun tua dan membuang bagian yang rusak.'],
        ['Monitoring Pertumbuhan', 'Greenhouse B - Tanaman Herbal', 'Kemangi', null, 'Mengamati pertambahan daun serta tinggi tanaman.'],
        ['Penyiangan Gulma', 'Greenhouse E - Paprika', 'Paprika Merah', null, 'Membersihkan gulma di sekitar media tanam.'],
        ['Pengaturan Ventilasi', 'Greenhouse H - Bayam', null, null, 'Membuka ventilasi dan memeriksa sirkulasi udara.'],
        ['Pemberian Nutrisi', 'Greenhouse C - Tomat', 'Tomat Cherry', null, 'Memeriksa larutan nutrisi dan mengisi ulang sesuai kebutuhan.'],
        ['Sterilisasi Alat', 'Greenhouse F - Selada', null, null, 'Membersihkan dan mensterilkan alat praktik.'],
        ['Pengendalian Hama', 'Greenhouse D - Cabai', 'Cabai Merah', null, 'Memeriksa bagian bawah daun dan mencatat tanda serangan hama.'],
        ['Panen', 'Greenhouse D - Cabai', 'Cabai Rawit', 1500, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Pengendalian Hama', 'Greenhouse H - Bayam', 'Bayam Merah', null, 'Memeriksa bagian bawah daun dan mencatat tanda serangan hama.'],
        ['Panen', 'Greenhouse C - Tomat', 'Tomat Beef', 1250, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Pembersihan Greenhouse', 'Greenhouse E - Paprika', null, null, 'Membersihkan lantai dan mengumpulkan sisa daun.'],
        ['Panen', 'Greenhouse B - Tanaman Herbal', 'Mint', 1000, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Penyiangan Gulma', 'Greenhouse F - Selada', 'Selada Romaine', null, 'Membersihkan gulma di sekitar media tanam.'],
        ['Penjarangan', 'Greenhouse F - Selada', 'Selada Keriting', null, 'Menjarangkan bibit agar jarak tumbuh merata.'],
        ['Penjarangan', 'Greenhouse A - Sayuran Hidroponik', 'Selada Merah', null, 'Menjarangkan bibit agar jarak tumbuh merata.'],
        ['Pengecekan Kelembaban', 'Greenhouse D - Cabai', null, null, 'Memeriksa kelembapan udara di sekitar rak tanam.'],
        ['Pemangkasan', 'Greenhouse G - Sawi', 'Sawi Hijau', null, 'Memangkas daun tua dan membuang bagian yang rusak.'],
        ['Pengukuran pH Air', 'Greenhouse B - Tanaman Herbal', null, null, 'Mengukur pH air dan mencatat hasil pengamatan.'],
        ['Penjarangan', 'Greenhouse E - Paprika', 'Paprika Kuning', null, 'Menjarangkan bibit agar jarak tumbuh merata.'],
        ['Panen', 'Greenhouse G - Sawi', 'Pak Choy', 2000, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Monitoring Pertumbuhan', 'Greenhouse H - Bayam', 'Bayam Hijau', null, 'Mengamati pertambahan daun serta tinggi tanaman.'],
        ['Panen', 'Greenhouse F - Selada', 'Selada Romaine', 1750, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Penyiangan Gulma', 'Greenhouse A - Sayuran Hidroponik', 'Kangkung', null, 'Membersihkan gulma di sekitar media tanam.'],
        ['Panen', 'Greenhouse E - Paprika', 'Paprika Hijau', 1625, 'Memilah hasil panen dan menimbang berat bersih.'],
        ['Monitoring Pertumbuhan', 'Greenhouse H - Bayam', 'Bayam Merah', null, 'Mengamati pertambahan daun serta tinggi tanaman.'],
        ['Pengecekan Kelembaban', 'Greenhouse B - Tanaman Herbal', null, null, 'Memeriksa kelembapan udara di sekitar rak tanam.'],
    ];

    public function run(): void
    {
        if (! app()->environment(['local', 'testing']) || DB::connection()->getDriverName() !== 'sqlite') {
            throw new RuntimeException('AT26-v1 hanya untuk SQLite lokal atau pengujian.');
        }

        $count = DB::transaction(function (): int {
            $users = DB::table('users')->where('role', 'siswa')->pluck('id', 'email');
            $houses = DB::table('greenhouses')->get()->groupBy('nama_greenhouse');
            $plants = DB::table('tanaman')->get()->groupBy('nama_tanaman');
            $types = DB::table('jenis_aktivitas')->get()->groupBy('nama_aktivitas');
            $rows = [];

            foreach (self::JADWAL as $i => [$type, $house, $plant, $grams, $note]) {
                $email = self::SISWA[$i % 3];
                $id = sprintf('[AT26-%03d]', $i + 1);
                $h = $houses->get($house, collect())->sole();
                $kind = $types->get($type, collect())->sole();
                $crop = $plant === null ? null : $plants->get($plant, collect())
                    ->where('greenhouse_id', $h->id)->sole();

                if (! $users->has($email) || (bool) $kind->butuh_tanaman !== ($crop !== null)
                    || (bool) $kind->is_panen !== ($grams !== null)) {
                    throw new RuntimeException("Data induk tidak cocok untuk $id. Periksa seeder baseline.");
                }

                $date = sprintf('2026-12-%02d', self::HARI[intdiv($i, 3)]);
                $stamp = sprintf('%s %02d:15:00', $date, 7 + $i % 3);
                $rows[] = [
                    'user_id' => $users->get($email),
                    'greenhouse_id' => $h->id,
                    'jenis_aktivitas_id' => $kind->id,
                    'tanaman_id' => $crop?->id,
                    'tanggal' => $date,
                    'deskripsi' => "$id $note",
                    'foto' => null,
                    'jumlah_panen' => $grams === null ? null : $grams / 1000.0,
                    'satuan' => $grams === null ? null : 'kg',
                    'created_at' => $stamp,
                    'updated_at' => $stamp,
                ];
            }

            // Jangan timpa hasil edit atau mencampur basis data yang sudah berisi aktivitas.
            $empty = DB::table('aktivitas_praktik')->doesntExist();
            if ($empty) {
                DB::table('aktivitas_praktik')->insert($rows);
            }

            $actual = DB::table('aktivitas_praktik')->select(array_keys($rows[0]))
                ->orderBy('deskripsi')->get();
            if ($actual->count() !== count($rows)) {
                throw new RuntimeException('Ada aktivitas lain. Gunakan database uji terpisah. Tidak ada data yang ditimpa.');
            }
            foreach ($actual as $i => $record) {
                $values = (array) $record;
                if ($values['jumlah_panen'] !== null) {
                    $values['jumlah_panen'] = (float) $values['jumlah_panen'];
                }
                if ($values !== $rows[$i]) {
                    throw new RuntimeException('Isi aktivitas berbeda dari AT26-v1. Perubahan dibatalkan. Gunakan database uji terpisah.');
                }
            }

            return $empty ? count($rows) : 0;
        });

        $this->command?->info("AT26-v1 cocok | $count baris baru | 60 aktivitas | 15 panen | 13 kg");
    }
}
