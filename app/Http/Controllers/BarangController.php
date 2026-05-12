<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource with search, filter, and stock indicators.
     */
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $barangs = $query->latest()->paginate(10)->withQueryString();

        $stokMenipis = Barang::where('jumlah_stok', '>', 0)
            ->whereColumn('jumlah_stok', '<=', 'stok_minimum')
            ->count();

        $stokHabis = Barang::where('jumlah_stok', 0)->count();

        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barang.index', compact(
            'barangs',
            'kategoris',
            'stokMenipis',
            'stokHabis',
            'totalBarang',
            'totalKategori',
        ));
    }

    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barang.form', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_barang' => 'required|string|max:255',
            'foto_barang' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jumlah_stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan' => 'required|in:pcs,pack,box',
            'harga_beli' => 'required|integer|min:0',
            'harga_jual' => 'required|integer|min:0',
            'berat_ukuran' => 'required|integer|min:0',
            'lokasi_simpan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('foto_barang')) {
            $validated['foto_barang'] = $request->file('foto_barang')
                ->store('barang', 'public');
        }

        Barang::create($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barang.form', compact('barang', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_barang' => 'required|string|max:255',
            'foto_barang' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jumlah_stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan' => 'required|in:pcs,pack,box',
            'harga_beli' => 'required|integer|min:0',
            'harga_jual' => 'required|integer|min:0',
            'berat_ukuran' => 'required|integer|min:0',
            'lokasi_simpan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('foto_barang')) {
            $validated['foto_barang'] = $request->file('foto_barang')
                ->store('barang', 'public');
        }

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
