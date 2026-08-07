<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetPerabotKantor extends Model
{
    use HasFactory;

    protected $table = 'aset_perabot_kantor';

    protected $fillable = [
        'kode_aset',
        'nama_perabot',
        'jenis_perabot',
        'merek',
        'bahan',
        'jumlah',
        'asal_perolehan_id',
        'tanggal_perolehan',
        'kondisi',
        'keterangan',
        'foto',
    ];

    // ================= RELATION =================
    public function asalPerolehan()
    {
        return $this->belongsTo(AsalPerolehan::class);
    }
}