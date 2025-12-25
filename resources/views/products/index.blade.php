@extends('layouts.app')

@section('title','Produk')

@section('content')
<div class="space-y-4">

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- HEADER ACTION --}}
    <div class="flex items-center justify-between">
        <input
            type="text"
            id="search"
            placeholder="Cari produk..."
            class="border rounded px-3 py-2 w-64 text-sm"
            onkeyup="filterTable()"
        >

        @permission('produk.tambah')
        <button
            onclick="openCreateModal()"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded text-sm">
            + Produk
        </button>
        @endpermission
    </div>

    {{-- TABLE --}}
    <div class="overflow-x-auto bg-white rounded shadow">
        <table id="productTable" class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">Produk</th>
                    <th class="text-left">Kategori</th>
                    <th class="text-right">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Status</th>
                    <th class="text-right"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                <tr class="border-t hover:bg-gray-50">

                    {{-- PRODUK --}}
                    <td class="p-3">
                        <div class="font-medium text-gray-800">
                            {{ $p->nama_produk }}
                        </div>
                        <div class="text-xs text-gray-400">
                            {{ $p->kode_produk }}
                        </div>
                    </td>

                    {{-- KATEGORI --}}
                    <td>
                        <span class="px-2 py-1 text-xs rounded bg-gray-100">
                            {{ $p->category->nama_kategori }}
                        </span>
                    </td>

                    {{-- HARGA --}}
                    <td class="text-right font-semibold">
                        Rp {{ number_format($p->harga_jual) }}
                    </td>

                    {{-- STOK --}}
                    <td class="text-center">
                        <span class="
                            px-2 py-1 rounded text-xs
                            {{ $p->stok == 0 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                            {{ $p->stok }}
                        </span>
                    </td>

                    {{-- STATUS --}}
                    <td class="text-center">
                        <span class="
                            px-2 py-1 rounded text-xs
                            {{ $p->status == 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200' }}">
                            {{ $p->status }}
                        </span>
                    </td>

                    {{-- AKSI --}}
                    <td class="text-right p-3 whitespace-nowrap">
                        @permission('produk.edit')
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md
                                border border-indigo-200 text-indigo-600
                                hover:bg-indigo-50 hover:border-indigo-400"
                            data-id="{{ $p->id }}"
                            data-nama="{{ $p->nama_produk }}"
                            data-category="{{ $p->category_id }}"
                            data-modal="{{ $p->harga_modal }}"
                            data-jual="{{ $p->harga_jual }}"
                            data-minimum="{{ $p->stok_minimum }}"
                            onclick="openEditModal(this)">
                            ✏️ Edit
                        </button>
                        @endpermission
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $products->links() }}

</div>

{{-- MODALS --}}
@include('products.modal-create')
@include('products.modal-edit')

<script>
function filterTable() {
    const keyword = document.getElementById('search').value.toLowerCase();
    document.querySelectorAll('#productTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword)
            ? ''
            : 'none';
    });
}
</script>

<script>
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
}

function closeCreateModal() {
    document.getElementById('createModal').classList.add('hidden');
}

function openEditModal(el) {
    const form = document.getElementById('editForm');

    form.action = `/products/${el.dataset.id}`;

    document.getElementById('edit_nama').value     = el.dataset.nama;
    document.getElementById('edit_category').value = el.dataset.category;
    document.getElementById('edit_modal').value    = el.dataset.modal;
    document.getElementById('edit_jual').value     = el.dataset.jual;
    document.getElementById('edit_minimum').value  = el.dataset.minimum ?? 0;

    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

</script>
@endsection
