@extends('layouts.app')

@section('content')

    <a href="{{ route('halaqohs.index') }}" class="inline-flex items-center text-gray-500 hover:text-navyFirst mb-6 transition-colors duration-200">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Data Halaqoh
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-1 space-y-6">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="h-24 bg-gradient-to-r from-orange-400 to-gold relative">
                    <i class="fas fa-mosque text-white opacity-20 text-6xl absolute -bottom-2 -right-2"></i>
                </div>
                <div class="px-6 pb-6 pt-0 relative">
                    <div class="w-16 h-16 bg-white rounded-xl shadow-md -mt-8 flex items-center justify-center text-orange-500 text-2xl mb-4">
                        <i class="fas fa-quran"></i>
                    </div>

                    <h2 class="text-xl font-bold text-darkText">{{ $halaqoh->name }}</h2>
                    <p class="text-gray-400 text-sm">Kelas Hafalan</p>

                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Ustadz Pembimbing</p>
                        <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-xl">
                            <div class="h-10 w-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-bold">
                                {{ substr($halaqoh->ustadz->name ?? '?', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">{{ $halaqoh->ustadz->name ?? 'Belum ditentukan' }}</p>
                                <p class="text-xs text-green-600">Pengajar Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-darkText mb-4 flex items-center gap-2">
                    <i class="fas fa-user-plus text-navyFirst"></i> Tambah Santri
                </h3>

                <form action="{{ route('halaqohs.addMember', $halaqoh->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="text-xs text-gray-400 font-semibold uppercase mb-1 block">Pilih Santri</label>
                        <div class="relative">
                            <select name="santri_profile_id" required
                                class="w-full bg-gray-50 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded-xl focus:outline-none focus:border-navyFirst focus:ring-1 focus:ring-navyFirst appearance-none text-sm">
                                <option value="">-- Pilih dari daftar --</option>
                                @foreach($availableSantris as $s)
                                    <option value="{{ $s->id }}">{{ $s->user->name }} (NIS: {{ $s->nis ?? '-' }})</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-2 leading-relaxed">
                            <i class="fas fa-info-circle text-blue-400 mr-1"></i>
                            Hanya menampilkan santri yang <strong>belum memiliki kelas</strong>.
                        </p>
                    </div>

                    <button type="submit" class="w-full bg-navyFirst hover:bg-navyFirstHover text-white font-bold py-3 rounded-xl shadow-md shadow-navyFirst/20 transition-all duration-200 transform hover:-translate-y-1 text-sm">
                        + Masukkan ke Kelas
                    </button>
                </form>
            </div>

        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="font-bold text-lg text-darkText">Daftar Anggota</h3>
                    <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">
                        {{ $members->count() }} Santri
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-left">
                        <thead class="bg-gray-50 text-gray-500 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Nama Santri</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Nomor Induk (NIS)</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($members as $m)
                            <tr class="hover:bg-cream/20 transition duration-150">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-navyFirst/20 text-navyFirst flex items-center justify-center text-xs font-bold">
                                            {{ substr($m->user->name, 0, 1) }}
                                        </div>
                                        <span class="font-medium text-gray-700 text-sm">{{ $m->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <span class="font-mono bg-gray-100 px-2 py-1 rounded text-gray-600 text-xs">
                                        {{ $m->nis ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('halaqohs.removeMember', $m->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="text-red-400 hover:text-red-600 text-xs font-bold border border-red-200 hover:bg-red-50 px-3 py-1.5 rounded-lg transition-colors"
                                                onclick="return confirm('Apakah Anda yakin ingin mengeluarkan santri ini dari kelas?')">
                                            Keluarkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-gray-400">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-users-slash text-3xl mb-2 text-gray-300"></i>
                                        <p>Belum ada santri di kelas ini.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
