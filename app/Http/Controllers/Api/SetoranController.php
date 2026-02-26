<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setoran;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Notification;

class SetoranController extends Controller
{
    // FITUR 1: Ajukan Setoran Baru

public function store(Request $request)
{
    // 1. Validasi (Longgarkan sedikit mimetypes agar tidak rewel)
    $validator = Validator::make($request->all(), [
        'surah_id' => 'required',
        'ayat_start' => 'required',
        'ayat_end' => 'required',
        'audio' => 'nullable|file|max:10240', // Max 10MB
    ]);

    if ($validator->fails()) return response()->json($validator->errors(), 422);

    // 2. Logika Simpan File
    $audioPath = null;
    if ($request->hasFile('audio')) {
        $file = $request->file('audio');
        // Kita beri nama file unik dengan ekstensi .m4a
        $filename = 'rec_' . time() . '_' . uniqid() . '.m4a';

        // Simpan ke storage/app/public/voice_notes
        $request->file('audio')->storeAs('voice_notes', $filename, 'public');

        // Simpan path relatif ke database
        $audioPath = 'voice_notes/' . $filename;
    }

    // 3. Simpan Data
    $setoran = Setoran::create([
        'santri_id' => $request->user()->id,
        'surah_id' => $request->surah_id,
        'ayat_start' => $request->ayat_start,
        'ayat_end' => $request->ayat_end,
        'recording_file' => $audioPath,
        'status' => 'pending',
    ]);

    return response()->json(['message' => 'Berhasil', 'data' => $setoran], 201);
}

    // FITUR 2: Lihat Riwayat Setoran Saya
    public function index(Request $request)
    {
        // Ambil semua setoran milik user yang sedang login, urutkan dari yang terbaru
        $riwayat = Setoran::where('santri_id', $request->user()->id)
                          ->with('surah') // Ikut sertakan nama surahnya
                          ->latest()
                          ->get();

        return response()->json([
            'message' => 'List setoran berhasil diambil',
            'data' => $riwayat
        ]);
    }

    // ... fungsi store dan index yang tadi biarkan saja

    // FITUR 3: Ustadz Menilai Setoran (Grading)
    public function update(Request $request, $id)
    {
        // 1. Cek Keamanan: Hanya Ustadz yang boleh akses
        if ($request->user()->role !== 'ustadz') {
            return response()->json(['message' => 'Anda bukan Ustadz!'], 403);
        }

        // 2. Validasi Input Nilai
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:approved,correction_needed',
            'score' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 3. Cari Data Setoran berdasarkan ID
        $setoran = Setoran::find($id);

        if (!$setoran) {
            return response()->json(['message' => 'Data setoran tidak ditemukan'], 404);
        }

        // 4. Update Data
        $setoran->update([
            'status' => $request->status,
            'score' => $request->score,
            'notes' => $request->notes,
            'ustadz_id' => $request->user()->id // Catat siapa ustadz yang menilai
        ]);

        // --- TAMBAHAN: BUAT NOTIFIKASI OTOMATIS ---
        // Kita cek statusnya untuk menentukan isi pesan
        $statusText = ($request->status == 'approved') ? 'DITERIMA (Lulus)' : 'PERLU PERBAIKAN';

        Notification::create([
            'user_id' => $setoran->santri_id, // Kirim ke Santri pemilik setoran
            'title' => 'Status Setoran Diperbarui',
            'message' => "Setoran surah {$setoran->surah->name_latin} ayat {$setoran->ayat_start}-{$setoran->ayat_end} telah dinilai: $statusText.",
        ]);
        // -------------------------------------------

        return response()->json([
            'message' => 'Setoran berhasil dinilai',
            'data' => $setoran
        ]);
    }

    // FITUR 4: Ustadz melihat setoran yang belum dinilai
    public function indexPending(Request $request)
    {
        // Cek apakah Ustadz
        if ($request->user()->role !== 'ustadz') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Ambil semua setoran yang statusnya 'pending'
        // Disertai data santri (nama) dan surah (nama)
        $data = Setoran::where('status', 'pending')
                       ->with(['santri', 'surah'])
                       ->orderBy('created_at', 'asc') // Yang setor duluan di atas
                       ->get();

        return response()->json(['data' => $data]);
    }

    // FITUR 5: Ustadz melihat riwayat spesifik satu santri
    public function historyBySantri(Request $request, $santriId)
    {
        // 1. Cek Role Ustadz
        if ($request->user()->role !== 'ustadz') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // 2. Ambil data setoran milik santri tersebut
        $data = Setoran::where('santri_id', $santriId)
                       ->with('surah') // Sertakan nama surah
                       ->orderBy('created_at', 'desc') // Terabru di atas
                       ->get();

        // 3. Hitung Statistik Ringkas
        $totalSetoran = $data->count();
        $rataRata = $data->whereNotNull('score')->avg('score');

        return response()->json([
            'summary' => [
                'total_setoran' => $totalSetoran,
                'average_score' => round($rataRata, 1)
            ],
            'history' => $data
        ]);
    }
}
