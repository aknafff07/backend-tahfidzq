<?php
namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Halaqoh;
use App\Models\Setoran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSantri = User::where('role', 'santri')->count();
        $totalUstadz = User::where('role', 'ustadz')->count();
        $totalHalaqoh = Halaqoh::count();
        $setoranHariIni = Setoran::whereDate('created_at', now())->count();

        return view('dashboard', compact('totalSantri', 'totalUstadz', 'totalHalaqoh', 'setoranHariIni'));
    }
}
