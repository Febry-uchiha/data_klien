<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // 1. Tampilkan Form Login
    public function showLogin()
    {
        // Jika sudah login, jangan kasih masuk halaman login lagi, langsung ke dashboard
        if (session()->has('sudah_login')) {
            return redirect()->route('klien.index');
        }
        return view('login');
    }

    // 2. Proses Cek Password
    public function processLogin(Request $request)
    {
        // --- PASSWORD SETTING DI SINI ---
        $password_benar = "admin123"; 
        // --------------------------------

        if ($request->password == $password_benar) {
            session(['sudah_login' => true]); // Simpan tiket masuk
            return redirect()->route('klien.index');
        }

        return back()->with('error', 'Password salah bos!');
    }

    // 3. Logout
    public function logout()
    {
        session()->forget('sudah_login'); // Robek tiket masuk
        return redirect()->route('login');
    }
}