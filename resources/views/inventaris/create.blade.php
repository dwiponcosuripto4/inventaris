@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-6 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-4xl font-black text-slate-900 mb-2">➕ Tambah Transaksi Stok</h2>
            <p class="text-slate-600">Catat transaksi stok masuk atau keluar barang</p>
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
                <h3 class="text-white text-lg font-bold">Form Transaksi Stok</h3>
            </div>

            <form method="POST" action="{{ route('inventaris.store') }}" class="p-8 space-y-6">
                @csrf

                <div>
                    <label for="item_id" class="block text-sm font-bold text-slate-900 mb-2">Nama Barang</label>
                    <select id="item_id" name="item_id" required
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $barang)
                            <option value="{{ $barang->id }}" {{ old('item_id') == $barang->id ? 'selected' : '' }}>
                                {{ $barang->code }} - {{ $barang->name }} (Stok: {{ $barang->stock }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="type" class="block text-sm font-bold text-slate-900 mb-2">Tipe Transaksi</label>
                        <select id="type" name="type" required
                            class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                            <option value="">-- Pilih Tipe --</option>
                            <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Stok Masuk</option>
                            <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Stok Keluar</option>
                        </select>
                    </div>
                    <div>
                        <label for="quantity" class="block text-sm font-bold text-slate-900 mb-2">Jumlah</label>
                        <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" min="1"
                            required
                            class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                    </div>
                </div>

                <div>
                    <label for="note" class="block text-sm font-bold text-slate-900 mb-2">Catatan</label>
                    <textarea id="note" name="note" rows="4"
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition resize-none">{{ old('note') }}</textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit"
                        class="flex-1 py-3 px-6 bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition duration-200">
                        💾 Simpan Transaksi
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
