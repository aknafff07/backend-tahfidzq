@extends('layouts.app')

@section('content')

<div class="max-w-lg mx-auto">

    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-darkText">Pengaturan Sistem</h1>
        <p class="text-gray-500 text-sm">Kelola keamanan dan konfigurasi aplikasi.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden relative">

        <div class="h-2 bg-gray-800 w-full"></div>

        <div class="p-8 md:p-10">

            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-4 text-gray-800 shadow-sm">
                    <i class="fas fa-user-shield text-3xl"></i>
                </div>
                <h2 class="text-xl font-bold text-darkText">Kode Akses Pendaftaran</h2>
                <p class="text-gray-400 text-xs mt-1">Kode ini digunakan saat Ustadz mendaftar di aplikasi.</p>
            </div>

            <form action="{{ route('settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Kode Rahasia Ustadz</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-key text-gray-400"></i>
                        </div>
                        <input type="text" name="kode_ustadz"
                            value="{{ $setting->value }}"
                            class="w-full pl-12 pr-4 py-4 rounded-xl bg-gray-50 border border-gray-200 text-gray-800 placeholder-gray-400 focus:outline-none focus:border-gray-800 focus:ring-1 focus:ring-gray-800 transition duration-200 font-mono text-lg tracking-widest text-center"
                            placeholder="MISAL: TAHFIDZ2025">
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-8 flex items-start gap-3">
                    <i class="fas fa-info-circle text-blue-500 mt-1"></i>
                    <div class="text-xs text-blue-700 leading-relaxed">
                        <strong>Penting:</strong> Kode ini bersifat rahasia. Hanya berikan kode ini kepada calon Ustadz yang telah Anda verifikasi agar mereka bisa membuat akun di aplikasi mobile.
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-gray-800 hover:bg-gray-900 text-white font-bold py-4 rounded-xl shadow-lg shadow-gray-500/30 transition duration-300 transform hover:-translate-y-1 flex justify-center items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Simpan Pengaturan</span>
                </button>

            </form>
        </div>
    </div>
</div>

@endsection
