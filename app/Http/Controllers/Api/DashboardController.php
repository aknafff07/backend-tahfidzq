<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setoran;

class DashboardController extends Controller
{
    public function santriStats(Request $request)
    {
        $user = $request->user();

        // 1. Ambil semua setoran yang SUDAH LULUS (Approved)
        $setorans = Setoran::where('santri_id', $user->id)
                           ->where('status', 'approved')
                           ->get();

        // 2. Hitung Total Ayat
        // Rumus: (Ayat Akhir - Ayat Awal) + 1. Contoh: Ayat 1 s.d 5 = (5-1)+1 = 5 ayat.
        $totalAyat = $setorans->sum(function ($item) {
            return ($item->ayat_end - $item->ayat_start) + 1;
        });

        // 3. Tentukan Target (Misal: Juz 30 ada kira-kira 570 ayat)
        $targetAyat = 570;

        // Hitung Persentase (Max 100%)
        $percentage = ($totalAyat / $targetAyat) * 100;
        if ($percentage > 100) $percentage = 100;

        return response()->json([
            'total_ayat' => $totalAyat,
            'target_ayat' => $targetAyat,
            'percentage' => round($percentage, 1), // Bulatkan 1 desimal
            'total_setoran' => $setorans->count()
        ]);
    }
}
