<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthApiController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 2. Mengecek kredensial
        $user = User::where('email', $request->email)->first();

        // 3. Jika email tidak ditemukan ATAU password salah
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Login gagal! Email atau password salah.'
            ], 401);
        }

        // 4. Jika berhasil, buat token Sanctum
        $token = $user->createToken('token_aplikasi_mobile')->plainTextToken;

        // 5. Kirim token ke client
        return response()->json([
            'message' => 'Login Berhasil',
            'data_user' => $user->name,
            'token' => $token
        ], 200);
    }
}