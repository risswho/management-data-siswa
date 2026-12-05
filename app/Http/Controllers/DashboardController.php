<?php

namespace App\Http\Controllers;

use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalSiswa' => Siswa::count(),

            'siswaLaki' => Siswa::where(
                'jenis_kelamin', 'L'
            )->count(),

            'siswaPerempuan' => Siswa::where(
                'jenis_kelamin', 'P'
            )->count(),

            'siswas' => Siswa::latest()->take(5)->get()
        ]);
    }
}
