@extends('layouts.app')

@section('title','Manajemen User')

@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-xl font-bold">Manajemen User</h1>

    <a href="{{ route('users.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded">
        + Tambah User
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Username</th>
                <th class="px-4 py-3 text-left">Role</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($users as $u)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">
                    {{ $u->nama }}
                    @if($u->is_super_admin)
                        <span class="ml-2 text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded">
                            Super Admin
                        </span>
                    @endif
                </td>

                <td class="px-4 py-3">{{ $u->username }}</td>

                <td class="px-4 py-3">
                    {{ $u->roles->pluck('nama_role')->join(', ') ?: '-' }}
                </td>

                <td class="px-4 py-3 text-center">
                    @if($u->status === 'aktif')
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">
                            Aktif
                        </span>
                    @else
                        <span class="text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded">
                            Nonaktif
                        </span>
                    @endif
                </td>

                <td class="px-4 py-3 text-right space-x-3">
                    <a href="{{ route('users.edit',$u->id) }}"
                       class="text-indigo-600 hover:underline">
                        Edit
                    </a>

                    {{-- toggle --}}
                    @if(!$u->is_super_admin)
                    <form action="{{ route('users.toggle',$u->id) }}"
                          method="POST"
                          class="inline">
                        @csrf @method('PATCH')
                        <button class="text-red-600 hover:underline"
                                onclick="return confirm('Yakin ubah status user?')">
                            {{ $u->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
