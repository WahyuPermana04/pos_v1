<?php

namespace App\Services;

use App\Models\Product;
use App\Models\MutasiStok;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class StockService
{
    public static function mutasi(
        Product $product,
        string $tipe,          // masuk | keluar
        int $qty,
        string $sumber,        // pembelian | penjualan | penyesuaian
        ?string $refId = null,
        ?string $keterangan = null,
        ?float $hargaModal = null
    ) {
        if ($qty <= 0) {
            throw new \Exception('Qty harus lebih dari 0');
        }

        $stokSebelum = $product->stok;

        if ($tipe === 'keluar' && $stokSebelum < $qty) {
            throw new \Exception('Stok tidak mencukupi');
        }

        $stokSesudah = $tipe === 'masuk'
            ? $stokSebelum + $qty
            : $stokSebelum - $qty;

        // simpan mutasi
        MutasiStok::create([
            'id' => 'MTS-' . date('Ymd') . '-' . Str::random(6),
            'product_id' => $product->id,
            'tipe' => $tipe,
            'qty' => $qty,
            'stok_sebelum' => $stokSebelum,
            'stok_sesudah' => $stokSesudah,
            'harga_modal' => $hargaModal ?? $product->harga_modal,
            'sumber' => $sumber,
            'ref_id' => $refId,
            'user_id' => Auth::id(),
            'keterangan' => $keterangan,
            'tanggal' => Carbon::now(),
        ]);

        // update stok produk
        $product->update([
            'stok' => $stokSesudah
        ]);
    }
}
