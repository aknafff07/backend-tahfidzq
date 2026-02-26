<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyTarget;

class TargetController extends Controller
{
    // 1. LIHAT TARGET HARI INI
    public function index(Request $request)
    {
        $targets = DailyTarget::where('user_id', $request->user()->id)
                              ->whereDate('created_at', now()->today()) // Hanya hari ini
                              ->get();

        return response()->json(['data' => $targets]);
    }

    // 2. TAMBAH TARGET
    public function store(Request $request)
    {
        $request->validate(['content' => 'required|string']);

        $target = DailyTarget::create([
            'user_id' => $request->user()->id,
            'content' => $request->content
        ]);

        return response()->json(['message' => 'Target dibuat', 'data' => $target]);
    }

    // 3. UBAH STATUS (CEKLIS/UNCHECK)
    public function update(Request $request, $id)
    {
        $target = DailyTarget::where('user_id', $request->user()->id)->find($id);

        if (!$target) return response()->json(['message' => 'Not found'], 404);

        // Toggle status (Kalau true jadi false, kalau false jadi true)
        $target->update(['is_completed' => !$target->is_completed]);

        return response()->json(['message' => 'Status diubah', 'data' => $target]);
    }

    // 4. HAPUS TARGET
    public function destroy(Request $request, $id)
    {
        $target = DailyTarget::where('user_id', $request->user()->id)->find($id);
        if ($target) $target->delete();

        return response()->json(['message' => 'Dihapus']);
    }
}
