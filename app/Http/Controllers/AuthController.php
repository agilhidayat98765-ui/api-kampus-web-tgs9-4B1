<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // 1. Fitur Register (Untuk mendaftarkan Admin atau User Biasa)
    public function register(Request $request)
    {
        // Mengecek apakah data yang dikirim lengkap
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'in:admin,user' // Memastikan role hanya boleh diisi 'admin' atau 'user'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // Menyimpan data ke database tabel users
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Password disandikan agar aman
            'role' => $request->role ?? 'user' // Jika role tidak diisi, otomatis menjadi 'user' biasa
        ]);

        return response()->json([
            'message' => 'Akun berhasil didaftarkan!',
            'user' => $user
        ], 201);
    }

    // 2. Fitur Login (Mengecek akun dan memberikan Kunci JWT)
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Jika email atau password salah, tolak!
        if (!$token = auth()->guard('api')->attempt($credentials)) {
            return response()->json(['error' => 'Email atau Password salah!'], 401);
        }

        // Jika benar, berikan Token JWT beserta informasi role-nya
        return response()->json([
            'message' => 'Login Berhasil!',
            'token' => $token,
            'role' => auth()->guard('api')->user()->role
        ]);
    }
}