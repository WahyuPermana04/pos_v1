@extends('layouts.app')

@section('title','Penyesuaian Stok')

@section('content')
<div class="max-w-xl bg-white rounded-xl shadow p-6 space-y-4">

    <h1 class="text-lg font-semibold">Penyesuaian Stok</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('stok.penyesuaian.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="text-sm font-medium">Produk</label>
            <select required name="product_id"
                class="mt-1 w-full border rounded-lg px-3 py-2">
                @foreach($products as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->nama_produk }} (stok: {{ $p->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium">Jenis</label>
                <select required name="tipe"
                    class="mt-1 w-full border rounded-lg px-3 py-2">
                    <option value="masuk">Tambah</option>
                    <option value="keluar">Kurangi</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-medium">Jumlah</label>
                <input required type="number" min="1"
                    name="qty"
                    class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <div>
            <label class="text-sm font-medium">Keterangan</label>
            <input required
                name="keterangan"
                placeholder="Contoh: stok rusak, koreksi fisik"
                class="mt-1 w-full border rounded-lg px-3 py-2">
        </div>

        <div class="flex justify-end">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
