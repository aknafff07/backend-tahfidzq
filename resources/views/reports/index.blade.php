@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto">

    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-darkText">Pusat Laporan</h1>
        <p class="text-gray-500 text-sm">Unduh rekapitulasi hafalan santri per halaqoh.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden relative">

        <div class="h-2 bg-red-500 w-full"></div>

        <div class="p-8 md:p-10">

            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-red-50 rounded-full mb-4 text-red-500 shadow-sm animate-pulse">
                    <i class="fas fa-file-pdf text-3xl"></i>
                </div>
                <h2 class="text-xl font-bold text-darkText">Cetak Laporan Hafalan</h2>
                <p class="text-gray-400 text-xs mt-1">Laporan mencakup status setoran, tanggal, dan nilai.</p>
            </div>

            <form action="{{ route('reports.print') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Pilih Halaqoh / Kelas</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-mosque text-gray-400"></i>
                        </div>
                        <select name="halaqoh_id" required
                            class="w-full pl-10 pr-10 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition duration-200 appearance-none">
                            <option value="" disabled selected>-- Pilih Kelas --</option>
                            @foreach($halaqohs as $h)
                                <option value="{{ $h->id }}">{{ $h->name }} (Ustadz {{ $h->ustadz->name ?? '-' }})</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Dari Tanggal</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                            <input type="date" name="start_date" required
                                class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition duration-200">
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Sampai Tanggal</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-check text-gray-400"></i>
                            </div>
                            <input type="date" name="end_date" required
                                class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition duration-200">
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-red-500/30 transition duration-300 transform hover:-translate-y-1 flex justify-center items-center gap-3">
                    <i class="fas fa-download text-lg"></i>
                    <span>Download PDF Laporan</span>
                </button>

                <p class="text-center text-xs text-gray-400 mt-6">
                    *Pastikan periode tanggal sudah benar sebelum mengunduh.
                </p>

            </form>
        </div>
    </div>
</div>

@endsection
