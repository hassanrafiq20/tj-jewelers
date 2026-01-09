<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - TJ Jewelers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: {
                            400: '#FBBF24',
                            500: '#F59E0B',
                            600: '#D97706',
                        },
                        dark: {
                            900: '#0F172A',
                        }
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="w-64 bg-dark-900 text-white flex-shrink-0">
            <div class="p-6 border-b border-gray-800">
                <h1 class="text-2xl font-serif font-bold text-gold-400">TJ Admin</h1>
            </div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="block py-3 px-6 hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-gold-400' : 'text-gray-400' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.orders.index') }}" class="block py-3 px-6 hover:bg-gray-800 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-800 text-gold-400' : 'text-gray-400' }}">
                    Orders
                </a>
                <a href="{{ route('admin.products.index') }}" class="block py-3 px-6 hover:bg-gray-800 {{ request()->routeIs('admin.products.*') ? 'bg-gray-800 text-gold-400' : 'text-gray-400' }}">
                    Products
                </a>
                <a href="{{ route('admin.messages.index') }}" class="block py-3 px-6 hover:bg-gray-800 {{ request()->routeIs('admin.messages.index') ? 'bg-gray-800 text-gold-400' : 'text-gray-400' }}">
                    Messages
                </a>
                <a href="{{ route('admin.sell-requests.index') }}" class="block py-3 px-6 hover:bg-gray-800 {{ request()->routeIs('admin.sell-requests.*') ? 'bg-gray-800 text-gold-400' : 'text-gray-400' }}">
                    Sell Requests
                </a>
                <a href="{{ route('home') }}" target="_blank" class="block py-3 px-6 text-gray-400 hover:bg-gray-800 mt-4 border-t border-gray-800">
                    Visit Store &rarr;
                </a>
                
                <form action="{{ route('admin.logout') }}" method="POST" class="mt-4 px-6">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Logout</button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <h1 class="text-3xl font-bold text-gray-900">
                        @yield('header')
                    </h1>
                </div>
            </header>
            <main>
                <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
