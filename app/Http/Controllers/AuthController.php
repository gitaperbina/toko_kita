<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials))
        {
            $request->session()->regenerate();

            if (Auth::user()->role == 'pustakawan') {
                return redirect()->route('buku.index');
            }

            if (Auth::user()->role == 'admin_produk') {
                return redirect()->route('produk.index');
            }

            if (Auth::user()->role == 'customer_produk') {
                return redirect()->route('produk.index');
            }

            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'Email atau Password salah'
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}