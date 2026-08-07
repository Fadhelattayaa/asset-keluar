<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenghapusanAset extends Model
{
    use HasFactory;

    protected $table = 'penghapusan_aset';

    protected $fillable = [
        'no_penghapusan',
        'jenis_aset',
        'kode_aset',
        'nama_aset',
        'tanggal_penghapusan',
        'metode_penghapusan',
        'alasan_penghapusan',
        'keterangan',
    ];
}