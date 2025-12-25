@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<h1 class="text-xl font-bold mb-2">Dashboard</h1>
<p>Selamat datang, {{ auth()->user()->nama }}</p>
@endsection
