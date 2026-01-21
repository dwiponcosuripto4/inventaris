@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Welcome Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-200 mb-8">
            <div
                class="bg-gradient-to-r from-slate-900 via-teal-800 to-slate-900 px-8 py-8 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-teal-500/20 to-transparent opacity-50"></div>
                <div class="absolute -top-16 -right-16 h-40 w-40 bg-teal-400 rounded-full opacity-10"></div>
                <div class="absolute -bottom-16 -left-16 h-40 w-40 bg-amber-400 rounded-full opacity-10"></div>

                <div class="relative z-10">
                    <h2 class="text-4xl font-black mb-2 text-white drop-shadow-lg">Dashboard Inventaris</h2>
                    <p class="text-teal-200 text-lg font-semibold">{{ Auth::user()->name }}</p>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <div
                class="bg-gradient-to-br from-slate-700 to-slate-800 rounded-xl p-6 text-white shadow-lg border border-slate-600">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-3xl">📦</span>
                    <span class="text-2xl font-bold">{{ $totalBarang }}</span>
                </div>
                <p class="text-slate-200 font-semibold">Total Barang</p>
            </div>

            <div
                class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl p-6 text-white shadow-lg border border-teal-400">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-3xl">📊</span>
                    <span class="text-2xl font-bold">{{ $totalStok }}</span>
                </div>
                <p class="text-teal-50 font-semibold">Total Stok</p>
            </div>

            <div
                class="bg-gradient-to-br from-slate-700 to-slate-800 rounded-xl p-6 text-white shadow-lg border border-slate-600">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-3xl">🔄</span>
                    <span class="text-2xl font-bold">{{ $totalTransaksi }}</span>
                </div>
                <p class="text-slate-200 font-semibold">Total Transaksi</p>
            </div>

            <div
                class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl p-6 text-white shadow-lg border border-teal-400">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-3xl">⬇️</span>
                    <span class="text-2xl font-bold">{{ $transaksiMasukHariIni }}</span>
                </div>
                <p class="text-teal-50 font-semibold">Masuk Hari Ini</p>
            </div>

            <div
                class="bg-gradient-to-br from-amber-400 to-amber-500 rounded-xl p-6 text-slate-900 shadow-lg border-2 border-amber-300">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-3xl">⬆️</span>
                    <span class="text-2xl font-bold">{{ $transaksiKeluarHariIni }}</span>
                </div>
                <p class="text-slate-800 font-semibold">Keluar Hari Ini</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Bar Chart Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-4">
                    <h3 class="text-white text-lg font-bold">📊 Stok Barang per Kategori</h3>
                </div>
                <div class="p-6">
                    <canvas id="barChart" height="300"></canvas>
                </div>
            </div>

            <!-- Pie Chart Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-4">
                    <h3 class="text-white text-lg font-bold">🥧 Transaksi 7 Hari Terakhir</h3>
                </div>
                <div class="p-6">
                    <canvas id="pieChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Line Chart Section -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-4">
                <h3 class="text-white text-lg font-bold">📈 Tren Transaksi Harian (7 Hari Terakhir)</h3>
            </div>
            <div class="p-6">
                <canvas id="lineChart" height="120"></canvas>
            </div>
        </div>

        <!-- Logout Section -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="p-6 text-center">
                <p class="text-slate-600 mb-4 text-lg">
                    Kelola inventaris dengan <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-teal-500 font-bold">percaya
                        diri</span>
                </p>
                <form method="POST" action="{{ route('logout') }}" class="max-w-md mx-auto">
                    @csrf
                    <button type="submit"
                        class="w-full py-3 px-6 bg-gradient-to-r from-slate-900 to-slate-800 hover:from-slate-800 hover:to-slate-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition duration-200 border-2 border-amber-400">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Bar Chart - Stok per Kategori
        const barCtx = document.getElementById('barChart').getContext('2d');
        const barChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: @json($categoryNames),
                datasets: [{
                    label: 'Total Stok',
                    data: @json($categoryStocks),
                    backgroundColor: [
                        'rgba(51, 65, 85, 0.8)',
                        'rgba(20, 184, 166, 0.8)',
                        'rgba(71, 85, 105, 0.8)',
                        'rgba(251, 191, 36, 0.8)',
                        'rgba(45, 212, 191, 0.8)'
                    ],
                    borderColor: [
                        'rgb(51, 65, 85)',
                        'rgb(20, 184, 166)',
                        'rgb(71, 85, 105)',
                        'rgb(251, 191, 36)',
                        'rgb(45, 212, 191)'
                    ],
                    borderWidth: 2,
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Pie Chart - Transaksi In vs Out
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        const pieChart = new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Stok Masuk', 'Stok Keluar'],
                datasets: [{
                    data: [@json($transaksiIn), @json($transaksiOut)],
                    backgroundColor: [
                        'rgba(20, 184, 166, 0.8)',
                        'rgba(251, 191, 36, 0.8)'
                    ],
                    borderColor: [
                        'rgb(20, 184, 166)',
                        'rgb(251, 191, 36)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed + ' unit';
                                return label;
                            }
                        }
                    }
                }
            }
        });

        // Line Chart - Tren Transaksi Harian
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        const lineChart = new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: @json($last7Days),
                datasets: [{
                        label: 'Stok Masuk',
                        data: @json($transaksiInPerDay),
                        borderColor: 'rgb(20, 184, 166)',
                        backgroundColor: 'rgba(20, 184, 166, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: 'rgb(20, 184, 166)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    },
                    {
                        label: 'Stok Keluar',
                        data: @json($transaksiOutPerDay),
                        borderColor: 'rgb(251, 191, 36)',
                        backgroundColor: 'rgba(251, 191, 36, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: 'rgb(251, 191, 36)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            padding: 15,
                            font: {
                                size: 13,
                                weight: 'bold'
                            },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed.y + ' unit';
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
@endsection
