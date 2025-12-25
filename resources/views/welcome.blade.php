<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laravel 10 + Tailwind 3</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <span class="text-xl font-bold text-indigo-600">
                POS v1
            </span>
            <div class="space-x-6">
                <a href="#" class="text-gray-600 hover:text-indigo-600">Dashboard</a>
                <a href="#" class="text-gray-600 hover:text-indigo-600">Features</a>
                <a href="#" class="text-gray-600 hover:text-indigo-600">Pricing</a>
                <a href="#" class="text-gray-600 hover:text-indigo-600">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-indigo-600 to-blue-500 text-white">
        <div class="max-w-7xl mx-auto px-6 py-24 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-6">
                Laravel 10 + Tailwind 3
            </h1>
            <p class="text-lg md:text-xl mb-8 text-indigo-100">
                Landing page ini 100% Tailwind CSS tanpa custom CSS.
            </p>
            <div class="flex justify-center gap-4">
                <a href="#"
                   class="px-6 py-3 bg-white text-indigo-600 font-semibold rounded-lg shadow hover:bg-gray-100 transition">
                    Get Started
                </a>
                <a href="#"
                   class="px-6 py-3 border border-white font-semibold rounded-lg hover:bg-white hover:text-indigo-600 transition">
                    Learn More
                </a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12">
                Kenapa Pakai Stack Ini?
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow">
                    <h3 class="text-xl font-semibold mb-3 text-indigo-600">
                        Laravel 10
                    </h3>
                    <p class="text-gray-600">
                        Framework backend stabil, rapi, dan production-ready.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow">
                    <h3 class="text-xl font-semibold mb-3 text-indigo-600">
                        Tailwind CSS 3
                    </h3>
                    <p class="text-gray-600">
                        Utility-first CSS cepat tanpa ribet file CSS custom.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow">
                    <h3 class="text-xl font-semibold mb-3 text-indigo-600">
                        Vite
                    </h3>
                    <p class="text-gray-600">
                        Build frontend super cepat dan modern.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="bg-indigo-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-4">
                Siap Bangun Aplikasi?
            </h2>
            <p class="mb-6 text-indigo-100">
                Stack ini cocok untuk project jangka panjang.
            </p>
            <a href="#"
               class="inline-block px-8 py-3 bg-white text-indigo-600 font-semibold rounded-lg shadow hover:bg-gray-100 transition">
                Mulai Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-6">
        <div class="max-w-7xl mx-auto px-6 text-center">
            © {{ date('Y') }} POS v1 — Laravel 10 + Tailwind 3
        </div>
    </footer>

</body>
</html>
