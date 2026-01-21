@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-6 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-4xl font-black text-slate-900 mb-2">✎ Edit Barang</h2>
            <p class="text-slate-600">Update informasi barang inventaris Anda</p>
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
                <h3 class="text-white text-lg font-bold">Form Edit Barang</h3>
            </div>

            <form method="POST" action="{{ route('barangs.update', $barang->id) }}" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="code" class="block text-sm font-bold text-slate-900 mb-2">Kode Barang</label>
                    <input type="text" id="code" name="code" value="{{ old('code', $barang->code) }}" required
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                </div>

                <div>
                    <label for="name" class="block text-sm font-bold text-slate-900 mb-2">Nama Barang</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $barang->name) }}" required
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="category_id" class="block text-sm font-bold text-slate-900 mb-2">Kategori</label>
                        <select id="category_id" name="category_id" required
                            class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $barang->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="location_id" class="block text-sm font-bold text-slate-900 mb-2">Lokasi</label>
                        <select id="location_id" name="location_id" required
                            class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}"
                                    {{ old('location_id', $barang->location_id) == $location->id ? 'selected' : '' }}>
                                    {{ $location->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="stock" class="block text-sm font-bold text-slate-900 mb-2">Stok</label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', $barang->stock) }}"
                            min="0" required
                            class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                    </div>
                    <div>
                        <label for="unit" class="block text-sm font-bold text-slate-900 mb-2">Satuan</label>
                        <select id="unit" name="unit" required
                            class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                            <option value="">-- Pilih Satuan --</option>
                            <option value="pcs" {{ old('unit', $barang->unit) == 'pcs' ? 'selected' : '' }}>Pcs</option>
                            <option value="unit" {{ old('unit', $barang->unit) == 'unit' ? 'selected' : '' }}>Unit
                            </option>
                            <option value="set" {{ old('unit', $barang->unit) == 'set' ? 'selected' : '' }}>Set</option>
                            <option value="buah" {{ old('unit', $barang->unit) == 'buah' ? 'selected' : '' }}>Buah
                            </option>
                            <option value="box" {{ old('unit', $barang->unit) == 'box' ? 'selected' : '' }}>Box</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-bold text-slate-900 mb-2">Deskripsi</label>
                    <textarea id="description" name="description" rows="4"
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition resize-none">{{ old('description', $barang->description) }}</textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit"
                        class="flex-1 py-3 px-6 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-900 font-bold rounded-lg shadow-lg hover:shadow-xl transition duration-200">
                        💾 Update Barang
                    </button>
                    <a href="{{ route('barangs.index') }}"
                        class="flex-1 py-3 px-6 bg-slate-300 hover:bg-slate-400 text-slate-900 font-bold rounded-lg transition duration-200 text-center">
                        ← Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
