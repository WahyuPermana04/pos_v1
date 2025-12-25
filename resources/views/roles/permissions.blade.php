@extends('layouts.app')

@section('title','Hak Akses Role')

@section('content')
<div class="space-y-4">

    <h1 class="text-xl font-bold">
        Hak Akses Role: {{ $role->nama_role }}
    </h1>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('roles.permissions.update',$role->id) }}"
          class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($permissions as $p)
                <label class="flex items-center gap-2">
                    <input type="checkbox"
                           name="permission_ids[]"
                           value="{{ $p->id }}"
                           {{ in_array($p->id,$rolePermissions) ? 'checked' : '' }}
                           class="rounded">
                    <span class="font-mono text-sm">
                        {{ $p->kode_permission }}
                    </span>
                </label>
            @endforeach
        </div>

        <div class="flex gap-2 pt-4">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
            <a href="{{ route('roles.index') }}"
               class="px-4 py-2 border rounded">
                Kembali
            </a>
        </div>

    </form>
</div>
@endsection
