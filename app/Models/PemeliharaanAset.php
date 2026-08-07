<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemeliharaanAset extends Model
{
    use HasFactory;

    protected $table = 'pemeliharaan_aset';

    protected $fillable = [
        'no_pemeliharaan',
        'jenis_aset',
        'kode_aset',
        'nama_aset',
        'tanggal_pemeliharaan',
        'jenis_pemeliharaan',
        'biaya',
        'keterangan'
    ];
}