<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanAset extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_aset';

    protected $fillable = [
    'no_peminjaman',
    'jenis_aset',
    'kode_aset',
    'nama_aset',
    'user_id',
    'tanggal_pinjam',
    'tanggal_kembali',
    'status',
    'keterangan',
];

    // ================= RELASI =================
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}