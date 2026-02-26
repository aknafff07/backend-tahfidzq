<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Surah;

class QuranController extends Controller
{
    // 1. AMBIL DAFTAR SURAH (Untuk Menu Utama)
    public function index()
    {
        // Ambil semua surah, tapi jangan bawa ayatnya dulu biar ringan
        $surahs = Surah::all();

        return response()->json([
            'message' => 'List Surah berhasil diambil',
            'data' => $surahs
        ]);
    }

    // 2. AMBIL DETAIL SURAH + AYAT (Untuk Halaman Baca/Setoran)
    public function show($id)
    {
        // Ambil surah beserta relasi 'ayats'
        $surah = Surah::with('ayats')->find($id);

        if (!$surah) {
            return response()->json(['message' => 'Surah tidak ditemukan'], 404);
        }

        return response()->json([
            'message' => 'Detail Surah berhasil diambil',
            'data' => $surah
        ]);
    }
}
