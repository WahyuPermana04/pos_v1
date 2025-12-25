@extends('layouts.app')

@section('title','Edit Role')

@section('content')
<div class="max-w-xl bg-white p-6 rounded shadow">
    <h1 class="font-bold mb-4">Edit Role</h1>

    <form method="POST" action="{{ route('roles.update',$role->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <input name="nama_role" value="{{ $role->nama_role }}"
               class="w-full border p-2 rounded">

        <textarea name="deskripsi"
                  class="w-full border p-2 rounded">{{ $role->deskripsi }}</textarea>

        <button class="bg-indigo-600 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</div>
@endsection
