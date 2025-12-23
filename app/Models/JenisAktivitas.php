<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AktivitasPraktik;

class JenisAktivitas extends Model
{
    protected $table = 'jenis_aktivitas';

    protected $fillable = [
        'nama_aktivitas',
        'butuh_tanaman',
        'is_panen',
    ];

    public function aktivitasPraktik()
    {
        return $this->hasMany(AktivitasPraktik::class);
    }
}
