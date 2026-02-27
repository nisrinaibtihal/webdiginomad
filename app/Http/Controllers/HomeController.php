<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\karyawans;
use App\Models\jadwals;
use App\Models\absensis;
use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        $totalKaryawan = karyawans::count();
        $totalJadwal = jadwals::count();
        $totalAbsen = absensis::count();
        $totalEvent = Event::count();

        // Hitung kehadiran hari ini
        $hadir = absensis::whereDate('tanggal', now())->where('status_karyawan', 'Hadir')->count();
        $izin  = absensis::whereDate('tanggal', now())->where('status_karyawan', 'Izin')->count();
        $sakit = absensis::whereDate('tanggal', now())->where('status_karyawan', 'Sakit')->count();
        $alfa  = absensis::whereDate('tanggal', now())->where('status_karyawan', 'Alfa')->count();

        return view('Home.home', compact(
            'totalKaryawan',
            'totalJadwal',
            'totalAbsen',
            'totalEvent',
            'hadir',
            'izin',
            'sakit',
            'alfa'
        ));
    }
}
