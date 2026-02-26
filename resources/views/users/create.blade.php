@extends('layouts.app')

@section('content')

<div class="max-w-lg mx-auto">

    <a href="{{ route('users.index') }}" class="inline-flex items-center text-gray-500 hover:text-navyFirst mb-6 transition-colors duration-200">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Manajemen User
    </a>

    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden relative">

        <div class="h-2 bg-navyFirst w-full"></div>

        <div class="p-8 md:p-10">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-cream rounded-full mb-4 text-navyFirst shadow-sm">
                    <i class="fas fa-user-plus text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-darkText">Tambah Pengguna Baru</h2>
                <p class="text-gray-400 text-sm mt-1">Lengkapi formulir di bawah ini untuk mendaftarkan user.</p>
            </div>

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input type="text" name="name" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-navyFirst focus:ring-1 focus:ring-navyFirst transition duration-200"
                            placeholder="Contoh: Ahmad Fulani">
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" name="email" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-navyFirst focus:ring-1 focus:ring-navyFirst transition duration-200"
                            placeholder="email@contoh.com">
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" name="password" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-navyFirst focus:ring-1 focus:ring-navyFirst transition duration-200"
                            placeholder="Minimal 8 karakter">
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Role / Jabatan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user-tag text-gray-400"></i>
                        </div>
                        <select name="role" required
                            class="w-full pl-10 pr-10 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 focus:outline-none focus:border-navyFirst focus:ring-1 focus:ring-navyFirst transition duration-200 appearance-none">
                            <option value="" disabled selected>Pilih Role Pengguna</option>
                            <option value="santri">Santri</option>
                            <option value="ustadz">Ustadz</option>
                            <option value="admin">Admin</option>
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
                        class="w-full md:w-2/3 bg-navyFirst hover:bg-navyFirstHover text-white font-bold py-3.5 rounded-xl shadow-lg shadow-navyFirst/40 transition duration-300 transform hover:-translate-y-1 flex justify-center items-center gap-2">
                        <i class="fas fa-save"></i>
                        Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
