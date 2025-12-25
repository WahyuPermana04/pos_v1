@extends('layouts.app')

@section('title','Role & Hak Akses')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold">Role & Hak Akses</h1>

        <div class="flex gap-2">
            <a href="{{ route('permissions.index') }}"
               class="px-4 py-2 border rounded hover:bg-gray-50">
                Master Permission
            </a>

            <button
                onclick="openCreateModal()"
                class="bg-indigo-600 text-white px-4 py-2 rounded">
                + Role Baru
            </button>
        </div>
    </div>

    {{-- FLASH --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABLE --}}
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Role</th>
                    <th class="p-3 text-left">Deskripsi</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 w-48">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $r)
                <tr class="border-t">
                    <td class="p-3 font-semibold">
                        {{ $r->nama_role }}
                        @if($r->nama_role === 'Owner')
                            <span class="text-xs bg-gray-200 px-2 py-1 rounded ml-2">
                                Super
                            </span>
                        @endif
                    </td>
                    <td class="p-3">
                        {{ $r->deskripsi ?? '-' }}
                    </td>
                    <td class="p-3">
                        @if($r->status === 'aktif')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">
                                Aktif
                            </span>
                        @else
                            <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded text-xs">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="p-3 flex gap-2">

                        {{-- EDIT ROLE --}}
                        @if($r->nama_role !== 'Owner')
                        <button
                            onclick="openEditModal(
                                '{{ $r->id }}',
                                '{{ $r->nama_role }}',
                                '{{ $r->deskripsi }}',
                                '{{ $r->status }}'
                            )"
                            class="text-blue-600 hover:underline">
                            Edit
                        </button>
                        {{-- PERMISSION --}}
                        <a href="{{ route('roles.permissions',$r->id) }}"
                           class="text-indigo-600 hover:underline">
                            Hak Akses
                        </a>
                        @else
                            <span
                                class="inline-flex items-center px-2 py-1 text-xs font-medium
                                    bg-gray-100 text-gray-600 rounded">
                                Tidak bisa diubah
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ================= CREATE MODAL ================= --}}
<div id="createModal"
     class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
    <form method="POST"
          action="{{ route('roles.store') }}"
          class="bg-white w-full max-w-md p-6 rounded shadow space-y-4">
        @csrf
        <h2 class="font-bold text-lg">Tambah Role</h2>

        <input name="nama_role"
               required
               placeholder="Nama Role"
               class="w-full border p-2 rounded">

        <textarea name="deskripsi"
                  placeholder="Deskripsi"
                  class="w-full border p-2 rounded"></textarea>

        <div class="flex justify-end gap-2">
            <button type="button"
                    onclick="closeCreateModal()"
                    class="px-4 py-2 border rounded">
                Batal
            </button>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </div>
    </form>
</div>

{{-- ================= EDIT MODAL ================= --}}
<div id="editModal"
     class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
    <form method="POST"
          id="editForm"
          class="bg-white w-full max-w-md p-6 rounded shadow space-y-4">
        @csrf
        @method('PUT')

        <h2 class="font-bold text-lg">Edit Role</h2>

        <input name="nama_role"
               id="editNama"
               required
               class="w-full border p-2 rounded">

        <textarea name="deskripsi"
                  id="editDesc"
                  class="w-full border p-2 rounded"></textarea>

        <select name="status" id="editStatus" class="w-full border p-2 rounded">
            <option value="aktif">Aktif</option>
            <option value="nonaktif">Nonaktif</option>
        </select>

        <div class="flex justify-end gap-2">
            <button type="button"
                    onclick="closeEditModal()"
                    class="px-4 py-2 border rounded">
                Batal
            </button>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                Update
            </button>
        </div>
    </form>
</div>

{{-- ================= JS ================= --}}
<script>
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
}
function closeCreateModal() {
    document.getElementById('createModal').classList.add('hidden');
}

function openEditModal(id,nama,desc,status) {
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editForm').action = `/roles/${id}`;
    document.getElementById('editNama').value = nama;
    document.getElementById('editDesc').value = desc ?? '';
    document.getElementById('editStatus').value = status;
}
function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}
</script>
@endsection
