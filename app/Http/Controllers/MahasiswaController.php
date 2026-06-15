<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Validator;

class MahasiswaController extends Controller
{
    // READ: Melihat semua data (Bisa diakses Admin dan User)
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return response()->json($mahasiswas, 200);
    }

    // CREATE: Menambah data baru (HANYA ADMIN)
    public function store(Request $request)
    {
        // Cek apakah yang login adalah admin
        if (auth()->guard('api')->user()->role !== 'admin') {
            return response()->json(['error' => 'Akses ditolak! Hanya Admin yang bisa menambah data.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'nim' => 'required|string|unique:mahasiswas',
            'nama_lengkap' => 'required|string',
            'program_studi' => 'required|string',
            'angkatan' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $mahasiswa = Mahasiswa::create($request->all());
        return response()->json(['message' => 'Data mahasiswa berhasil ditambahkan!', 'data' => $mahasiswa], 201);
    }

    // READ SPESIFIK: Melihat data satu mahasiswa saja (Bisa diakses Admin dan User)
    public function show($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) {
            return response()->json(['error' => 'Data mahasiswa tidak ditemukan'], 404);
        }
        return response()->json($mahasiswa, 200);
    }

    // UPDATE: Mengubah data (HANYA ADMIN)
    public function update(Request $request, $id)
    {
        if (auth()->guard('api')->user()->role !== 'admin') {
            return response()->json(['error' => 'Akses ditolak! Hanya Admin yang bisa mengedit data.'], 403);
        }

        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) {
            return response()->json(['error' => 'Data mahasiswa tidak ditemukan'], 404);
        }

        $mahasiswa->update($request->all());
        return response()->json(['message' => 'Data mahasiswa berhasil diperbarui!', 'data' => $mahasiswa], 200);
    }

    // DELETE: Menghapus data (HANYA ADMIN)
    public function destroy($id)
    {
        if (auth()->guard('api')->user()->role !== 'admin') {
            return response()->json(['error' => 'Akses ditolak! Hanya Admin yang bisa menghapus data.'], 403);
        }

        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) {
            return response()->json(['error' => 'Data mahasiswa tidak ditemukan'], 404);
        }

        $mahasiswa->delete();
        return response()->json(['message' => 'Data mahasiswa berhasil dihapus!'], 200);
    }
}