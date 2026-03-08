<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{

    protected $fillable = [
        'user_id',
        'kode_perusahaan',
        'nama_perusahaan',
        'token',
        'hadir',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function perwakilans()
    {
        return $this->hasMany(Perwakilan::class);
    }
}