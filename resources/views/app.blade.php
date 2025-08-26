<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Coworking Space')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed top-0 left-0 w-full z-10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-600">CoworkSpace</h1>
            <div class="space-x-6">
                <a href="{{ url('/') }}" class="hover:text-indigo-600">Home</a>
                <a href="#" class="hover:text-indigo-600">Spaces</a>
                <a href="#" class="hover:text-indigo-600">Contact</a>
                <a href="#" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Login</a>
            </div>
        </div>
    </nav>

    <main class="pt-32">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-20 bg-gray-900 text-gray-300 text-center py-6">
        <p>&copy; 2025 CoworkSpace. All rights reserved.</p>
    </footer>

</body>
</html>
