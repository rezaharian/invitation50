<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perwakilan extends Model
{

    protected $fillable = [
        'perusahaan_id',
        'nama',
        'bagian',
        'hadir',
    ];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }
}
