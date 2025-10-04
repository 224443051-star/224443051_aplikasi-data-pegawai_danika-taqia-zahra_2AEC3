<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pegawai;
use App\Models\Absensi;

class DashboardController extends Controller
{
    public function admin(Request $request)
    {
        $pendingAbsences = Absensi::where('status', 'Tidak Hadir')
            ->where('is_confirmed', false)
            ->get();

        $totalPegawai = Pegawai::count();
        $pegawaiHadir = Absensi::where('status', 'Hadir')->where('tanggal', date('Y-m-d'))->count();
        $pegawaiTidakHadir = Absensi::where('status', 'Tidak Hadir')->where('tanggal', date('Y-m-d'))->count();

        $pegawai = Pegawai::all();

        return view('dashboard.admin', compact('pendingAbsences', 'totalPegawai', 'pegawaiHadir', 'pegawaiTidakHadir', 'pegawai'));
    }

    public function pegawai(Request $request)
    {
        $userId = $request->session()->get('user_id');
        $user = User::find($userId);

        if (!$user) {
            $request->session()->invalidate();
            return redirect()->route('login');
        }

        $pegawai = Pegawai::where('user_id', $userId)->first();

        return view('dashboard.pegawai', compact('user', 'pegawai'));
    }
}
