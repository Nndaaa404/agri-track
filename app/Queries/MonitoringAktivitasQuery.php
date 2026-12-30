<?php

namespace App\Queries;

use App\Models\AktivitasPraktik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

// [MR-07] Extract Class: tanggung jawab penyusunan query monitoring dipisahkan dari controller.
// Input $filters dianggap sudah dinormalisasi oleh MonitoringAktivitasSiswaController (MR-02).
class MonitoringAktivitasQuery
{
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

    public function get(array $filters): Collection
    {
        return $this->build($filters)->get();
    }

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
