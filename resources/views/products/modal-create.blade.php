<div id="createModal"
     class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-xl rounded-xl shadow-lg">

        {{-- HEADER --}}
        <div class="px-6 py-4 border-b">
            <h2 class="text-lg font-semibold text-gray-800">
                Tambah Produk
            </h2>
            <p class="text-sm text-gray-500">
                Lengkapi data produk dengan benar
            </p>
        </div>

        {{-- BODY --}}
        <form method="POST" action="{{ route('products.store') }}">
            @csrf

            <div class="px-6 py-5 grid grid-cols-2 gap-4">

                <div class="col-span-2">
                    <label class="text-sm font-medium">Nama Produk</label>
                    <input required
                        name="nama_produk"
                        class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200">
                </div>

                <div>
                    <label class="text-sm font-medium">Kategori</label>
                    <select required name="category_id"
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium">Stok Awal</label>
                    <input required type="number" min="0"
                        name="stok"
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="text-sm font-medium">Harga Modal</label>
                    <input required type="number" min="0"
                        name="harga_modal"
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="text-sm font-medium">Harga Jual</label>
                    <input required type="number" min="0"
                        name="harga_jual"
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

                <div class="col-span-2">
                    <label class="text-sm font-medium">
                        Stok Minimum <span class="text-gray-400">(opsional)</span>
                    </label>
                    <input type="number" min="0"
                        name="stok_minimum"
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="px-6 py-4 border-t flex justify-end gap-2">
                <button type="button"
                    onclick="closeCreateModal()"
                    class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">
                    Batal
                </button>
                <button
                    class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>
