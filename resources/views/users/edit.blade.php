@extends('layouts.app')

@section('content')

<div class="max-w-lg mx-auto">

    <a href="{{ route('users.index') }}" class="inline-flex items-center text-gray-500 hover:text-navyFirst mb-6 transition-colors duration-200">
        <i class="fas fa-arrow-left mr-2"></i> Batal & Kembali
    </a>

    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden relative">

        <div class="h-2 bg-navyFirst w-full"></div>

        <div class="p-8 md:p-10">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-cream rounded-full mb-4 text-navyFirst shadow-sm">
                    <i class="fas fa-user-edit text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-darkText">Edit Data Pengguna</h2>
                <p class="text-gray-400 text-sm mt-1">Memperbarui informasi untuk <strong>{{ $user->name }}</strong></p>
            </div>

            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input type="text" name="name" value="{{ $user->name }}" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-navyFirst focus:ring-1 focus:ring-navyFirst transition duration-200">
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" name="email" value="{{ $user->email }}" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-navyFirst focus:ring-1 focus:ring-navyFirst transition duration-200">
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">
                        Password Baru <span class="text-gray-400 font-normal text-xs ml-1">(Opsional)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" name="password"
                            class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-navyFirst focus:ring-1 focus:ring-navyFirst transition duration-200"
                            placeholder="Biarkan kosong jika tidak ingin mengubah">
                    </div>
                    <p class="text-xs text-gray-400 mt-2 ml-1">
                        *Hanya isi jika Anda ingin mengganti password user ini.
                    </p>
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Role / Jabatan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user-tag text-gray-400"></i>
                        </div>
                        <select name="role" required
                            class="w-full pl-10 pr-10 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 focus:outline-none focus:border-navyFirst focus:ring-1 focus:ring-navyFirst transition duration-200 appearance-none">
                            <option value="santri" {{ $user->role == 'santri' ? 'selected' : '' }}>Santri</option>
                            <option value="ustadz" {{ $user->role == 'ustadz' ? 'selected' : '' }}>Ustadz</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse md:flex-row gap-4">
                    <a href="{{ route('users.index') }}"
                       class="w-full md:w-1/3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold py-3.5 rounded-xl text-center transition duration-200">
                        Batal
                    </a>

                    <button type="submit"
                        class="w-full md:w-2/3 bg-navyFirst hover:bg-navyFirst text-white font-bold py-3.5 rounded-xl shadow-lg shadow-navyFirst/40 transition duration-300 transform hover:-translate-y-1 flex justify-center items-center gap-2">
                        <i class="fas fa-save"></i>
                        Perbarui Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
