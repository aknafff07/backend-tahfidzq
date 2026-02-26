<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Halaqoh;

class AttendanceController extends Controller
{
    // SIMPAN ABSENSI MASSAL
    public function store(Request $request)
    {
        $user = $request->user(); // Ustadz yg login

        // 1. Validasi Data
        $request->validate([
            'halaqoh_id' => 'required|exists:halaqohs,id',
            'attendances' => 'required|array', // Harus berupa list
            'attendances.*.user_id' => 'required|exists:users,id',
            'attendances.*.status' => 'required|in:hadir,sakit,izin,alpha',
        ]);

        // 2. Pastikan Halaqoh ini milik Ustadz tersebut (Keamanan)
        $halaqoh = Halaqoh::where('id', $request->halaqoh_id)
                          ->where('ustadz_id', $user->id)
                          ->first();

        if (!$halaqoh) {
            return response()->json(['message' => 'Halaqoh tidak valid / bukan milik Anda'], 403);
        }

        // 3. Simpan Data (Looping)
        foreach ($request->attendances as $item) {
            Attendance::create([
                'halaqoh_id' => $request->halaqoh_id,
                'user_id' => $item['user_id'],
                'status' => $item['status'],
                'notes' => $item['notes'] ?? null,
            ]);
        }

        return response()->json(['message' => 'Absensi berhasil disimpan']);
    }

    // RIWAYAT ABSENSI (Opsional, buat ngecek aja)
    public function index(Request $request) {
         // Logic sederhana ambil data hari ini
         return response()->json(['data' => Attendance::whereDate('created_at', now())->get()]);
    }
}
