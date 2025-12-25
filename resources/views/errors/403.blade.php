@extends('layouts.app')

@section('title','Akses Ditolak')

@section('content')
<div class="min-h-[60vh] flex items-center justify-center">
    <div class="text-center max-w-md">
        <div class="text-6xl font-bold text-red-600 mb-4">403</div>
        <h1 class="text-xl font-semibold mb-2">
            Akses Ditolak
        </h1>
        <p class="text-gray-600 mb-6">
            Anda tidak memiliki hak akses untuk membuka halaman ini.
            Silakan hubungi administrator jika merasa ini kesalahan.
        </p>

        <a href="{{ route('dashboard') }}"
           class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
