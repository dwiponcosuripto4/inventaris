@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-4xl font-black text-slate-900">📦 Daftar Barang</h2>
                    <p class="text-slate-600 mt-2">Kelola semua barang inventaris Anda</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('barangs.export') }}"
                        class="px-6 py-3 bg-gradient-to-r from-amber-400 to-amber-500 text-slate-900 font-bold rounded-xl shadow-lg hover:shadow-xl hover:from-amber-500 hover:to-amber-600 transition duration-200 flex items-center gap-2 border-2 border-amber-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Download Laporan
                    </a>
                    <a href="{{ route('barangs.create') }}"
                        class="px-6 py-3 bg-gradient-to-r from-teal-500 to-teal-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:from-teal-600 hover:to-teal-700 transition duration-200">+
                        Tambah Barang</a>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="mb-6">
            <form method="GET" action="{{ route('barangs.index') }}" class="flex gap-2">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="w-full px-4 py-3 pl-12 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition duration-150"
                        placeholder="Cari barang berdasarkan kode, nama, kategori, lokasi, atau deskripsi...">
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
                    <a href="{{ route('barangs.index') }}"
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
                            <th class="px-6 py-4 text-left font-bold">Kode</th>
                            <th class="px-6 py-4 text-left font-bold">Nama Barang</th>
                            <th class="px-6 py-4 text-left font-bold">Kategori</th>
                            <th class="px-6 py-4 text-left font-bold">Lokasi</th>
                            <th class="px-6 py-4 text-left font-bold">Stok</th>
                            <th class="px-6 py-4 text-left font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($barangs as $index => $barang)
                            <tr class="hover:bg-slate-50 transition duration-150">
                                <td class="px-6 py-4 text-slate-900 font-semibold">{{ $barangs->firstItem() + $index }}</td>
                                <td class="px-6 py-4 text-slate-900 font-mono font-medium">{{ $barang->code }}</td>
                                <td class="px-6 py-4 text-slate-900 font-medium">{{ $barang->name }}</td>
                                <td class="px-6 py-4"><span
                                        class="px-3 py-1 bg-teal-100 text-teal-800 rounded-full text-sm font-semibold">{{ $barang->category->name ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4"><span
                                        class="px-3 py-1 bg-slate-100 text-slate-800 rounded-full text-sm font-semibold">{{ $barang->location->name ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 text-slate-700 font-semibold">{{ $barang->stock }}
                                    {{ $barang->unit }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('barangs.edit', $barang->id) }}"
                                            class="px-3 py-2 bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold rounded-lg transition duration-150"
                                            title="Edit">✎</a>
                                        <form action="{{ route('barangs.destroy', $barang->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-2 bg-slate-500 hover:bg-slate-600 text-white font-bold rounded-lg transition duration-150"
                                                onclick="return confirm('Yakin hapus barang ini?')"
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
                                            <p class="text-sm">Tidak ditemukan barang dengan kata kunci
                                                "{{ request('search') }}"</p>
                                        @else
                                            <p class="text-lg font-semibold mb-2">📭 Tidak ada data barang</p>
                                            <p class="text-sm">Mulai tambah barang baru untuk mengelola inventaris Anda</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($barangs->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                        <div class="text-sm text-slate-600">
                            Menampilkan <span class="font-semibold">{{ $barangs->firstItem() }}</span> sampai
                            <span class="font-semibold">{{ $barangs->lastItem() }}</span> dari
                            <span class="font-semibold">{{ $barangs->total() }}</span> data
                        </div>
                        <div>
                            {{ $barangs->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
