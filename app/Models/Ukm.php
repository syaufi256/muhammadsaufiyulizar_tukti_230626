<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ukm extends Model
{
    protected $fillable = ['nama_ukm', 'deskripsi'];

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'ukm_id');
    }
}