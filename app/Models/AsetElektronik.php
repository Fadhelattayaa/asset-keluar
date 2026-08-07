<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetElektronik extends Model
{
    use HasFactory;

    protected $table = 'aset_elektronik';

    protected $fillable = [
        'kode_aset',
        'nama_elektronik',
        'merek',
        'nomor_seri',
        'asal_perolehan_id',
        'tanggal_perolehan',
        'kondisi',
        'keterangan',
        'foto',
    ];

    public function asalPerolehan()
    {
        return $this->belongsTo(AsalPerolehan::class);
    }
}
