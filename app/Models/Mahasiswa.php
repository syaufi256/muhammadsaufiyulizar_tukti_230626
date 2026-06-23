<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    #inheritance
    protected $fillable = ['nim', 'nama', 'prodi', 'email', 'jalur_pendaftaran'];

    public function pendaftaran()
    {
        return $this->hasOne(Pendaftaran::class, 'mahasiswa_id');
    }
}   