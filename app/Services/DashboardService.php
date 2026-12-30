<?php

namespace App\Services;

use App\Models\AktivitasPraktik;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DashboardService
{
    private const ADMIN_LATEST_LIMIT = 5;
    private const USER_LATEST_LIMIT = 10;

    /**
     * @return array<string, mixed>
     */
    public function buildForUser(?User $user): array
    {
        $dashboardRole = $user?->role;

        $roleData = match (true) {
            $dashboardRole === 'admin' => $this->buildAdminData(),
            $dashboardRole === 'guru' => $this->buildGuruData(),
            $dashboardRole === 'siswa' && $user !== null => $this->buildSiswaData($user),
            default => [],
        };

        return array_merge($this->defaultData($dashboardRole), $roleData);
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultData(?string $dashboardRole): array
    {
        return [
            'dashboardRole' => $dashboardRole,
            'card1Label' => 'Total Panen (kg)',
            'card1Value' => '0',
            'card2Label' => 'Jumlah Aktivitas',
            'card2Value' => 0,
            'card3Label' => 'Greenhouse',
            'card3Value' => 0,
            'latestTanaman' => collect(),
            'latestUsers' => collect(),
            'latestAktivitas' => collect(),
            'adminTotalTanaman' => null,
            'adminTotalGreenhouse' => null,
            'adminTotalJenisAktivitas' => null,
            'adminTotalAktivitas' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildAdminData(): array
    {
        $totalPanenKg = $this->sumHarvestKg(AktivitasPraktik::query());

        return [
            'card1Label' => 'Total Panen (kg)',
            'card1Value' => $this->formatKg($totalPanenKg),
            'card2Label' => 'Jumlah Guru',
            'card2Value' => User::query()->where('role', 'guru')->count(),
            'card3Label' => 'Jumlah Siswa',
            'card3Value' => User::query()->where('role', 'siswa')->count(),
            'adminTotalTanaman' => Tanaman::query()->count(),
            'adminTotalGreenhouse' => Greenhouse::query()->count(),
            'adminTotalJenisAktivitas' => JenisAktivitas::query()->count(),
            'adminTotalAktivitas' => AktivitasPraktik::query()->count(),
            'latestTanaman' => Tanaman::query()
                ->with('greenhouse')
                ->orderByDesc('created_at')
                ->limit(self::ADMIN_LATEST_LIMIT)
                ->get(),
            'latestUsers' => User::query()
                ->orderByDesc('created_at')
                ->limit(self::ADMIN_LATEST_LIMIT)
                ->get(),
            'latestAktivitas' => $this->latestAktivitas(
                AktivitasPraktik::query(),
                ['user', 'jenisAktivitas', 'greenhouse', 'tanaman'],
                self::ADMIN_LATEST_LIMIT
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildGuruData(): array
    {
        $totalPanenSiswaKg = $this->sumHarvestKg($this->studentAktivitasQuery());

        return [
            'card1Label' => 'Total Panen Siswa (kg)',
            'card1Value' => $this->formatKg($totalPanenSiswaKg),
            'card2Label' => 'Jumlah Siswa',
            'card2Value' => User::query()->where('role', 'siswa')->count(),
            'card3Label' => 'Aktivitas Siswa',
            'card3Value' => $this->studentAktivitasQuery()->count(),
            'latestAktivitas' => $this->latestAktivitas(
                $this->studentAktivitasQuery(),
                ['user', 'jenisAktivitas', 'greenhouse', 'tanaman'],
                self::USER_LATEST_LIMIT
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildSiswaData(User $user): array
    {
        $totalPanenSayaKg = $this->sumHarvestKg(
            AktivitasPraktik::query()->where('user_id', $user->id)
        );

        return [
            'card1Label' => 'Total Panen Saya (kg)',
            'card1Value' => $this->formatKg($totalPanenSayaKg),
            'card2Label' => 'Aktivitas Saya',
            'card2Value' => AktivitasPraktik::query()->where('user_id', $user->id)->count(),
            'card3Label' => 'Greenhouse',
            'card3Value' => Greenhouse::query()->count(),
            'latestAktivitas' => $this->latestAktivitas(
                AktivitasPraktik::query()->where('user_id', $user->id),
                ['jenisAktivitas', 'greenhouse', 'tanaman'],
                self::USER_LATEST_LIMIT
            ),
        ];
    }

    private function studentAktivitasQuery(): Builder
    {
        return AktivitasPraktik::query()->whereHas('user', function (Builder $query) {
            $query->where('role', 'siswa');
        });
    }

    private function sumHarvestKg(Builder $aktivitasQuery): float
    {
        return (float) $aktivitasQuery
            ->whereHas('jenisAktivitas', function (Builder $ja) {
                $ja->where('is_panen', 1);
            })
            ->sum('jumlah_panen');
    }

    /**
     * @param  array<int, string>  $relations
     */
    private function latestAktivitas(Builder $aktivitasQuery, array $relations, int $limit): Collection
    {
        return $aktivitasQuery
            ->with($relations)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    private function formatKg(float|int|string|null $value): string
    {
        $formatted = number_format((float) $value, 3, ',', '.');

        return rtrim(rtrim($formatted, '0'), ',');
    }
}
