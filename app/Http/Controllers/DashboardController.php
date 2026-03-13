<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Krs;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('mahasiswa.dashboard');
    }

    public function admin()
    {
        $stats = [
            'total_mahasiswa' => Mahasiswa::count(),
            'total_mata_kuliah' => MataKuliah::count(),
            'total_krs' => Krs::count(),
        ];
        return view('dashboards.admin', compact('stats'));
    }

    public function mahasiswa()
    {
        $user = auth()->user();
        $mahasiswa = $user->mahasiswa;
        
        if (!$mahasiswa) {
            // If user is mahasiswa but no mahasiswas record, we might need to handle it.
            // For now, abort.
            abort(404, 'Data Mahasiswa tidak ditemukan.');
        }

        $krs = Krs::with('mataKuliah')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->get();
            
        $total_sks = $krs->sum(function($item) {
            return $item->mataKuliah->sks;
        });

        return view('dashboards.mahasiswa', compact('mahasiswa', 'krs', 'total_sks'));
    }
}
