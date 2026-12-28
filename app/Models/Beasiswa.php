<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    protected $fillable = [
        'nama_beasiswa',
        'kategori',
        'batas_waktu',
        'sumber',
        'deskripsi',
        'persyaratan',
        'dokumen_dibutuhkan'
    ];
}
