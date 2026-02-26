@extends('layouts.app')

@section('content')

    <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-darkText">Dashboard Overview</h1>
            <p class="text-gray-500 mt-1 text-sm md:text-base">Ringkasan data perkembangan tahfidz terkini.</p>
        </div>
        <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100 flex items-center gap-2 text-sm text-gray-600">
            <i class="fas fa-calendar-alt text-navyFirst"></i>
            <span>{{ date('d F Y') }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-400 mb-1">Total Santri</p>
                    <h2 class="text-3xl font-bold text-darkText">{{ $totalSantri }}</h2>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500">
                    <i class="fas fa-user-graduate text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-gray-400">
                <span class="text-green-500 font-bold flex items-center gap-1 mr-2">
                    <i class="fas fa-arrow-up"></i> Aktif
                </span>
                <span>Terdaftar di sistem</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-400 mb-1">Total Ustadz</p>
                    <h2 class="text-3xl font-bold text-darkText">{{ $totalUstadz }}</h2>
                </div>
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-500">
                    <i class="fas fa-chalkboard-teacher text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-gray-400">
                <span class="text-green-500 font-bold flex items-center gap-1 mr-2">
                    <i class="fas fa-check-circle"></i> Standby
                </span>
                <span>Pengajar aktif</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-400 mb-1">Total Halaqoh</p>
                    <h2 class="text-3xl font-bold text-darkText">{{ $totalHalaqoh }}</h2>
                </div>
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-500">
                    <i class="fas fa-mosque text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-gray-400">
                <span class="text-gray-500 font-bold flex items-center gap-1 mr-2">
                    <i class="fas fa-users"></i> Kelompok
                </span>
                <span>Kelas hafalan</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-navyFirst hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-navyFirst mb-1">Setoran Hari Ini</p>
                    <h2 class="text-3xl font-bold text-darkText">{{ $setoranHariIni }}</h2>
                </div>
                <div class="w-12 h-12 bg-navyFirst/10 rounded-xl flex items-center justify-center text-navyFirst">
                    <i class="fas fa-book-open text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-gray-400">
                <span class="text-red-400 font-bold flex items-center gap-1 mr-2">
                    <i class="fas fa-clock"></i> Realtime
                </span>
                <span>Perlu direview</span>
            </div>
        </div>

    </div>

    <div class="bg-gradient-to-r from-navyFirst to-gray-800 rounded-3xl p-8 text-white relative overflow-hidden shadow-2xl">
        <div class="relative z-10 max-w-2xl">
            <h2 class="text-2xl font-bold mb-2">Selamat Bertugas, Admin!</h2>
            <p class="text-gray-300 mb-6">Jangan lupa untuk memeriksa laporan setoran santri yang masuk hari ini. Konsistensi adalah kunci keberhasilan hafalan.</p>
            <a href="{{ route('reports.index') }}" class="inline-block bg-white hover:bg-white text-navyFirst px-6 py-3 rounded-xl font-semibold transition shadow-lg shadow-gold/30">
                Lihat Laporan Lengkap
            </a>
        </div>

        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-20 w-40 h-40 bg-gold opacity-10 rounded-full blur-2xl"></div>
    </div>

@endsection
