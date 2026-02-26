<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Halaqoh;
use App\Models\User;
use App\Models\SantriProfile;
use Illuminate\Http\Request;

class HalaqohController extends Controller
{
    // 1. LIST HALAQOH
    public function index()
    {
        $halaqohs = Halaqoh::with('ustadz')->withCount('santris')->get();
        return view('halaqohs.index', compact('halaqohs'));
    }

    // 2. FORM TAMBAH (Butuh Data Ustadz)
    public function create()
    {
        // Ambil user yang role-nya Ustadz saja
        $ustadzs = User::where('role', 'ustadz')->get();
        return view('halaqohs.create', compact('ustadzs'));
    }

    // 3. SIMPAN HALAQOH
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'ustadz_id' => 'required|exists:users,id',
        ]);

        Halaqoh::create($request->all());

        return redirect()->route('halaqohs.index')->with('success', 'Halaqoh berhasil dibuat');
    }

    // 4. DETAIL HALAQOH & MANAJEMEN ANGGOTA (PENTING)
    public function show(Halaqoh $halaqoh)
    {
        // Ambil santri yang sudah ada di kelas ini
        $members = SantriProfile::where('halaqoh_id', $halaqoh->id)->with('user')->get();

        // Ambil santri yang BELUM punya kelas (agar admin mudah milihnya)
        $availableSantris = SantriProfile::whereNull('halaqoh_id')->with('user')->get();

        return view('halaqohs.show', compact('halaqoh', 'members', 'availableSantris'));
    }

    // 5. EDIT HALAQOH
    public function edit(Halaqoh $halaqoh)
    {
        $ustadzs = User::where('role', 'ustadz')->get();
        return view('halaqohs.edit', compact('halaqoh', 'ustadzs'));
    }

    // 6. UPDATE HALAQOH
    public function update(Request $request, Halaqoh $halaqoh)
    {
        $request->validate(['name' => 'required', 'ustadz_id' => 'required']);
        $halaqoh->update($request->all());
        return redirect()->route('halaqohs.index')->with('success', 'Data Halaqoh diupdate');
    }

    // 7. HAPUS HALAQOH
    public function destroy(Halaqoh $halaqoh)
    {
        $halaqoh->delete();
        return redirect()->route('halaqohs.index')->with('success', 'Halaqoh dihapus');
    }

    // --- FITUR TAMBAHAN: MASUKKAN SANTRI KE KELAS ---
    public function addMember(Request $request, $halaqohId)
    {
        $request->validate(['santri_profile_id' => 'required']);

        $profile = SantriProfile::find($request->santri_profile_id);
        $profile->update(['halaqoh_id' => $halaqohId]);

        return back()->with('success', 'Santri berhasil ditambahkan ke kelas');
    }

    // --- FITUR TAMBAHAN: KELUARKAN SANTRI DARI KELAS ---
    public function removeMember($santriProfileId)
    {
        $profile = SantriProfile::find($santriProfileId);
        $profile->update(['halaqoh_id' => null]); // Set jadi null (tanpa kelas)

        return back()->with('success', 'Santri dikeluarkan dari kelas');
    }
}
