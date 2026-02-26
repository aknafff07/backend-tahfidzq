<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    // 1. REQUEST OTP (Kirim Email)
    public function requestOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        // Generate Kode 6 Digit
        $otp = rand(100000, 999999);

        // Simpan ke tabel password_reset_tokens
        // Kita hapus dulu token lama jika ada
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $otp, // Kita simpan OTP di kolom token
            'created_at' => now()
        ]);

        // Kirim Email Sungguhan
        try {
            $details = [
                'title' => 'Reset Password TahfidzQ',
                'body' => "Kode Verifikasi Anda adalah: $otp. Jangan berikan kode ini ke siapapun."
            ];

            // Kirim email mentah (Raw) biar simpel
            Mail::raw($details['body'], function($message) use ($request, $details) {
                $message->to($request->email)
                        ->subject($details['title']);
            });

            return response()->json(['message' => 'Kode OTP telah dikirim ke email Anda.']);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mengirim email: ' . $e->getMessage()], 500);
        }
    }

    // 2. VERIFIKASI OTP & GANTI PASSWORD
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required',
            'new_password' => 'required|min:6'
        ]);

        // Cek Token di Database
        $record = DB::table('password_reset_tokens')
                    ->where('email', $request->email)
                    ->where('token', $request->otp)
                    ->first();

        if (!$record) {
            return response()->json(['message' => 'Kode OTP Salah atau Kadaluarsa'], 400);
        }

        // Ganti Password User
        $user = User::where('email', $request->email)->first();
        $user->update(['password' => Hash::make($request->new_password)]);

        // Hapus token agar tidak bisa dipakai lagi
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json(['message' => 'Password berhasil diubah! Silakan login.']);
    }
}
