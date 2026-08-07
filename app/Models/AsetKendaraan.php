<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetKendaraan extends Model
{
    use HasFactory;

    protected $table = 'aset_kendaraan';

    protected $fillable = [
        'kode_aset',
        'nama_kendaraan',
        'jenis_kendaraan',
        'merek',
        'nomor_polisi',
        'nomor_rangka',
        'nomor_mesin',
        'nomor_bpkb',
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