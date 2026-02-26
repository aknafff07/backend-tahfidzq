@extends('layouts.app')

@section('content')

    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-darkText">Data Halaqoh</h1>
            <p class="text-gray-500 text-sm">Manajemen kelas hafalan dan pembagian santri.</p>
        </div>

        <a href="{{ route('halaqohs.create') }}"
           class="flex items-center gap-2 bg-navyFirst hover:bg-navyFirstHover text-white px-5 py-2.5 rounded-xl font-semibold shadow-md shadow-navyFirst/30 transition-all duration-200 transform hover:-translate-y-1">
            <i class="fas fa-plus"></i>
            <span>Buat Kelas Baru</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Halaqoh</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Ustadz Pembimbing</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah Santri</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($halaqohs as $h)
                    <tr class="hover:bg-cream/30 transition-colors duration-200">

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                                    <i class="fas fa-mosque"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-bold text-darkText">{{ $h->name }}</span>
                                    <span class="text-xs text-gray-400">ID: #{{ $h->id }}</span>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            @if($h->ustadz)
                                <div class="flex items-center gap-2">
                                    <div class="h-8 w-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xs font-bold">
                                        {{ substr($h->ustadz->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">{{ $h->ustadz->name }}</span>
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                                    <i class="fas fa-exclamation-circle"></i> Belum ditentukan
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                <i class="fas fa-users text-[10px]"></i>
                                {{ $h->santris_count }} Santri
                            </span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">

                                <a href="{{ route('halaqohs.show', $h->id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-bold transition mr-2 border border-indigo-100">
                                    <i class="fas fa-users-cog"></i> Kelola Anggota
                                </a>

                                <a href="{{ route('halaqohs.edit', $h->id) }}"
                                   class="w-8 h-8 flex items-center justify-center rounded-lg bg-yellow-50 text-yellow-600 hover:bg-yellow-100 transition"
                                   title="Edit Data Kelas">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>

                                <form action="{{ route('halaqohs.destroy', $h->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini? Data santri di dalamnya akan kehilangan kelas.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition"
                                            title="Hapus Kelas">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <div class="bg-gray-50 p-4 rounded-full mb-3">
                                    <i class="fas fa-mosque text-3xl text-gray-300"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-500">Belum ada Halaqoh</h3>
                                <p class="text-sm mb-4">Silakan buat kelas hafalan baru.</p>
                                <a href="{{ route('halaqohs.create') }}" class="text-navyFirst hover:underline text-sm font-semibold">
                                    + Buat Kelas Sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($halaqohs, 'links'))
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
            {{ $halaqohs->links() }}
        </div>
        @endif
    </div>

@endsection
