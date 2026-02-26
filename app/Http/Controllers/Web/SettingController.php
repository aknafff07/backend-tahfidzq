<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    // Tampilkan Form
    public function index()
    {
        // Ambil settingan kode_ustadz
        $setting = Setting::where('key', 'kode_ustadz')->first();
        return view('settings.index', compact('setting'));
    }

    // Update Kode
    public function update(Request $request)
    {
        $request->validate(['kode_ustadz' => 'required|min:3']);

        // Update di database
        Setting::where('key', 'kode_ustadz')->update([
            'value' => $request->kode_ustadz
        ]);

        return back()->with('success', 'Kode Rahasia berhasil diperbarui!');
    }
}
