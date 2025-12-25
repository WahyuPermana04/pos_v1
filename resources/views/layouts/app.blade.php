<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','POS')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

@include('components.sidebar')

<div class="md:pl-64 min-h-screen flex flex-col">

    @include('components.navbar')

    <!-- OVERLAY MOBILE -->
    <div id="overlay"
         onclick="toggleSidebar()"
         class="fixed inset-0 bg-black bg-opacity-40 hidden z-30 md:hidden">
    </div>

    <main class="p-4 flex-1">
        @yield('content')
    </main>

</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('-translate-x-full');
    document.getElementById('overlay').classList.toggle('hidden');
}
</script>

</body>
</html>
