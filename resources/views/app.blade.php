<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Coin - Your Perfect Workspace')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed top-0 left-0 w-full z-50 @yield('nav-class', '')">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-600 flex items-center gap-2">
                <span class="text-3xl">🏢</span>
                <span>Coin</span>
                <span class="text-sm text-gray-500 font-normal">- كوان</span>
            </h1>
            <div class="flex items-center space-x-6">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <a href="{{ route('spaces.index') }}" class="hover:text-indigo-600">Spaces</a>

                @auth
                    <a href="{{ route('bookings.index') }}" class="hover:text-indigo-600">My Bookings</a>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">Hello, {{ auth()->user()->name }}</span>
                        <form action="{{ route('blade.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('blade.login') }}" class="hover:text-indigo-600">Login</a>
                    <a href="{{ route('blade.register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                        Sign Up
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="@yield('main-class', 'pt-32')">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-20 bg-gray-900 text-gray-300 text-center py-6">
        <p>&copy; 2025 Coin - Your Perfect Workspace. All rights reserved.</p>
        <p class="text-sm text-gray-500 mt-2">🏢 Find your place, find your productivity | لقا بلاصتك</p>
    </footer>

</body>
</html>
