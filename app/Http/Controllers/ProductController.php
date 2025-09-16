<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Tampilkan semua produk
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('dashboard', compact('products'));
    }

    // Form tambah produk
    public function create()
    {
        return view('products.create');
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'status_barang' => 'required|boolean',
            'gambar_barang' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'jumlah_barang' => 'required|integer|min:0',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar_barang')) {
            $gambarPath = $request->file('gambar_barang')->store('products', 'public');
        }

        Product::create([
            'nama_barang'   => $request->nama_barang,
            'status_barang' => $request->status_barang,
            'gambar_barang' => $gambarPath,
            'jumlah_barang' => $request->jumlah_barang,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // Form edit
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Update produk
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'status_barang' => 'required|boolean',
            'gambar_barang' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'jumlah_barang' => 'required|integer|min:0',
        ]);

        $gambarPath = $product->gambar_barang;
        if ($request->hasFile('gambar_barang')) {
            // hapus gambar lama jika ada
            if ($gambarPath && Storage::disk('public')->exists($gambarPath)) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar_barang')->store('products', 'public');
        }

        $product->update([
            'nama_barang'   => $request->nama_barang,
            'status_barang' => $request->status_barang,
            'gambar_barang' => $gambarPath,
            'jumlah_barang' => $request->jumlah_barang,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // Hapus produk
    public function destroy(Product $product)
    {
        if ($product->gambar_barang && Storage::disk('public')->exists($product->gambar_barang)) {
            Storage::disk('public')->delete($product->gambar_barang);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
