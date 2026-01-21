@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-4xl font-black text-slate-900">📋 Daftar Inventaris</h2>
                    <p class="text-slate-600 mt-2">Kelola semua data inventaris barang Anda</p>
                </div>
                <a href="{{ route('inventaris.create') }}"
                    class="px-6 py-3 bg-gradient-to-r from-teal-500 to-teal-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:from-teal-600 hover:to-teal-700 transition duration-200">+
                    Tambah Inventaris</a>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="mb-6">
            <form method="GET" action="{{ route('inventaris.index') }}" class="flex gap-2">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="w-full px-4 py-3 pl-12 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition duration-150"
                        placeholder="Cari inventaris berdasarkan kode, nama barang, lokasi, atau kondisi...">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <button type="submit"
                    class="px-6 py-3 bg-gradient-to-r from-slate-700 to-slate-800 hover:from-slate-800 hover:to-slate-900 text-white font-bold rounded-xl transition duration-200 shadow-md">
                    Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('inventaris.index') }}"
                        class="px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold rounded-xl transition duration-200">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div
                class="mb-6 p-4 bg-gradient-to-r from-teal-50 to-teal-100 border-l-4 border-teal-500 rounded-lg text-teal-800 font-medium flex items-center">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Table Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-slate-900 to-slate-800 text-white">
                            <th class="px-6 py-4 text-left font-bold">No</th>
                            <th class="px-6 py-4 text-left font-bold">Kode Inventaris</th>
                            <th class="px-6 py-4 text-left font-bold">Nama Barang</th>
                            <th class="px-6 py-4 text-left font-bold">Lokasi</th>
                            <th class="px-6 py-4 text-left font-bold">Kondisi</th>
                            <th class="px-6 py-4 text-left font-bold">Tanggal Masuk</th>
                            <th class="px-6 py-4 text-left font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($inventaris as $index => $item)
                            <tr class="hover:bg-slate-50 transition duration-150">
                                <td class="px-6 py-4 text-slate-900 font-semibold">{{ $inventaris->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 text-slate-900 font-medium">{{ $item->kode_inventaris }}</td>
                                <td class="px-6 py-4 text-slate-900">{{ $item->barang->nama_barang ?? '-' }}</td>
                                <td class="px-6 py-4"><span
                                        class="px-3 py-1 bg-teal-100 text-teal-800 rounded-full text-sm font-semibold">{{ $item->lokasi }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item->kondisi == 'Baik')
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">✓
                                            Baik</span>
                                    @elseif($item->kondisi == 'Rusak')
                                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">⚠
                                            Rusak</span>
                                    @else
                                        <span
                                            class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">⏳
                                            {{ $item->kondisi }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-700 text-sm">
                                    {{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('inventaris.edit', $item->id) }}"
                                            class="px-3 py-2 bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold rounded-lg transition duration-150"
                                            title="Edit">✎</a>
                                        <form action="{{ route('inventaris.destroy', $item->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white font-bold rounded-lg transition duration-150"
                                                onclick="return confirm('Yakin hapus inventaris ini?')"
                                                title="Hapus">✕</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center">
                                    <div class="text-slate-500">
                                        @if (request('search'))
                                            <p class="text-lg font-semibold mb-2">🔍 Tidak ada hasil pencarian</p>
                                            <p class="text-sm">Tidak ditemukan inventaris dengan kata kunci
                                                "{{ request('search') }}"</p>
                                        @else
                                            <p class="text-lg font-semibold mb-2">📭 Tidak ada data inventaris</p>
                                            <p class="text-sm">Mulai tambah inventaris baru untuk mengelola barang Anda</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($inventaris->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                        <div class="text-sm text-slate-600">
                            Menampilkan <span class="font-semibold">{{ $inventaris->firstItem() }}</span> sampai
                            <span class="font-semibold">{{ $inventaris->lastItem() }}</span> dari
                            <span class="font-semibold">{{ $inventaris->total() }}</span> data
                        </div>
                        <div>
                            {{ $inventaris->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
