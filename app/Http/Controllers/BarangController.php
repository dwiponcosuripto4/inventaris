<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Category;
use App\Models\Location;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Barang::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('location', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Pagination dengan 10 item per halaman
        $barangs = $query->latest()->paginate(10)->withQueryString();

        return view('barangs.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $locations = Location::all();
        return view('barangs.create', compact('categories', 'locations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:barangs,code',
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'stock' => 'required|integer|min:0',
            'unit' => 'required',
            'description' => 'nullable',
        ]);
        Barang::create($validated);
        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barangs.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $categories = Category::all();
        $locations = Location::all();
        return view('barangs.edit', compact('barang', 'categories', 'locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $validated = $request->validate([
            'code' => 'required|unique:barangs,code,' . $barang->id,
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'stock' => 'required|integer|min:0',
            'unit' => 'required',
            'description' => 'nullable',
        ]);
        $barang->update($validated);
        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil dihapus.');
    }

    /**
     * Export data barang to CSV
     */
    public function export()
    {
        $barangs = Barang::with(['category', 'location'])->get();

        $filename = 'laporan_barang_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($barangs) {
            $file = fopen('php://output', 'w');

            // Add BOM untuk support UTF-8 di Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header CSV
            fputcsv($file, [
                'No',
                'Kode Barang',
                'Nama Barang',
                'Kategori',
                'Lokasi',
                'Stok',
                'Satuan',
                'Deskripsi',
                'Tanggal Dibuat'
            ]);

            // Data
            $no = 1;
            foreach ($barangs as $barang) {
                fputcsv($file, [
                    $no++,
                    $barang->code,
                    $barang->name,
                    $barang->category->name ?? '-',
                    $barang->location->name ?? '-',
                    $barang->stock,
                    $barang->unit,
                    $barang->description ?? '-',
                    $barang->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
