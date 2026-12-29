<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Greenhouse;
use App\Models\JenisAktivitas;
use App\Models\Tanaman;

class AktivitasPraktik extends Model
{
    protected $table = 'aktivitas_praktik';

    protected $fillable = [
        'user_id',
        'greenhouse_id',
        'jenis_aktivitas_id',
        'tanaman_id',
        'tanggal',
        'deskripsi',
        'foto',
        'jumlah_panen',
        'satuan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah_panen' => 'decimal:3',
    ];

    /**
     * Berat panen untuk ditampilkan, tiga desimal dengan koma: "0,125".
     */
    protected function jumlahPanenTampil(): Attribute
    {
        return Attribute::get(fn () => $this->jumlah_panen === null
            ? null
            : number_format((float) $this->jumlah_panen, 3, ',', '.'));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function greenhouse()
    {
        return $this->belongsTo(Greenhouse::class);
    }

    public function jenisAktivitas()
    {
        return $this->belongsTo(JenisAktivitas::class);
    }

    public function tanaman()
    {
        return $this->belongsTo(Tanaman::class);
    }
}
