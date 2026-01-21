@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-6 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-4xl font-black text-slate-900 mb-2">✎ Edit Inventaris</h2>
            <p class="text-slate-600">Update informasi inventaris barang Anda</p>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-lg">
                <p class="text-red-800 font-bold mb-2">⚠️ Ada kesalahan:</p>
                <ul class="list-disc pl-5 text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="bg-gradient-to-r from-slate-900 to-slate-800 px-8 py-6">
                <h3 class="text-white text-lg font-bold">Form Edit Inventaris</h3>
            </div>

            <form method="POST" action="{{ route('inventaris.update', $inventaris->id) }}" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="barang_id" class="block text-sm font-bold text-slate-900 mb-2">Nama Barang</label>
                    <select id="barang_id" name="barang_id" required
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $barang)
                            <option value="{{ $barang->id }}"
                                {{ old('barang_id', $inventaris->barang_id) == $barang->id ? 'selected' : '' }}>
                                {{ $barang->nama_barang }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="kode_inventaris" class="block text-sm font-bold text-slate-900 mb-2">Kode Inventaris</label>
                    <input type="text" id="kode_inventaris" name="kode_inventaris"
                        value="{{ old('kode_inventaris', $inventaris->kode_inventaris) }}" required
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="lokasi" class="block text-sm font-bold text-slate-900 mb-2">Lokasi</label>
                        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $inventaris->lokasi) }}"
                            required
                            class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                    </div>
                    <div>
                        <label for="kondisi" class="block text-sm font-bold text-slate-900 mb-2">Kondisi</label>
                        <select id="kondisi" name="kondisi" required
                            class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Baik" {{ old('kondisi', $inventaris->kondisi) == 'Baik' ? 'selected' : '' }}>
                                Baik</option>
                            <option value="Rusak Ringan"
                                {{ old('kondisi', $inventaris->kondisi) == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan
                            </option>
                            <option value="Rusak" {{ old('kondisi', $inventaris->kondisi) == 'Rusak' ? 'selected' : '' }}>
                                Rusak</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="tanggal_masuk" class="block text-sm font-bold text-slate-900 mb-2">Tanggal Masuk</label>
                    <input type="date" id="tanggal_masuk" name="tanggal_masuk"
                        value="{{ old('tanggal_masuk', $inventaris->tanggal_masuk) }}" required
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                </div>

                <div>
                    <label for="keterangan" class="block text-sm font-bold text-slate-900 mb-2">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="4"
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition resize-none">{{ old('keterangan', $inventaris->keterangan) }}</textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit"
                        class="flex-1 py-3 px-6 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-900 font-bold rounded-lg shadow-lg hover:shadow-xl transition duration-200">
                        💾 Update Inventaris
                    </button>
                    <a href="{{ route('inventaris.index') }}"
                        class="flex-1 py-3 px-6 bg-slate-300 hover:bg-slate-400 text-slate-900 font-bold rounded-lg transition duration-200 text-center">
                        ← Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
