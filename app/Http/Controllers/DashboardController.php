<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\AsetElektronik;
use App\Models\AsetKendaraan;
use App\Models\AsetPerabotKantor;
use App\Models\MutasiAset;
use App\Models\PemeliharaanAset;
use App\Models\Peminjam;
use App\Models\PeminjamanAset;
use App\Models\PenempatanAset;
use App\Models\PenghapusanAset;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD USER
        |--------------------------------------------------------------------------
        */
        if ($user->roles->contains('name', 'Peminjam')) {

            $data = [
                'title' => 'Dashboard Peminjam',

                'total_pengajuan' => PeminjamanAset::where('user_id', $user->id)->count(),

                'menunggu' => PeminjamanAset::where('user_id', $user->id)
                    ->where('status', 'Menunggu')
                    ->count(),

                'disetujui' => PeminjamanAset::where('user_id', $user->id)
                    ->where('status', 'Disetujui')
                    ->count(),

                'ditolak' => PeminjamanAset::where('user_id', $user->id)
                    ->where('status', 'Ditolak')
                    ->count(),

                'selesai' => PeminjamanAset::where('user_id', $user->id)
                    ->where('status', 'Selesai')
                    ->count(),

                'riwayatPeminjaman' => PeminjamanAset::where('user_id', $user->id)
                    ->latest()
                    ->get(),
            ];

            return view('dashboard_peminjam', $data);
        }

        /*
        |--------------------------------------------------------------------------
        | DATA DASHBOARD (ADMIN /  KEPALA DINAS)
        |--------------------------------------------------------------------------
        */
        $data = [
            'title' => 'Dashboard',

            'total_aset_kendaraan'      => AsetKendaraan::count(),
            'total_aset_elektronik'     => AsetElektronik::count(),
            'total_aset_perabot_kantor' => AsetPerabotKantor::count(),
            'total_peminjam'            => Peminjam::count(),
            'total_peminjaman_aset'     => PeminjamanAset::count(),
            'total_penempatan_aset'     => PenempatanAset::count(),
            'total_mutasi_aset'         => MutasiAset::count(),
            'total_pemeliharaan_aset'   => PemeliharaanAset::count(),
            'total_penghapusan_aset'    => PenghapusanAset::count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD KEPALA DINAS
        |--------------------------------------------------------------------------
        */
        if ($user->roles->contains('name', 'Kepala Dinas')) {
            $data['title'] = 'Dashboard Kepala Dinas';

            return view('dashboard_kepala_dinas', $data);
        }

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN
        |--------------------------------------------------------------------------
        */
        try {
            $logs = Activity::latest()->take(5)->get();
        } catch (\Exception $e) {
            $logs = collect();
        }

        $data['logs'] = $logs;

        return view('dashboard', $data);
    }

    }