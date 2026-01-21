@extends('layouts.app')

@section('content')
    <div class="flex justify-center items-center px-4">
        <div class="w-full max-w-md">
            <!-- Card Premium Login -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
                <!-- Header Gradient -->
                <div
                    class="bg-gradient-to-r from-slate-900 via-teal-800 to-slate-900 px-8 py-10 text-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-teal-500/20 to-transparent opacity-50"></div>
                    <div class="absolute -top-12 -right-12 h-32 w-32 bg-teal-400 rounded-full opacity-10"></div>
                    <div class="absolute -bottom-12 -left-12 h-32 w-32 bg-amber-400 rounded-full opacity-10"></div>

                    <div class="relative z-10">
                        <div
                            class="h-16 w-16 bg-gradient-to-br from-teal-400 to-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <span class="text-white font-bold text-2xl">🔐</span>
                        </div>
                        <h2 class="text-4xl font-black text-white drop-shadow-lg mb-2">Login</h2>
                        <p class="text-teal-200 font-medium">Masuk ke sistem inventaris</p>
                        <div class="h-1 w-20 bg-gradient-to-r from-teal-400 to-amber-400 mx-auto rounded-full mt-3"></div>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="px-8 py-8">
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-sm">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $errors->first('email') }}
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-slate-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z">
                                        </path>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                    </svg>
                                    Email
                                </span>
                            </label>
                            <input type="email" id="email" name="email" required value="{{ old('email') }}"
                                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition duration-150 @error('email') border-red-500 @enderror"
                                placeholder="user@example.com">
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-slate-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    Password
                                </span>
                            </label>
                            <input type="password" id="password" name="password" required
                                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition duration-150"
                                placeholder="Masukkan password">
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full py-3 px-4 bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white font-bold rounded-lg shadow-md hover:shadow-xl transition duration-200 transform hover:-translate-y-0.5">
                            <span class="inline-flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                Masuk Sekarang
                            </span>
                        </button>
                    </form>

                    <!-- Register Link -->
                    <div class="mt-6 text-center">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-slate-200"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-slate-500">Belum punya akun?</span>
                            </div>
                        </div>
                        <a href="{{ route('register') }}"
                            class="mt-4 inline-flex items-center text-teal-600 hover:text-teal-700 font-semibold transition duration-150">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                </path>
                            </svg>
                            Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
