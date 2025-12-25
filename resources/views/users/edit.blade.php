@extends('layouts.app')

@section('title','Edit User')

@section('content')
<div class="max-w-xl bg-white p-6 rounded shadow">
    <h1 class="font-bold mb-4">Edit User</h1>

    <form method="POST" action="{{ route('users.update',$user->id) }}" class="space-y-4">
        @csrf @method('PUT')

        <input name="nama" value="{{ $user->nama }}" class="w-full border p-2 rounded">
        <input name="username" value="{{ $user->username }}" class="w-full border p-2 rounded">
        <input name="password" type="password" placeholder="Password baru (opsional)" class="w-full border p-2 rounded">

        @php
            $isSuperAdmin = $user->id === 1; // atau pakai role check
        @endphp

        @if($isSuperAdmin)
            <input type="hidden" name="role_id" value="{{ $currentRole }}">
            <div class="text-sm text-gray-500">
                Role Super Admin tidak dapat diubah
            </div>
        @else
            <select name="role_id" class="w-full border p-2 rounded">
                @foreach($roles as $r)
                    <option value="{{ $r->id }}" {{ $currentRole == $r->id ? 'selected' : '' }}>
                        {{ $r->nama_role }}
                    </option>
                @endforeach
            </select>
        @endif
        
        <button class="bg-indigo-600 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</div>
@endsection
