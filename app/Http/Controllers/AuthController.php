<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function formLogin()
    {
        return view('auth.login');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $pengguna = Pengguna::where('email', $request->email)->first();

        if (!$pengguna || !Hash::check($request->password, $pengguna->password)) {
            return back()->with('error', 'Email atau password salah.');
        }

        // Simpan session
        session([
            'pengguna_id' => $pengguna->id,
            'nama_pegawai' => $pengguna->nama,
            'peran' => $pengguna->peran
        ]);

        // Redirect berdasarkan peran
        if ($pengguna->peran == 'hrd') {
            return redirect()->route('hrd.dashboard'); // nanti buat route HRD
        }

        if ($pengguna->peran == 'pengawas') {
            return redirect()->route('pengawas.dashboard');
        }
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
