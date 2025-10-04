<?php
namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with('user')->orderBy('created_at','desc')->paginate(10);
        return view('admin.listpegawai', compact('pegawai'));
    }

    public function create() { return view('admin.tambahpegawai'); }

    public function store(Request $request) {
        $data = $request->validate([
            'nama'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6|confirmed',
            'jabatan'=>'nullable|string|max:255',
            'gaji'=>'nullable|numeric',
            'alamat'=>'nullable|string',
            'tanggal_masuk'=>'nullable|date',
            'jobdesk'=>'nullable|string',
            'foto'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/pegawai'), $filename);
            $data['foto'] = 'uploads/pegawai/' . $filename;
        } else {
            $data['foto'] = null;
        }

        $user = User::create([
            'name'=>$data['nama'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['password']),
            'role'=>'pegawai'
        ]);

        Pegawai::create([
            'user_id'=>$user->id,
            'nama'=>$data['nama'],
            'jabatan'=>$data['jabatan']??null,
            'gaji'=>$data['gaji']??null,
            'alamat'=>$data['alamat']??null,
            'tanggal_masuk'=>$data['tanggal_masuk']??null,
            'jobdesk'=>$data['jobdesk']??null,
            'foto'=>$data['foto']
        ]);

        return redirect()->route('dashboard.admin')->with('success','Pegawai berhasil dibuat.');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::with('user')->findOrFail($id);
        return view('admin.editpegawai', compact('pegawai'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::with('user')->findOrFail($id);

        $data = $request->validate([
            'nama'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email,' . $pegawai->user->id,
            'password'=>'nullable|min:6|confirmed',
            'jabatan'=>'nullable|string|max:255',
            'gaji'=>'nullable|numeric',
            'alamat'=>'nullable|string',
            'tanggal_masuk'=>'nullable|date',
            'jobdesk'=>'nullable|string',
            'foto'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $pegawai->user->update([
            'name'=>$data['nama'],
            'email'=>$data['email'],
        ]);

        if (!empty($data['password'])) {
            $pegawai->user->update([
                'password'=>Hash::make($data['password']),
            ]);
        }

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/pegawai'), $filename);
            $data['foto'] = 'uploads/pegawai/' . $filename;
        } else {
            $data['foto'] = $pegawai->foto;
        }

        $pegawai->update([
            'nama'=>$data['nama'],
            'jabatan'=>$data['jabatan']??null,
            'gaji'=>$data['gaji']??null,
            'alamat'=>$data['alamat']??null,
            'tanggal_masuk'=>$data['tanggal_masuk']??null,
            'jobdesk'=>$data['jobdesk']??null,
            'foto'=>$data['foto']
        ]);

        return redirect()->back()->with('success', 'Data pegawai berhasil di update');
    }

    public function show($id)
    {
        $pegawai = Pegawai::with('user')->findOrFail($id);
        return view('admin.profilpegawai', compact('pegawai'));
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $user = $pegawai->user;
        $pegawai->delete();
        $user->delete();

        return redirect()->route('pegawai.index')->with('success','Pegawai berhasil dihapus.');
    }

    public function profil(){
        $userId = Session::get('user_id');
        $user = User::find($userId);
        $pegawai = Pegawai::where('user_id', $userId)->first();
        if (!$pegawai) {
            return redirect()->route('dashboard.pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }
        $role = Session::get('user_role');
        if ($role === 'pegawai') {
            return view('pegawai.profil', compact('user', 'pegawai'));
        } else {
            return view('admin.profilpegawai', compact('user', 'pegawai'));
        }
    }

    public function profilPegawai(){
        $userId = Session::get('user_id');
        $user = User::find($userId);
        $pegawai = Pegawai::where('user_id', $userId)->first();
        if (!$pegawai) {
            return redirect()->route('dashboard.admin')->with('error', 'Data pegawai tidak ditemukan.');
        }
        return view('admin.profilpegawai', compact('user', 'pegawai'));
    }

    public function absen(){
        $userId = Session::get('user_id');
        $user = User::find($userId);
        $pegawai = Pegawai::where('user_id', $userId)->first();

        $absensi = Absensi::where('user_id', $userId)->orderBy('tanggal', 'desc')->get();

        return view('pegawai.absensi', compact('user', 'pegawai', 'absensi'));
    }

    public function absenSubmit(Request $request)
    {
        $userId = Session::get('user_id');
        $tanggalHariIni = date('Y-m-d');

        $existing = Absensi::where('user_id', $userId)->where('tanggal', $tanggalHariIni)->first();
        if ($existing) {
            return response()->json(['message' => 'Anda sudah absen hari ini'], 400);
        }

        Absensi::create([
            'user_id' => $userId,
            'tanggal' => $tanggalHariIni,
            'status' => 'Hadir'
        ]);

        return response()->json(['message' => 'Absen berhasil']);
    }
}
