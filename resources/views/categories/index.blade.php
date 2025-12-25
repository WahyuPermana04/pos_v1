@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<div class="p-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold">Data Kategori</h1>

        @permission('produk.tambah')
        <button
            onclick="openCreateModal()"
            class="bg-indigo-600 text-white px-4 py-2 rounded">
            + Tambah
        </button>
        @endpermission
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full border-collapse">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-3 border">#</th>
                    <th class="p-3 border">Nama Kategori</th>
                    <th class="p-3 border w-40">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $c)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border">{{ $loop->iteration }}</td>
                    <td class="p-3 border">{{ $c->nama_kategori }}</td>
                    <td class="p-3 border space-x-2">
                        @permission('produk.edit')
                        <button
                            onclick="openEditModal(
                                '{{ $c->id }}',
                                '{{ $c->nama_kategori }}'
                            )"
                            class="text-blue-600 hover:underline">
                            Edit
                        </button>
                        @endpermission
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-4 text-center text-gray-500">
                        Belum ada kategori
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===================== --}}
{{-- MODAL CREATE --}}
{{-- ===================== --}}
<div id="createModal"
     class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded p-6">
        <h2 class="font-bold mb-4">Tambah Kategori</h2>

        <form method="POST" action="{{ route('categories.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 text-sm">Nama Kategori</label>
                <input
                    name="nama_kategori"
                    class="w-full border p-2 rounded"
                    required>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button"
                        onclick="closeCreateModal()"
                        class="px-4 py-2 border rounded">
                    Batal
                </button>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===================== --}}
{{-- MODAL EDIT --}}
{{-- ===================== --}}
<div id="editModal"
     class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded p-6">
        <h2 class="font-bold mb-4">Edit Kategori</h2>

        <form method="POST" id="editForm">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1 text-sm">Nama Kategori</label>
                <input
                    name="nama_kategori"
                    id="editNama"
                    class="w-full border p-2 rounded"
                    required>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button"
                        onclick="closeEditModal()"
                        class="px-4 py-2 border rounded">
                    Batal
                </button>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===================== --}}
{{-- SCRIPT --}}
{{-- ===================== --}}
<script>
function openCreateModal() {
    const modal = document.getElementById('createModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeCreateModal() {
    const modal = document.getElementById('createModal');
    modal.classList.add('hidden');
}

function openEditModal(id, nama) {
    document.getElementById('editNama').value = nama;
    document.getElementById('editForm').action = `/categories/${id}`;

    const modal = document.getElementById('editModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.add('hidden');
}
</script>
@endsection
