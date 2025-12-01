<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Asset;
use App\Models\AssetKeluar;
use App\Models\User;
use App\Models\Peminjam;

// 👉 Tambahkan ini
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->hasRole('Superadmin')) {
            $data = [
                'title' => 'Dashboard Superadmin',
                'total_asset' => Asset::count(),
                'total_asset_keluar' => AssetKeluar::count(),
                'total_user' => User::count(),
                'total_peminjam' => Peminjam::count(),
            ];
        } elseif ($user->hasRole('Admin')) {
            $data = [
                'title' => 'Dashboard Admin',
                'total_asset' => Asset::count(),
                'total_asset_keluar' => AssetKeluar::count(),
                'total_peminjam' => Peminjam::count(),
            ];
        } elseif ($user->hasRole('Petugas lapangan')) {
            $data = [
                'title' => 'Dashboard Petugas lapangan',
                'total_asset_keluar' => AssetKeluar::count(),
                'total_asset_aktif' => AssetKeluar::whereNull('tanggal_berakhir')->count(),
            ];
        } elseif ($user->hasRole('Kepala Dinas')) {
            $data = [
                'title' => 'Dashboard Kepala Dinas',
                'total_asset' => Asset::count(),
                'total_asset_keluar' => AssetKeluar::count(),
            ];
        } else {
            $data = [
                'title' => 'Dashboard',
                'total_asset' => Asset::count(),
                'total_asset_keluar' => AssetKeluar::count(),
                'total_peminjam' => Peminjam::count(),
            ];
        }

        // 👉 Tambahkan log activity ringkasan 5 data terbaru
        try {
            $logs = Activity::latest()->take(5)->get();
        } catch (\Exception $e) {
            $logs = collect(); // kalau table belum ada, tidak error
        }

        $data['logs'] = $logs;

        return view('dashboard', $data);
    }
}
