<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('id_barang', $search);
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $barangs = $query->orderBy('id_barang', 'asc')->get();

        return view('barang.index', compact('barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'id_kategori' => 'required|integer',
            'id_supplier' => 'required|integer',
            'satuan' => 'required|string|max:50',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Barang::create($validated);

        return redirect('/barang')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'id_kategori' => 'required|integer',
            'id_supplier' => 'required|integer',
            'satuan' => 'required|string|max:50',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $barang->update($validated);

        return redirect('/barang')->with('success', 'Barang berhasil diperbarui.');
    }

public function destroy($id)
{
    $barang = Barang::findOrFail($id);

    try {
        $barang->delete();
        return redirect('/barang')->with('success', 'Barang berhasil dihapus.');
    } catch (QueryException $e) {
        if ($e->getCode() === '23000') {
            return redirect('/barang')->withErrors([
                'delete' => 'Barang tidak dapat dihapus karena masih tercatat pada data transaksi.',
            ]);
        }

        throw $e;
    }
}
}