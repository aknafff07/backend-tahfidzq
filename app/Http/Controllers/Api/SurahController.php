<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Surah;

class SurahController extends Controller
{
    public function index()
    {
        // Ambil semua data surah
        return response()->json([
            'data' => Surah::all()
        ]);
    }
}
