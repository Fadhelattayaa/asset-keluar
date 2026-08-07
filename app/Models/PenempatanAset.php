<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenempatanAset extends Model
{
    use HasFactory;

    protected $table = 'penempatan_aset';

    protected $fillable = [
        'no_penempatan',
        'jenis_aset',
        'kode_aset',
        'nama_aset',
        'lokasi',
        'tanggal_penempatan',
        'keterangan',
    ];
}