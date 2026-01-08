<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Models\Guru;
use App\Models\Siswa;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalSekolah' => Sekolah::count(),
            'totalGuru'    => Guru::count(),
            'totalSiswa'   => Siswa::count(),
        ]);
    }
}
