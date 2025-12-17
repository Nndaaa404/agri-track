<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tanaman;
use App\Models\AktivitasPraktik;

class Greenhouse extends Model
{
    protected $fillable = ['nama_greenhouse'];

    public function tanaman()
    {
        return $this->hasMany(Tanaman::class);
    }

    public function aktivitasPraktik()
    {
        return $this->hasMany(AktivitasPraktik::class);
    }
}
