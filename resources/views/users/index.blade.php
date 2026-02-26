@extends('layouts.app')

@section('content')

    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-darkText">Manajemen Pengguna</h1>
            <p class="text-gray-500 text-sm">Kelola data Santri, Ustadz, dan Admin.</p>
        </div>

        <a href="{{ route('users.create') }}"
           class="flex items-center gap-2 bg-navyFirst text-white px-5 py-2.5 rounded-xl font-semibold shadow-md shadow-gold/30 transition-all duration-200 transform hover:-translate-y-1">
            <i class="fas fa-plus"></i>
            <span>Tambah User Baru</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Email Address</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Role / Jabatan</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $key => $user)
                    <tr class="hover:bg-cream/30 transition-colors duration-200">

                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $users->firstItem() + $key }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-full bg-navyFirst/20 text-navyFirst flex items-center justify-center font-bold text-xs">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-semibold text-darkText">{{ $user->name }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $user->email }}
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $roleColor = match($user->role) {
                                    'admin' => 'bg-red-100 text-red-600',
                                    'ustadz' => 'bg-green-100 text-green-600',
                                    default => 'bg-blue-100 text-blue-600', // Santri
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $roleColor }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="w-8 h-8 flex items-center justify-center rounded-lg bg-yellow-50 text-yellow-600 hover:bg-yellow-100 transition"
                                   title="Edit">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>

                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition"
                                            title="Hapus">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-4xl mb-3 text-gray-300"></i>
                                <p>Belum ada data user ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
            {{ $users->links() }}
        </div>
    </div>

@endsection
