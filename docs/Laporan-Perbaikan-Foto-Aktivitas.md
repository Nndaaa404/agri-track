# Agri-Track • Laporan perbaikan foto aktivitas

Temuan di luar MR-01 sampai MR-10, ditemukan saat pengerjaan MR-08 dan diperbaiki
atas persetujuan tim.

| Keterangan | Isi |
|---|---|
| Kategori | Corrective |
| PIC | Anggota 3 |
| Branch | `fix/activity-photo-access` |
| SHA awal | e167338 (`main` sesudah MR-06) |
| Commit tes | fa81423 |
| Commit perbaikan | 40125f6 |
| File yang diubah | `app/Http/Controllers/AktivitasPraktikController.php`, method `update()` |
| File tes baru | `tests/Feature/ActivityPhotoAccessTest.php` |

## Masalah

Siswa hanya boleh mengedit aktivitasnya sendiri. Jika siswa B mengirim edit berisi
foto ke aktivitas siswa A, aplikasi menolaknya dengan HTTP 403, tetapi:

- foto lama siswa A sudah terhapus dari server, sehingga gambarnya rusak;
- foto kiriman siswa B tetap tersimpan di server walaupun ditolak.

Form biasa tidak membuka aktivitas siswa lain. Masalah ini terjadi jika permintaan
dikirim langsung ke alamat aktivitas tersebut.

## Penyebab

Di `update()`, foto lama dihapus dan foto baru disimpan lebih dahulu. Pemilik
aktivitas baru diperiksa sesudahnya.

## Dampak

| Bagian | Sebelum perbaikan | Sesudah perbaikan |
|---|---|---|
| Siswa pemilik | Foto bukti praktiknya bisa hilang tanpa pemberitahuan | Foto tetap ada |
| Penyimpanan server | Foto kiriman yang ditolak menumpuk tanpa dipakai | Foto yang ditolak tidak disimpan |
| Hak akses | Siswa lain ditolak dengan 403 | Tetap sama |
| Database dan tampilan | - | Tidak ada migration dan tidak ada perubahan tampilan |

Foto yang telanjur terhapus sebelum perbaikan tidak dapat dikembalikan dan perlu
diunggah ulang oleh pemiliknya.

## Perubahan kode

Pemeriksaan pemilik di `update()` dipindahkan ke atas pemrosesan foto. Syarat akses
dan pesannya tidak berubah.

Sebelum:

~~~php
if ($request->hasFile('foto')) {
    // foto lama dihapus, foto baru disimpan
}

if (Auth::user()->role === 'siswa' && $aktivitas->user_id !== Auth::id()) {
    abort(403, 'Anda tidak memiliki akses untuk mengupdate aktivitas ini.');
}

$aktivitas->update($data);
~~~

Sesudah:

~~~php
// Akses diperiksa sebelum foto diproses, supaya foto pemilik tidak ikut terhapus.
if (Auth::user()->role === 'siswa' && $aktivitas->user_id !== Auth::id()) {
    abort(403, 'Anda tidak memiliki akses untuk mengupdate aktivitas ini.');
}

if ($request->hasFile('foto')) {
    // foto lama dihapus, foto baru disimpan
}

$aktivitas->update($data);
~~~

## Hasil uji

Uji browser dengan dua akun siswa, langkah dan data yang sama:

| Langkah | Diharapkan | Sebelum | Sesudah |
|---|---|---|---|
| Siswa B mengirim edit berisi foto ke aktivitas A | HTTP 403 | HTTP 403 | HTTP 403 |
| Siswa A membuka lagi aktivitasnya | foto tampil | foto rusak | foto tampil |
| Foto kiriman siswa B di server | tidak tersimpan | tersimpan | tidak tersimpan |
| Siswa A mengganti fotonya sendiri | foto berganti | foto berganti | foto berganti |

Tes otomatis di SQLite `:memory:`:

| Kode | ActivityPhotoAccessTest | Pest penuh |
|---|---|---|
| Sebelum (fa81423) | 3 lulus, 1 gagal | 67 lulus, 1 gagal |
| Sesudah (40125f6) | 4 lulus | 68 lulus, 0 gagal |

Digabung percobaan dengan MR-07, MR-08, dan MR-09 di salinan terpisah: tidak ada
konflik, 105 tes lulus dan 0 gagal.

## Cara menguji ulang

Pastikan `git status` bersih. Jalankan perintah tes satu per satu, karena dua proses
tes yang berjalan bersamaan memakai folder foto uji yang sama.

~~~powershell
git fetch origin
git switch --track origin/fix/activity-photo-access
php vendor/bin/pest --filter=ActivityPhotoAccessTest
php vendor/bin/pest --colors=never
~~~

Untuk melihat kegagalan sebelum perbaikan:

~~~powershell
git switch --detach fa81423
php vendor/bin/pest --filter=ActivityPhotoAccessTest
git switch fix/activity-photo-access
~~~

Untuk menguji lewat browser, gunakan dua akun siswa. Jika foto belum tampil sama
sekali, jalankan `php artisan storage:link` lebih dahulu.

1. Masuk sebagai siswa A, tambah aktivitas dengan foto, lalu catat angka ID di alamat
   halaman detailnya.
2. Masuk sebagai siswa B di jendela penyamaran, lalu buka form edit aktivitas milik B.
3. Lewat Inspect Element, ganti ID di `action` pada elemen `form` menjadi ID milik A.
4. Pilih sebuah foto, lalu tekan Update. Halaman harus menampilkan 403.
5. Muat ulang halaman detail sebagai siswa A. Fotonya harus tetap tampil.
