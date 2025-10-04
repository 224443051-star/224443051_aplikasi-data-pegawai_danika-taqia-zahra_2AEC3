<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

   public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email atau password salah')->withInput();
        }

        // simpan session
        Session::put('user_id', $user->id);
        Session::put('user_role', $user->role);

        // redirect sesuai role
        if ($user->role === 'admin') {
            return redirect()->route('dashboard.admin');
        } elseif ($user->role === 'pegawai') {
            return redirect()->route('dashboard.pegawai');
        } else {
            // jika role lain atau tidak terdefinisi
            return redirect()->route('login')->with('error', 'Role tidak dikenali');
        }
    }


    public function logout(Request $request)
    {
        Session::forget('user_id');
        Session::forget('user_role');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout');
    }
}
