@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-6 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-4xl font-black text-slate-900 mb-2">➕ Tambah Barang Baru</h2>
            <p class="text-slate-600">Lengkapi informasi barang untuk menambahkan ke inventaris</p>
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
                <h3 class="text-white text-lg font-bold">Form Input Barang</h3>
            </div>

            <form method="POST" action="{{ route('barangs.store') }}" class="p-8 space-y-6">
                @csrf

                <div>
                    <label for="nama_barang" class="block text-sm font-bold text-slate-900 mb-2">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                </div>

                <div>
                    <label for="kategori" class="block text-sm font-bold text-slate-900 mb-2">Kategori</label>
                    <select id="kategori" name="kategori" required
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="smarthphone" {{ old('kategori') == 'smarthphone' ? 'selected' : '' }}>Smartphone
                        </option>
                        <option value="aksesoris komputer" {{ old('kategori') == 'aksesoris komputer' ? 'selected' : '' }}>
                            Aksesoris Komputer</option>
                        <option value="aksesoris hp" {{ old('kategori') == 'aksesoris hp' ? 'selected' : '' }}>Aksesoris HP
                        </option>
                        <option value="iot" {{ old('kategori') == 'iot' ? 'selected' : '' }}>IoT</option>
                        <option value="alat komputer" {{ old('kategori') == 'alat komputer' ? 'selected' : '' }}>Alat
                            Komputer</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="merek" class="block text-sm font-bold text-slate-900 mb-2">Merek</label>
                        <input type="text" id="merek" name="merek" value="{{ old('merek') }}" required
                            class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                    </div>
                    <div>
                        <label for="tipe" class="block text-sm font-bold text-slate-900 mb-2">Tipe</label>
                        <input type="text" id="tipe" name="tipe" value="{{ old('tipe') }}" required
                            class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition">
                    </div>
                </div>

                <div>
                    <label for="spesifikasi" class="block text-sm font-bold text-slate-900 mb-2">Spesifikasi</label>
                    <textarea id="spesifikasi" name="spesifikasi" rows="4"
                        class="w-full px-4 py-3 border-2 border-slate-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition resize-none">{{ old('spesifikasi') }}</textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit"
                        class="flex-1 py-3 px-6 bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition duration-200">
                        💾 Simpan Barang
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
