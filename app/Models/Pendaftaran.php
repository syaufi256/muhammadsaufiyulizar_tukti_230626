<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    // Tambah 'disetujui_oleh' agar diizinkan menyimpan data oleh Laravel
    protected $fillable = ['mahasiswa_id', 'ukm_id', 'tanggal_daftar', 'status', 'disetujui_oleh'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function ukm()
    {
        return $this->belongsTo(Ukm::class, 'ukm_id');
    }
}