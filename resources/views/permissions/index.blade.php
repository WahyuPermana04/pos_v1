@extends('layouts.app')

@section('title','Management Permission')

@section('content')
<div class="space-y-4">

    <div class="flex justify-between items-center">
        <h1 class="text-xl font-bold">Management Permission</h1>
        <a href="{{ route('permissions.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded">
            + Permission
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Kode</th>
                    <th class="p-3 text-left">Deskripsi</th>
                    <th class="p-3 w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($permissions as $p)
                <tr class="border-t">
                    <td class="p-3 font-mono">{{ $p->kode_permission }}</td>
                    <td class="p-3">{{ $p->deskripsi }}</td>
                    <td class="p-3">
                        <a href="{{ route('permissions.edit',$p->id) }}"
                           class="text-indigo-600 hover:underline">
                            Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-4 text-center text-gray-500">
                        Belum ada permission
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
