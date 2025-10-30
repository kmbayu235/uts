<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Http\Request;

class MakananController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $makanans = Makanan::with(['kategori', 'supplier'])
            ->when($search, function ($query, $search) {
                return $query->where('nama', 'like', "%$search%");
            })
            ->paginate(5);

        return view('makanan.index', compact('makanans', 'search'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $suppliers = Supplier::all();
        return view('makanan.create', compact('kategoris', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'kategori_id' => 'required',
            'supplier_id' => 'required',
        ]);

        Makanan::create($request->all());
        return redirect()->route('makanan.index')->with('success', 'Data makanan berhasil ditambahkan!');
    }

    public function edit(Makanan $makanan)
    {
        $kategoris = Kategori::all();
        $suppliers = Supplier::all();
        return view('makanan.edit', compact('makanan', 'kategoris', 'suppliers'));
    }

    public function update(Request $request, Makanan $makanan)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'kategori_id' => 'required',
            'supplier_id' => 'required',
        ]);

        $makanan->update($request->all());
        return redirect()->route('makanan.index')->with('success', 'Data makanan berhasil diperbarui!');
    }

    public function destroy(Makanan $makanan)
    {
        $makanan->delete();
        return redirect()->route('makanan.index')->with('success', 'Data makanan berhasil dihapus!');
    }
}
