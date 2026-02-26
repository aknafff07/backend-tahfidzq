<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Halaqoh;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Models\SantriProfile; // <--- JANGAN LUPA TAMBAHKAN INI

class HalaqohController extends Controller
{
    // Cek apakah user adalah Admin
    private function isAdmin($user)
    {
        return $user->role === 'admin';
    }

    // 1. LIST SEMUA HALAQOH (Untuk dilihat Admin)
    public function index(Request $request)
    {
        if (!$this->isAdmin($request->user())) {
            return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
        }

        // Ambil data halaqoh beserta nama Ustadz-nya
        $halaqohs = Halaqoh::with('ustadz')->get();

        return response()->json([
            'message' => 'Data Halaqoh berhasil diambil',
            'data' => $halaqohs
        ]);
    }

    // 2. BUAT HALAQOH BARU
    public function store(Request $request)
    {
        if (!$this->isAdmin($request->user())) {
            return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            // Pastikan ID ustadz ada di tabel users DAN role-nya ustadz (optional check logic)
            'ustadz_id' => 'required|exists:users,id',
            'schedule' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Tambahan: Pastikan ID yang dimasukkan benar-benar Ustadz (bukan santri)
        $calonUstadz = User::find($request->ustadz_id);
        if ($calonUstadz->role !== 'ustadz') {
            return response()->json(['message' => 'User ID tersebut bukan seorang Ustadz!'], 422);
        }

        $halaqoh = Halaqoh::create([
            'name' => $request->name,
            'ustadz_id' => $request->ustadz_id,
            'schedule' => $request->schedule,
        ]);

        return response()->json([
            'message' => 'Halaqoh berhasil dibuat',
            'data' => $halaqoh
        ], 201);
    }

    // 3. EDIT HALAQOH
    public function update(Request $request, $id)
    {
        if (!$this->isAdmin($request->user())) {
            return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
        }

        $halaqoh = Halaqoh::find($id);
        if (!$halaqoh) {
            return response()->json(['message' => 'Halaqoh tidak ditemukan'], 404);
        }

        // Validasi input (boleh update sebagian)
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'ustadz_id' => 'exists:users,id',
            'schedule' => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Update data
        $halaqoh->update($request->all());

        return response()->json([
            'message' => 'Halaqoh berhasil diupdate',
            'data' => $halaqoh
        ]);
    }

    // 4. HAPUS HALAQOH
    public function destroy(Request $request, $id)
    {
        if (!$this->isAdmin($request->user())) {
            return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
        }

        $halaqoh = Halaqoh::find($id);
        if (!$halaqoh) {
            return response()->json(['message' => 'Halaqoh tidak ditemukan'], 404);
        }

        $halaqoh->delete();

        return response()->json([
            'message' => 'Halaqoh berhasil dihapus'
        ]);
    }

    // FITUR TAMBAHAN: Masukkan Santri ke Halaqoh
    public function addSantri(Request $request)
    {
        // 1. Cek Admin
        if (!$this->isAdmin($request->user())) {
            return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
        }

        // 2. Validasi
        $validator = Validator::make($request->all(), [
            'santri_id' => 'required|exists:users,id', // ID User si Santri
            'halaqoh_id' => 'required|exists:halaqohs,id', // ID Kelas tujuannya
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 3. Cari Profil Santri
        // Kita cari berdasarkan user_id (akun loginnya)
        $profile = SantriProfile::where('user_id', $request->santri_id)->first();

        if (!$profile) {
            return response()->json(['message' => 'Profil santri tidak ditemukan. Pastikan user tersebut role-nya santri.'], 404);
        }

        // 4. Update Halaqoh ID
        $profile->update([
            'halaqoh_id' => $request->halaqoh_id
        ]);

        return response()->json([
            'message' => 'Santri berhasil dimasukkan ke Halaqoh',
            'data' => $profile
        ]);
    }

    // FITUR KHUSUS USTADZ: Lihat Santri di Halaqoh Saya
    public function myStudents(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'ustadz') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Cari Halaqoh yang dipegang oleh Ustadz ini
        // Kita load relasi 'santris' (profil) dan 'santris.user' (data nama/email)
        $halaqoh = Halaqoh::where('ustadz_id', $user->id)
                          ->with(['santris.user'])
                          ->first();

        if (!$halaqoh) {
            return response()->json(['message' => 'Anda belum memiliki halaqoh'], 404);
        }

        return response()->json([
            'message' => 'Data santri berhasil diambil',
            'halaqoh_name' => $halaqoh->name,
            'data' => $halaqoh->santris // List santri
        ]);
    }
}
