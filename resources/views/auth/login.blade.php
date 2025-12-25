@extends('layouts.auth')

@section('title','Login')

@section('content')
<div class="w-full max-w-sm bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4 text-center">Login POS</h1>

    @if($errors->any())
        <div class="mb-3 text-sm text-red-600">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm mb-1">Username</label>
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                class="w-full border rounded px-3 py-2"
                required
                autofocus
            >
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-1">Password</label>
            <input
                type="password"
                name="password"
                class="w-full border rounded px-3 py-2"
                required
            >
        </div>

        <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Login
        </button>
    </form>
</div>
@endsection
