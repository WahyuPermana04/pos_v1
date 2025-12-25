<div id="editModal"
     class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-xl rounded-xl shadow-lg">

        {{-- HEADER --}}
        <div class="px-6 py-4 border-b">
            <h2 class="text-lg font-semibold text-gray-800">
                Edit Produk
            </h2>
            <p class="text-sm text-gray-500">
                Perbarui informasi produk
            </p>
        </div>

        <form method="POST" id="editForm">
            @csrf
            @method('PUT')

            <div class="px-6 py-5 grid grid-cols-2 gap-4">

                <div class="col-span-2">
                    <label class="text-sm font-medium">Nama Produk</label>
                    <input required id="edit_nama"
                        name="nama_produk"
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="text-sm font-medium">Kategori</label>
                    <select required id="edit_category"
                        name="category_id"
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium">Harga Modal</label>
                    <input required type="number" min="0"
                        id="edit_modal"
                        name="harga_modal"
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="text-sm font-medium">Harga Jual</label>
                    <input required type="number" min="0"
                        id="edit_jual"
                        name="harga_jual"
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

                <div class="col-span-2">
                    <label class="text-sm font-medium">Stok Minimum</label>
                    <input type="number" min="0"
                        id="edit_minimum"
                        name="stok_minimum"
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

            </div>

            <div class="px-6 py-4 border-t flex justify-end gap-2">
                <button type="button"
                    onclick="closeEditModal()"
                    class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">
                    Batal
                </button>
                <button
                    class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                    Update Produk
                </button>
            </div>
        </form>
    </div>
</div>
