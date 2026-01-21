<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Inventaris;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total barang
        $totalBarang = Barang::count();

        // Total transaksi
        $totalTransaksi = Inventaris::count();

        // Total stok
        $totalStok = Barang::sum('stock');

        // Transaksi masuk dan keluar hari ini
        $transaksiMasukHariIni = Inventaris::where('type', 'in')
            ->whereDate('created_at', today())
            ->sum('quantity');
        $transaksiKeluarHariIni = Inventaris::where('type', 'out')
            ->whereDate('created_at', today())
            ->sum('quantity');

        // Data untuk Bar Chart - Stok per Kategori
        $stokPerKategori = Category::withCount(['barangs as total_stock' => function ($query) {
            $query->select(DB::raw('SUM(stock)'));
        }])->get();

        $categoryNames = $stokPerKategori->pluck('name')->toArray();
        $categoryStocks = $stokPerKategori->pluck('total_stock')->toArray();

        // Data untuk Pie Chart - Transaksi In vs Out (7 hari terakhir)
        $transaksiIn = Inventaris::where('type', 'in')
            ->where('created_at', '>=', now()->subDays(7))
            ->sum('quantity');
        $transaksiOut = Inventaris::where('type', 'out')
            ->where('created_at', '>=', now()->subDays(7))
            ->sum('quantity');

        // Data untuk Line Chart - Transaksi 7 Hari Terakhir
        $last7Days = [];
        $transaksiInPerDay = [];
        $transaksiOutPerDay = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $last7Days[] = $date->format('d M');

            $transaksiInPerDay[] = Inventaris::where('type', 'in')
                ->whereDate('created_at', $date)
                ->sum('quantity');

            $transaksiOutPerDay[] = Inventaris::where('type', 'out')
                ->whereDate('created_at', $date)
                ->sum('quantity');
        }

        return view('dashboard', compact(
            'totalBarang',
            'totalTransaksi',
            'totalStok',
            'transaksiMasukHariIni',
            'transaksiKeluarHariIni',
            'categoryNames',
            'categoryStocks',
            'transaksiIn',
            'transaksiOut',
            'last7Days',
            'transaksiInPerDay',
            'transaksiOutPerDay'
        ));
    }
}
