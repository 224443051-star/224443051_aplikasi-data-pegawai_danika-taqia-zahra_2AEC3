<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    public function absenHadir(Request $request)
    {
        $userId = Session::get('user_id');
        $tanggal = date('Y-m-d');

        // Check if already absen today
        $existing = Absensi::where('user_id', $userId)->where('tanggal', $tanggal)->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        Absensi::create([
            'user_id' => $userId,
            'tanggal' => $tanggal,
            'status' => 'Hadir',
            'is_confirmed' => true
        ]);

        return redirect()->back()->with('success', 'Absensi hadir berhasil.');
    }

    public function formTidakHadir()
    {
        return view('pegawai.absen_tidak_hadir');
    }

    public function absenTidakHadir(Request $request)
    {
        $request->validate([
            'alasan' => 'required|string',
        ]);

        $userId = Session::get('user_id');
        $tanggal = date('Y-m-d');

        // Check if already absen today
        $existing = Absensi::where('user_id', $userId)->where('tanggal', $tanggal)->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        Absensi::create([
            'user_id' => $userId,
            'tanggal' => $tanggal,
            'status' => 'Tidak Hadir',
            'alasan' => $request->alasan,
            'is_confirmed' => false
        ]);

        return redirect()->route('absen.tidakHadir.success');
    }

    public function tidakHadirSuccess()
    {
        return view('pegawai.absen_tidak_hadir_success');
    }

    public function listTidakHadir()
    {
        $absensi = Absensi::where('status', 'Tidak Hadir')->get();
        return view('admin.absenpegawai', compact('absensi'));
    }

    public function konfirmasiTidakHadir($id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->is_confirmed = true;
        $absensi->save();

        return redirect()->back()->with('success', 'Absensi tidak hadir telah dikonfirmasi.');
    }
}
