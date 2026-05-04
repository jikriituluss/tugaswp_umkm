<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('login');
    }
    
    public function login_post(Request $request)
    {

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
           $request->session()->regenerate();
           
            return redirect()->route('admin.dashboard');
        }

       return back()->withErrors([
        'email'=> 'Email atau password salah',
       ])->onlyInput('email');
    }

    public function daftar()
    {
        return view('daftar');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
