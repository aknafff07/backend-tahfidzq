<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Setting; // Pastikan Model Setting di-import
use App\Models\SantriProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // REGISTER (DAFTAR BARU)
    public function register(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:santri,ustadz', // Role yang boleh daftar via HP
            'kode_rahasia' => 'nullable|string' // Wajib diisi jika role = ustadz
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 2. LOGIKA KEAMANAN: Cek Kode Rahasia Ustadz
        if ($request->role === 'ustadz') {

            // Ambil kode yang benar dari Database (Tabel Settings)
            // Jika belum disetting admin, defaultnya kita anggap 'GURU2026' atau kosong
            $kodeBenar = Setting::where('key', 'kode_ustadz')->value('value');

            // Jika admin belum setting apa-apa, kita cegah pendaftaran demi keamanan
            if (!$kodeBenar) {
                return response()->json([
                    'message' => 'Pendaftaran Ustadz ditutup sementara (Kode belum disetting Admin).'
                ], 403);
            }

            // Bandingkan Inputan User vs Kode Database
            if ($request->kode_rahasia !== $kodeBenar) {
                return response()->json([
                    'message' => 'Kode Rahasia SALAH! Silakan minta kode terbaru ke Admin Pesantren.'
                ], 403);
            }
        }

        // 3. Buat User Baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // 4. Jika Santri, Buatkan Profil Kosong (Penting agar tidak error di aplikasi)
        if ($user->role === 'santri') {
            SantriProfile::create([
                'user_id' => $user->id,
                'guardian_name' => '-',
                'guardian_phone' => '-'
            ]);
        }

        // 5. Generate Token (Agar langsung login setelah daftar)
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi Berhasil',
            'data' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer'
        ], 201);
    }

    // LOGIN
    // LOGIN (BISA EMAIL ATAU NAMA)
    public function login(Request $request)
    {
        // 1. Ambil inputan user
        // Kita tetap terima parameter 'email' dari Flutter biar gak perlu ubah banyak kodingan
        $input = $request->input('email');
        $password = $request->input('password');

        // 2. Cek apakah inputan ini format Email valid?
        $loginType = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        // 3. Coba Login ke Database
        if (!Auth::attempt([$loginType => $input, 'password' => $password])) {
            return response()->json([
                'message' => 'Data login tidak ditemukan (Cek Nama/Email dan Password)'
            ], 401);
        }

        // 4. Ambil User
        // Kita cari berdasarkan kolom yang sesuai (email atau name)
        $user = User::where($loginType, $input)->firstOrFail();

        // 5. Cek Role (Admin dilarang di HP)
        if ($user->role === 'admin') {
            return response()->json([
                'message' => 'Akun Admin harap login melalui Website Dashboard.'
            ], 403);
        }

        // 6. Buat Token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login Berhasil',
            'data' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer'
        ]);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        // Hapus token yang sedang dipakai
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout Berhasil'
        ]);
    }
}
