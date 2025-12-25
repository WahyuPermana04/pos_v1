<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    public function index()
    {
        $products = Product::where('status','aktif')
            ->orderBy('nama_produk')
            ->get();

        return view('stock-adjustments.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
            'tipe' => 'required|in:masuk,keluar',
            'keterangan' => 'required|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);

        StockService::mutasi(
            $product,
            $request->tipe,
            $request->qty,
            'penyesuaian',
            null,
            $request->keterangan
        );

        return back()->with('success','Stok berhasil disesuaikan');
    }
}
