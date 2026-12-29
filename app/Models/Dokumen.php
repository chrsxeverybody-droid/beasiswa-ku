<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $fillable = ['pendaftaran_id', 'nama_asli', 'path', 'ukuran'];

    public function pendaftaran() { return $this->belongsTo(Pendaftaran::class); }
}
