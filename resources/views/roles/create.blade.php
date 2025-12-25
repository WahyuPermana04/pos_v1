@extends('layouts.app')

@section('title','Tambah Role')

@section('content')
<div class="max-w-xl bg-white p-6 rounded shadow">
    <h1 class="font-bold mb-4">Tambah Role</h1>

    <form method="POST" action="{{ route('roles.store') }}" class="space-y-4">
        @csrf

        <input name="nama_role" placeholder="Nama Role"
               class="w-full border p-2 rounded">

        <textarea name="deskripsi" placeholder="Deskripsi"
                  class="w-full border p-2 rounded"></textarea>

        <button class="bg-indigo-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>
@endsection
