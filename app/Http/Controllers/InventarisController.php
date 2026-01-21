<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventaris;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;

class InventarisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Inventaris::with(['barang', 'user']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('type', 'like', "%{$search}%")
                    ->orWhere('note', 'like', "%{$search}%")
                    ->orWhereHas('barang', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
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
            'item_id' => 'required|exists:barangs,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable',
        ]);

        $barang = Barang::findOrFail($validated['item_id']);

        // Validasi stok jika tipe transaksi adalah keluar
        if ($validated['type'] === 'out') {
            if ($barang->stock < $validated['quantity']) {
                return back()->withErrors(['quantity' => 'Stok tidak mencukupi. Stok tersedia: ' . $barang->stock])->withInput();
            }
        }

        // Tambahkan user_id dari user yang login
        $validated['user_id'] = Auth::id();

        // Simpan transaksi
        Inventaris::create($validated);

        // Update stok barang
        if ($validated['type'] === 'in') {
            $barang->increment('stock', $validated['quantity']);
        } else {
            $barang->decrement('stock', $validated['quantity']);
        }

        return redirect()->route('inventaris.index')->with('success', 'Transaksi stok berhasil ditambahkan.');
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
            'item_id' => 'required|exists:barangs,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable',
        ]);

        // Kembalikan stok lama
        $barangLama = Barang::findOrFail($inventaris->item_id);
        if ($inventaris->type === 'in') {
            $barangLama->decrement('stock', $inventaris->quantity);
        } else {
            $barangLama->increment('stock', $inventaris->quantity);
        }

        // Validasi stok baru
        $barangBaru = Barang::findOrFail($validated['item_id']);
        if ($validated['type'] === 'out') {
            if ($barangBaru->stock < $validated['quantity']) {
                // Kembalikan perubahan stok lama
                if ($inventaris->type === 'in') {
                    $barangLama->increment('stock', $inventaris->quantity);
                } else {
                    $barangLama->decrement('stock', $inventaris->quantity);
                }
                return back()->withErrors(['quantity' => 'Stok tidak mencukupi. Stok tersedia: ' . $barangBaru->stock])->withInput();
            }
        }

        // Update transaksi
        $inventaris->update($validated);

        // Update stok baru
        if ($validated['type'] === 'in') {
            $barangBaru->increment('stock', $validated['quantity']);
        } else {
            $barangBaru->decrement('stock', $validated['quantity']);
        }

        return redirect()->route('inventaris.index')->with('success', 'Transaksi stok berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $inventaris = Inventaris::findOrFail($id);
        $barang = Barang::findOrFail($inventaris->item_id);

        // Kembalikan stok saat hapus transaksi
        if ($inventaris->type === 'in') {
            $barang->decrement('stock', $inventaris->quantity);
        } else {
            $barang->increment('stock', $inventaris->quantity);
        }

        $inventaris->delete();
        return redirect()->route('inventaris.index')->with('success', 'Transaksi stok berhasil dihapus.');
    }

    /**
     * Export data transaksi to CSV
     */
    public function export()
    {
        $inventaris = Inventaris::with(['barang', 'user'])->orderBy('created_at', 'desc')->get();

        $filename = 'laporan_transaksi_stok_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($inventaris) {
            $file = fopen('php://output', 'w');

            // Add BOM untuk support UTF-8 di Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header CSV
            fputcsv($file, [
                'No',
                'Tanggal',
                'Kode Barang',
                'Nama Barang',
                'Tipe Transaksi',
                'Jumlah',
                'Satuan',
                'User',
                'Catatan'
            ]);

            // Data
            $no = 1;
            foreach ($inventaris as $item) {
                fputcsv($file, [
                    $no++,
                    $item->created_at->format('d/m/Y H:i'),
                    $item->barang->code ?? '-',
                    $item->barang->name ?? '-',
                    $item->type === 'in' ? 'Stok Masuk' : 'Stok Keluar',
                    $item->quantity,
                    $item->barang->unit ?? '-',
                    $item->user->name ?? '-',
                    $item->note ?? '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
