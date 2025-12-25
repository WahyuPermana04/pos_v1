<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('nama_produk')
            ->paginate(15);

        $categories = Category::where('status','aktif')->get();

        return view('products.index', compact('products','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk'   => 'required',
            'category_id'   => 'required|exists:categories,id',
            'harga_modal'   => 'required|numeric',
            'harga_jual'    => 'required|numeric',
            'stok'          => 'required|integer|min:0',
        ]);

        $kode = $this->generateKodeProduk($request->category_id);

        Product::create([
            'id'             => 'PRD-'.date('Ymd').'-'.str_pad(Product::count()+1,4,'0',STR_PAD_LEFT),
            'kode_produk'    => $kode,
            'nama_produk'    => $request->nama_produk,
            'category_id'    => $request->category_id,
            'harga_modal'    => $request->harga_modal,
            'harga_jual'     => $request->harga_jual,
            'stok'           => $request->stok,
            'stok_minimum'   => $request->stok_minimum ?? 0,
            'status'         => 'aktif',
        ]);

        return back()->with('success','Produk berhasil ditambahkan');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_produk'   => 'required',
            'category_id'   => 'required|exists:categories,id',
            'harga_modal'   => 'required|numeric',
            'harga_jual'    => 'required|numeric',
        ]);

        $product->update([
            'nama_produk'  => $request->nama_produk,
            'category_id'  => $request->category_id,
            'harga_modal'  => $request->harga_modal,
            'harga_jual'   => $request->harga_jual,
            'stok_minimum' => $request->stok_minimum ?? 0,
        ]);

        return back()->with('success','Produk berhasil diupdate');
    }

    public function toggle(Product $product)
    {
        $product->status = $product->status === 'aktif' ? 'nonaktif' : 'aktif';
        $product->save();

        return back();
    }

    /**
     * ===============================
     * GENERATE KODE PRODUK
     * ===============================
     * Contoh:
     * Makanan  -> MAK-000001
     * Minuman  -> MIN-000001
     * Rokok    -> ROK-000001
     */
    private function generateKodeProduk($categoryId)
    {
        $category = Category::findOrFail($categoryId);

        // ambil 3 huruf pertama nama kategori (DINAMIS)
        $prefix = strtoupper(substr(
            preg_replace('/[^A-Za-z]/', '', $category->nama_kategori),
            0,
            3
        ));

        $last = Product::where('kode_produk', 'like', $prefix.'-%')
            ->orderBy('kode_produk', 'desc')
            ->first();

        $nextNumber = $last
            ? (int) substr($last->kode_produk, -6) + 1
            : 1;

        return $prefix.'-'.str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
