<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        // Ambil notifikasi milik user yang sedang login
        // Urutkan dari yang terbaru (latest)
        $notifs = Notification::where('user_id', $request->user()->id)
                              ->latest()
                              ->take(20) // Ambil 20 terakhir saja biar ringan
                              ->get();

        return response()->json(['data' => $notifs]);
    }

    // Opsional: Tandai sudah dibaca (bisa dikembangkan nanti)
}
