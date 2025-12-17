<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Greenhouse;
use App\Models\AktivitasPraktik;

class Tanaman extends Model
{
    protected $table = 'tanaman';

    protected $fillable = [
        'greenhouse_id',
        'nama_tanaman',
        'varietas',
    ];

    public function greenhouse()
    {
        return $this->belongsTo(Greenhouse::class);
    }

    public function aktivitasPraktik()
    {
        return $this->hasMany(AktivitasPraktik::class);
    }
}
