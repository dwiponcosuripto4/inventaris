<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Inventaris</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50">
    <!-- Navigasi Premium -->
    <nav class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 shadow-lg border-b-4 border-amber-400">
        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div
                    class="h-10 w-10 bg-gradient-to-br from-teal-400 to-teal-600 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-lg">I</span>
                </div>
                <a class="text-2xl font-bold bg-gradient-to-r from-white to-teal-200 bg-clip-text text-transparent"
                    href="/dashboard">My Inventaris</a>
            </div>
            <div class="hidden md:flex items-center space-x-1">
                @if (auth()->check() && auth()->user()->is_admin)
                    <a href="{{ route('barangs.index') }}"
                        class="px-4 py-2 rounded-lg transition duration-200 font-medium {{ request()->routeIs('barangs.*') ? 'bg-teal-500/50 text-white' : 'text-slate-300 hover:text-white hover:bg-slate-700' }}">📦
                        Barang</a>
                    <a href="{{ route('users.index') }}"
                        class="px-4 py-2 rounded-lg transition duration-200 font-medium {{ request()->routeIs('users.*') ? 'bg-teal-500/50 text-white' : 'text-slate-300 hover:text-white hover:bg-slate-700' }}">👥
                        User</a>
                @endif
                <a href="{{ route('inventaris.index') }}"
                    class="px-4 py-2 rounded-lg transition duration-200 font-medium {{ request()->routeIs('inventaris.*') ? 'bg-teal-500/50 text-white' : 'text-slate-300 hover:text-white hover:bg-slate-700' }}">📋
                    Inventaris</a>
                @if (auth()->check())
                    <div class="ml-4 pl-4 border-l border-slate-600">
                        <span class="text-teal-300 font-medium">{{ auth()->user()->name }}</span>
                    </div>
                @endif
            </div>
        </div>
    </nav>
    <main class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50 py-8">
        @yield('content')
    </main>
</body>

</html>
