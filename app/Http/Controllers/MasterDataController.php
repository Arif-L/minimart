<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MasterDataController extends Controller
{
    private function detectKategoriColumns(): array
    {
        $cols = Schema::hasTable('kategori') ? Schema::getColumnListing('kategori') : [];

        $idCol = in_array('id_kategori', $cols) ? 'id_kategori' : (in_array('id', $cols) ? 'id' : ($cols[0] ?? 'id'));
        $nameCol = in_array('nama_kategori', $cols) ? 'nama_kategori' : (in_array('nama', $cols) ? 'nama' : (in_array('kategori', $cols) ? 'kategori' : 'nama_kategori'));
        $descCol = in_array('keterangan', $cols) ? 'keterangan' : (in_array('deskripsi', $cols) ? 'deskripsi' : null);

        return compact('idCol', 'nameCol', 'descCol', 'cols');
    }

    private function detectSupplierColumns(): array
    {
        $cols = Schema::hasTable('supplier') ? Schema::getColumnListing('supplier') : [];

        $idCol = in_array('id_supplier', $cols) ? 'id_supplier' : (in_array('id', $cols) ? 'id' : ($cols[0] ?? 'id'));
        $nameCol = in_array('nama_supplier', $cols) ? 'nama_supplier' : (in_array('nama', $cols) ? 'nama' : (in_array('supplier', $cols) ? 'supplier' : 'nama_supplier'));
        $addrCol = in_array('alamat', $cols) ? 'alamat' : null;
        $phoneCol = in_array('telepon', $cols) ? 'telepon' : (in_array('no_hp', $cols) ? 'no_hp' : (in_array('kontak', $cols) ? 'kontak' : null));

        return compact('idCol', 'nameCol', 'addrCol', 'phoneCol', 'cols');
    }

    // ==================== KATEGORI CRUD ====================
    public function indexKategori()
    {
        $meta = $this->detectKategoriColumns();
        $rows = Schema::hasTable('kategori')
            ? DB::table('kategori')->orderBy($meta['idCol'], 'asc')->get()
            : collect();

        $kategoris = $rows->map(function ($r) use ($meta) {
            $arr = (array) $r;
            return (object) [
                'id' => $arr[$meta['idCol']] ?? null,
                'nama' => $arr[$meta['nameCol']] ?? '-',
                'keterangan' => $meta['descCol'] ? ($arr[$meta['descCol']] ?? '') : '',
            ];
        });

        return view('kategori.index', compact('kategoris'));
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $meta = $this->detectKategoriColumns();
        $data = [
            $meta['nameCol'] => $request->nama_kategori,
        ];

        if ($meta['descCol']) {
            $data[$meta['descCol']] = $request->keterangan ?? '';
        }

        DB::table('kategori')->insert($data);

        return redirect('/kategori')->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function updateKategori(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $meta = $this->detectKategoriColumns();
        $data = [
            $meta['nameCol'] => $request->nama_kategori,
        ];

        if ($meta['descCol']) {
            $data[$meta['descCol']] = $request->keterangan ?? '';
        }

        DB::table('kategori')->where($meta['idCol'], $id)->update($data);

        return redirect('/kategori')->with('success', 'Data kategori berhasil diperbarui.');
    }

    public function destroyKategori($id)
    {
        $meta = $this->detectKategoriColumns();

        try {
            DB::table('kategori')->where($meta['idCol'], $id)->delete();
            return redirect('/kategori')->with('success', 'Kategori berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect('/kategori')->withErrors('Kategori tidak dapat dihapus karena masih digunakan pada data barang.');
        }
    }

    // ==================== SUPPLIER CRUD ====================
    public function indexSupplier()
    {
        $meta = $this->detectSupplierColumns();
        $rows = Schema::hasTable('supplier')
            ? DB::table('supplier')->orderBy($meta['idCol'], 'asc')->get()
            : collect();

        $suppliers = $rows->map(function ($r) use ($meta) {
            $arr = (array) $r;
            return (object) [
                'id' => $arr[$meta['idCol']] ?? null,
                'nama' => $arr[$meta['nameCol']] ?? '-',
                'alamat' => $meta['addrCol'] ? ($arr[$meta['addrCol']] ?? '') : '',
                'telepon' => $meta['phoneCol'] ? ($arr[$meta['phoneCol']] ?? '') : '',
            ];
        });

        return view('supplier.index', compact('suppliers'));
    }

    public function storeSupplier(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:120',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:30',
        ]);

        $meta = $this->detectSupplierColumns();
        $data = [
            $meta['nameCol'] => $request->nama_supplier,
        ];

        if ($meta['addrCol']) {
            $data[$meta['addrCol']] = $request->alamat ?? '';
        }
        if ($meta['phoneCol']) {
            $data[$meta['phoneCol']] = $request->telepon ?? '';
        }

        DB::table('supplier')->insert($data);

        return redirect('/supplier')->with('success', 'Supplier baru berhasil ditambahkan.');
    }

    public function updateSupplier(Request $request, $id)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:120',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:30',
        ]);

        $meta = $this->detectSupplierColumns();
        $data = [
            $meta['nameCol'] => $request->nama_supplier,
        ];

        if ($meta['addrCol']) {
            $data[$meta['addrCol']] = $request->alamat ?? '';
        }
        if ($meta['phoneCol']) {
            $data[$meta['phoneCol']] = $request->telepon ?? '';
        }

        DB::table('supplier')->where($meta['idCol'], $id)->update($data);

        return redirect('/supplier')->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroySupplier($id)
    {
        $meta = $this->detectSupplierColumns();

        try {
            DB::table('supplier')->where($meta['idCol'], $id)->delete();
            return redirect('/supplier')->with('success', 'Supplier berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect('/supplier')->withErrors('Supplier tidak dapat dihapus karena masih digunakan pada data barang.');
        }
    }
}