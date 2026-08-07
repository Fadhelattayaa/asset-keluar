<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutasiAset extends Model
{
    protected $table = 'mutasi_aset';

    protected $fillable = [
        'no_mutasi',
        'jenis_aset',
        'kode_aset',
        'nama_aset',
        'lokasi_lama',
        'lokasi_baru',
        'tanggal_mutasi',
        'keterangan',
    ];
}