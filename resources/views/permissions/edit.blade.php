@extends('layouts.app')

@section('title','Edit Permission')

@section('content')
<div class="max-w-lg bg-white p-6 rounded shadow">
    <h1 class="font-bold text-lg mb-4">Edit Permission</h1>

    <form method="POST" action="{{ route('permissions.update',$permission->id) }}" class="space-y-4">
        @csrf @method('PUT')

        <div>
            <label class="text-sm">Kode Permission</label>
            <input name="kode_permission"
                   value="{{ old('kode_permission',$permission->kode_permission) }}"
                   class="w-full border p-2 rounded">
            @error('kode_permission')
                <div class="text-red-500 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="text-sm">Deskripsi</label>
            <textarea name="deskripsi"
                      class="w-full border p-2 rounded"
                      rows="3">{{ old('deskripsi',$permission->deskripsi) }}</textarea>
        </div>

        <div class="flex gap-2">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                Update
            </button>
            <a href="{{ route('permissions.index') }}"
               class="px-4 py-2 border rounded">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
