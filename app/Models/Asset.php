<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// ➜ Tambahkan ini
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Asset extends Model
{
    use HasFactory;

    // ➜ Aktifkan log activity
    use LogsActivity;

    protected $fillable = [
        'register',
        'barang_id',
        'merk',
        'model_type',
        'kondisi',
        'bahan',
        'asal_perolehan_id',
        'keterangan',
        'tanggal_perolehan',

        // 🔹 tambahan untuk data kendaraan
        'no_rangka',
        'no_mesin',
        'no_polisi',
        'no_bpkb',
    ];

    // ➜ Setup konfigurasi log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll() // log semua perubahan field
            ->useLogName('Asset') // nama log
            ->setDescriptionForEvent(
                fn(string $eventName) => "Data asset telah di-{$eventName}" // created/updated/deleted
            );
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function asalPerolehan()
    {
        return $this->belongsTo(AsalPerolehan::class);
    }

    // 🔹 Relasi ke AssetKeluar
    public function assetKeluar()
    {
        return $this->hasMany(AssetKeluar::class);
    }
}
