@extends('layouts.app')

@section('title','Tambah User')

@section('content')
<div class="max-w-xl bg-white p-6 rounded shadow">
    <h1 class="font-bold mb-4">Tambah User</h1>

    <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
        @csrf

        <input name="nama" placeholder="Nama" class="w-full border p-2 rounded">
        <input name="username" placeholder="Username" class="w-full border p-2 rounded">
        <input name="password" type="password" placeholder="Password" class="w-full border p-2 rounded">

        <select name="role_id" class="w-full border p-2 rounded">
            @foreach($roles as $r)
                <option value="{{ $r->id }}">{{ $r->nama_role }}</option>
            @endforeach
        </select>

        <button class="bg-indigo-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>
@endsection
