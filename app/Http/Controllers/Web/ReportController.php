<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Halaqoh;
use App\Models\Setoran;
use Barryvdh\DomPDF\Facade\Pdf; // Import PDF Facade

class ReportController extends Controller
{
    // 1. Tampilkan Halaman Pilihan Laporan
    public function index()
    {
        $halaqohs = Halaqoh::all();
        return view('reports.index', compact('halaqohs'));
    }

    // 2. Proses Cetak PDF
    public function printPdf(Request $request)
    {
        $request->validate([
            'halaqoh_id' => 'required|exists:halaqohs,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        // Ambil Data Halaqoh
        $halaqoh = Halaqoh::with('ustadz')->find($request->halaqoh_id);

        // Ambil Data Setoran di rentang tanggal tersebut, filter berdasarkan santri di halaqoh ini
        // Logic: Cari setoran dimana santri_id ada di dalam daftar santri halaqoh ini
        $setorans = Setoran::whereIn('santri_id', $halaqoh->santris()->pluck('user_id'))
                           ->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
                           ->with(['santri', 'surah'])
                           ->orderBy('created_at', 'desc')
                           ->get();

        // Load View khusus PDF
        $pdf = Pdf::loadView('reports.pdf_template', [
            'halaqoh' => $halaqoh,
            'setorans' => $setorans,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        // Download file
        return $pdf->download('Laporan_Hafalan_' . time() . '.pdf');
    }
}
