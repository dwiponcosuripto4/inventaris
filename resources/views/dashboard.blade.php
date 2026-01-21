@extends('layouts.app')

@section('content')
    <div class="flex justify-center items-center px-4">
        <div class="w-full max-w-2xl">
            <!-- Card Premium -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
                <!-- Header Gradient -->
                <div
                    class="bg-gradient-to-r from-slate-900 via-teal-800 to-slate-900 px-8 py-12 text-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-teal-500/20 to-transparent opacity-50"></div>
                    <div class="absolute -top-16 -right-16 h-40 w-40 bg-teal-400 rounded-full opacity-10"></div>
                    <div class="absolute -bottom-16 -left-16 h-40 w-40 bg-amber-400 rounded-full opacity-10"></div>

                    <div class="relative z-10">
                        <h2 class="text-5xl font-black mb-4 text-white drop-shadow-lg">Selamat Datang</h2>
                        <p class="text-teal-200 text-2xl font-bold mb-2">{{ Auth::user()->name }}</p>
                        <div class="h-1 w-24 bg-gradient-to-r from-teal-400 to-amber-400 mx-auto rounded-full mt-3"></div>
                    </div>
                </div>

                <!-- Content -->
                <div class="px-8 py-12 text-center">
                    <div class="mb-8">
                        <p class="text-3xl font-bold text-slate-900 mb-4">
                            "Kelola inventaris dengan <span
                                class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-teal-500">percaya
                                diri</span>"
                        </p>
                        <p class="text-slate-600 text-lg leading-relaxed">
                            Sistem inventaris terpadu untuk efisiensi maksimal. Pantau setiap aset dengan presisi tinggi dan
                            laporan real-time yang akurat.
                        </p>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div
                            class="bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl p-6 border-2 border-slate-200 hover:border-teal-400 transition">
                            <div class="text-3xl font-bold text-teal-600 mb-2">∞</div>
                            <p class="text-slate-700 font-semibold">Data Aman</p>
                        </div>
                        <div
                            class="bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl p-6 border-2 border-slate-200 hover:border-amber-400 transition">
                            <div class="text-3xl font-bold text-amber-500 mb-2">✓</div>
                            <p class="text-slate-700 font-semibold">Terpercaya</p>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full py-3 px-6 bg-gradient-to-r from-slate-900 to-slate-800 hover:from-slate-800 hover:to-slate-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition duration-200 text-lg border-2 border-amber-400">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
