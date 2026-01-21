<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventaris;
use App\Models\Barang;

class InventarisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Inventaris::with('barang');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_inventaris', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('kondisi', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhereHas('barang', function ($q) use ($search) {
                        $q->where('nama_barang', 'like', "%{$search}%");
                    });
            });
        }

        // Pagination dengan 10 item per halaman
        $inventaris = $query->latest()->paginate(10)->withQueryString();

        return view('inventaris.index', compact('inventaris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::all();
        return view('inventaris.create', compact('barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'kode_inventaris' => 'required|unique:inventaris,kode_inventaris',
            'lokasi' => 'required',
            'kondisi' => 'required',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable',
        ]);
        Inventaris::create($validated);
        return redirect()->route('inventaris.index')->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $inventaris = Inventaris::with('barang')->findOrFail($id);
        return view('inventaris.show', compact('inventaris'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $inventaris = Inventaris::findOrFail($id);
        $barangs = Barang::all();
        return view('inventaris.edit', compact('inventaris', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $inventaris = Inventaris::findOrFail($id);
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'kode_inventaris' => 'required|unique:inventaris,kode_inventaris,' . $inventaris->id,
            'lokasi' => 'required',
            'kondisi' => 'required',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable',
        ]);
        $inventaris->update($validated);
        return redirect()->route('inventaris.index')->with('success', 'Data inventaris berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $inventaris = Inventaris::findOrFail($id);
        $inventaris->delete();
        return redirect()->route('inventaris.index')->with('success', 'Data inventaris berhasil dihapus.');
    }
}
