<?php

namespace App\Queries;

use App\Models\AktivitasPraktik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

// [MR-07] Extract Class: tanggung jawab penyusunan query monitoring dipisahkan dari controller.
// Sebelum: buildQuery() dan applySearchTerm() adalah private method di MonitoringAktivitasSiswaController.
// Sesudah: keduanya dipindahkan ke class ini dan menerima $filters yang sudah dinormalisasi (MR-02).
class MonitoringAktivitasQuery
{
    // [MR-07] Sebelum: method buildQuery() berada di controller.
    // Sesudah: build() menyusun query yang sama (pembatasan siswa, filter, urutan tanggal menurun).
    public function build(array $filters): Builder
    {
        return AktivitasPraktik::query()
            ->with(['user', 'jenisAktivitas', 'greenhouse', 'tanaman'])
            ->whereHas('user', fn (Builder $q) => $q->where('role', 'siswa'))
            ->when($filters['q'] !== '', fn (Builder $q) => $this->applySearchTerm($q, $filters['q']))
            ->when($filters['greenhouse_id'] !== null, fn (Builder $q) => $q->where('greenhouse_id', $filters['greenhouse_id']))
            ->when($filters['jenis_aktivitas_id'] !== null, fn (Builder $q) => $q->where('jenis_aktivitas_id', $filters['jenis_aktivitas_id']))
            ->when($filters['tanggal_dari'] !== null, fn (Builder $q) => $q->whereDate('tanggal', '>=', $filters['tanggal_dari']))
            ->when($filters['tanggal_sampai'] !== null, fn (Builder $q) => $q->whereDate('tanggal', '<=', $filters['tanggal_sampai']))
            ->orderByDesc('tanggal');
    }

    // [MR-07] Sebelum: controller memanggil buildQuery($filters)->get().
    // Sesudah: controller cukup memanggil get($filters) untuk index(), search(), dan pdf().
    public function get(array $filters): Collection
    {
        return $this->build($filters)->get();
    }

    // [MR-07] Sebelum: helper applySearchTerm() berada di controller.
    // Sesudah: logika pencarian dipindahkan tanpa mengubah kolom/relasi yang dicari.
    private function applySearchTerm(Builder $query, string $term): void
    {
        $query->where(function (Builder $q) use ($term) {
            $q->where('deskripsi', 'like', "%{$term}%")
                ->orWhereHas('user', function (Builder $u) use ($term) {
                    $u->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                })
                ->orWhereHas('jenisAktivitas', fn (Builder $ja) => $ja->where('nama_aktivitas', 'like', "%{$term}%"))
                ->orWhereHas('greenhouse', fn (Builder $gh) => $gh->where('nama_greenhouse', 'like', "%{$term}%"))
                ->orWhereHas('tanaman', fn (Builder $t) => $t->where('nama_tanaman', 'like', "%{$term}%"));
        });
    }
}
