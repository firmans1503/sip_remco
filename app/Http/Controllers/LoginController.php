<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function tampilLogin()
    {
        return view('auth.login');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $pengguna = Pengguna::where('email', $request->email)->first();

        if (!$pengguna || !Hash::check($request->password, $pengguna->password)) {
            return back()->with('error', 'Email atau password salah!');
        }

        Auth::login($pengguna);

        // Simpan session manual
        $request->session()->put('id_user', $pengguna->id);
        $request->session()->put('nama', $pengguna->nama);
        $request->session()->put('peran', $pengguna->peran);

        // Redirect berdasarkan peran
        if ($pengguna->peran === 'pengawas') {
            return redirect()->route('pengawas.dashboard');
        } elseif ($pengguna->peran === 'hrd') {
            return redirect()->route('dashboard.hrd');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flush(); // hapus semua session
        return redirect('/login');
    }
}
