# Agri-Track • Data uji bersama AT26-v1

Gunakan untuk pembandingan lokal pada lima laptop. Sumber jadwal adalah
`database/seeders/AktivitasPraktikSeeder.php`. Simpan commit Git, versi AT26,
dan hasil pengujian sebagai bukti. Dilarang memasukkan .env, database SQLite,
atau kredensial ke commit.

## Menyiapkan data

Setelah PR seeder masuk ke main, jalankan dari root proyek pada branch masing-masing
dengan perubahan lokal sudah disimpan. Jika sedang mengerjakan MR lain dan belum ingin
menggabungkan main, tunggu sampai siap atau gunakan salinan bersih.

~~~powershell
git fetch origin
git merge origin/main
php artisan db:seed --class=AktivitasPraktikSeeder
~~~

Pada instalasi baru saja, siapkan .env lokal dan file SQLite kosong terlebih
dahulu. Jalankan `php artisan migrate --seed` satu kali untuk empat seeder
induk sebelum memanggil seeder aktivitas. Jika data induk sudah ada, cukup
jalankan seeder aktivitas. DatabaseSeeder asli tidak diubah agar data simulasi
hanya masuk ketika diminta. Gunakan PHP executable Herd secara langsung bila perlu.

Seeder memerlukan APP_ENV local atau testing dan SQLite. Pencocokan memakai
email siswa, nama greenhouse, nama jenis, dan nama tanaman dalam greenhouse.
Jika data induk hilang atau ambigu, cek seeder bawaan dan relasi tanaman.
Tidak ada pemilihan acak. ID numerik lokal dan waktu cetak PDF dapat berbeda.
Hasil edit di satu laptop tidak disinkronkan ke laptop lain.

Tabel aktivitas kosong diisi dalam transaksi. Jika 60 catatan sudah cocok,
pemanggilan ulang menghasilkan nol baris baru. Jika tabel berisi kegiatan lain
atau perubahan anggota, proses berhenti tanpa mengganti isinya. Gunakan salinan
lokal terpisah untuk mengedit. Jangan mereset database teman atau data utama.

## Angka acuan

| Filter | Baris | Panen mentah |
|---|---:|---:|
| Semua | 60 | 13 kg |
| Ahmad | 20 | 4 kg |
| Siti | 20 | 4 kg |
| Budi | 20 | 5 kg |
| 10–20 Desember 2026, inklusif | 21 | 4,45 kg |
| Jenis Panen | 15 | 13 kg |

Rentang 1–29 Desember 2026. Seluruh 8 greenhouse, 19 jenis, dan 21 tanaman
terpakai. Coba pencarian AT26- untuk menampilkan kegiatan simulasi.
Untuk MR-01 dan MR-04, bandingkan juga masukan form 125 g dan 5 g. Seeder
menulis nilai kg mentah melalui query builder, sehingga tidak menguji validasi
controller atau konversi input. Periksa waktu cetak PDF sesuai lingkungan MR-03.

## Tes otomatis

~~~powershell
php artisan test tests/Feature/AktivitasPraktikSeederTest.php
~~~

Tes memakai SQLite dalam memori sesuai phpunit.xml. Tabel di laptop tetap
terpisah dari data untuk Pest. Jalankan seeder manual untuk demonstrasi browser.
