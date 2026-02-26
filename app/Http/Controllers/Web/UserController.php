<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SantriProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 1. DAFTAR USER
    public function index()
    {
        // Ambil data user terbaru, 10 per halaman
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    // 2. FORM TAMBAH
    public function create()
    {
        return view('users.create');
    }

    // 3. PROSES SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,ustadz,santri',
        ]);

        // Buat User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Jika Santri, buatkan profil kosong (agar tidak error di mobile)
        if ($request->role === 'santri') {
            SantriProfile::create([
                'user_id' => $user->id,
                'guardian_name' => '-',
                'guardian_phone' => '-'
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    // 4. FORM EDIT
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // 5. PROSES UPDATE
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // Update password hanya jika diisi (biar tidak kereset kalau kosong)
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate');
    }

    // 6. HAPUS USER
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
