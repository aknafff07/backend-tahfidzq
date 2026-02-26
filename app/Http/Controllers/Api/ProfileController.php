<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\SantriProfile;

class ProfileController extends Controller
{
    // 1. LIHAT PROFIL LENGKAP
    public function show(Request $request)
    {
        // Ambil user yang login beserta data profil dan halaqohnya
        $user = $request->user()->load(['santriProfile', 'santriProfile.halaqoh']);

        return response()->json([
            'message' => 'Data profil berhasil diambil',
            'data' => $user
        ]);
    }

    // 2. UPDATE PROFIL SANTRI
    public function update(Request $request)
    {
        $user = $request->user();

        // Cek role
        if ($user->role !== 'santri') {
            return response()->json(['message' => 'Hanya santri yang punya profil detail'], 403);
        }

        // Validasi Input
        $validator = Validator::make($request->all(), [
            'nis' => 'nullable|string',
            'birth_date' => 'nullable|date', // Format YYYY-MM-DD
            'guardian_name' => 'required|string',
            'guardian_phone' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Update tabel santri_profiles
        // updateOrCreate: Jika belum ada dibuatkan, jika sudah ada diupdate
        $profile = SantriProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nis' => $request->nis,
                'birth_date' => $request->birth_date,
                'guardian_name' => $request->guardian_name,
                'guardian_phone' => $request->guardian_phone,
            ]
        );

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'data' => $profile
        ]);
    }
}
