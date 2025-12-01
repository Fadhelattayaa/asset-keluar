<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// ➜ Tambahkan ini
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class AssetKeluar extends Model
{
    use HasFactory;

    // ➜ Aktifkan Log Activity
    use LogsActivity;

    protected $fillable = [
        'peminjam_id',
        'asset_id',
        'titik_koordinat',
        'foto',
        'tanggal_mulai',
        'tanggal_berakhir',
        'keterangan',
        'catatan',
    ];

    // ➜ Konfigurasi log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll() // semua perubahan attribute dicatat
            ->useLogName('AssetKeluar') // nama kategori log
            ->setDescriptionForEvent(
                fn(string $eventName) => "Data asset keluar telah di-{$eventName}"
            );
    }

    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
