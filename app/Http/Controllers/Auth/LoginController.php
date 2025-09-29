<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // **PERBAIKAN KRUSIAL DI SINI**
            if (Auth::user()->role === 'admin') {
                // Mengarahkan admin ke rute yang benar: /admin/dashboard
                // Pastikan Anda telah menamai rute admin dashboard sebagai 'admin.dashboard' di web.php
                return redirect()->route('admin.dashboard'); 
            }
            
            // Redirect user biasa ke beranda utama
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}