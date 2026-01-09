<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'TJ Jewelers') }} - Premium Jewelry</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: {
                            50: '#fffbf0',
                            100: '#fff4c2',
                            200: '#ffe685',
                            300: '#ffd247',
                            400: '#ffc11f',
                            500: '#f9a407',
                            600: '#dd8202',
                            700: '#b75f02',
                            800: '#944a08',
                            900: '#7a3d0b',
                        },
                        dark: {
                            900: '#0f172a',
                            800: '#1e293b',
                        }
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans: ['Lato', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Lato', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Playfair Display', serif; }
        .gold-gradient {
            background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .bg-gold-gradient {
            background: linear-gradient(135deg, #bf953f 0%, #fcf6ba 50%, #aa771c 100%);
        }

        /* Animated Background Particles */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
            background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%);
        }
        .particle {
            position: absolute;
            background: #f9a407;
            border-radius: 50%;
            opacity: 0;
            pointer-events: none;
            animation: float 15s infinite linear;
        }
        @keyframes float {
            0% { transform: translateY(100vh) translateX(0) scale(1); opacity: 0; }
            20% { opacity: 0.4; }
            80% { opacity: 0.4; }
            100% { transform: translateY(-10vh) translateX(50px) scale(0.5); opacity: 0; }
        }
    </style>
</head>
<body class="bg-dark-900 text-gray-200 antialiased min-h-screen flex flex-col">
    <!-- Background Animation Container -->
    <div class="bg-animation">
        @for($i = 0; $i < 25; $i++)
            <div class="particle" style="
                left: {{ rand(0, 100) }}%;
                width: {{ rand(2, 6) }}px;
                height: {{ rand(2, 6) }}px;
                animation-delay: {{ rand(0, 15) }}s;
                animation-duration: {{ rand(10, 25) }}s;
                background: {{ collect(['#f9a407', '#ffd247', '#bf953f'])->random() }};
            "></div>
        @endfor
    </div>

    <!-- Navigation -->
    <nav class="bg-dark-900 border-b border-gray-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-3xl font-bold font-serif tracking-wider">
                        <span class="gold-gradient">TJ Jewelers</span>
                    </a>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-300 hover:text-gold-400 px-3 py-2 text-sm font-medium uppercase tracking-wide transition">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-300 hover:text-gold-400 px-3 py-2 text-sm font-medium uppercase tracking-wide transition">About</a>
                    <a href="{{ route('contact') }}" class="text-gray-300 hover:text-gold-400 px-3 py-2 text-sm font-medium uppercase tracking-wide transition">Contact</a>
                    <a href="{{ route('shop.index') }}" class="text-gray-300 hover:text-gold-400 px-3 py-2 text-sm font-medium uppercase tracking-wide transition">Shop</a>
                    <a href="{{ route('shop.bullion') }}" class="text-gray-300 hover:text-gold-400 px-3 py-2 text-sm font-medium uppercase tracking-wide transition">Bullion</a>
                    <a href="{{ route('sell.index') }}" class="text-gray-300 hover:text-gold-400 px-3 py-2 text-sm font-medium uppercase tracking-wide transition">Sell to Us</a>
                    <a href="{{ route('gold-price') }}" class="text-gray-300 hover:text-gold-400 px-3 py-2 text-sm font-medium uppercase tracking-wide transition ring-1 ring-gold-500/20 rounded">Gold & Silver Rate</a>
                </div>
                <div class="flex items-center space-x-6">
                    <!-- User Icon -->
                    <div class="relative group py-4"> <!-- Added py-4 to parent to increase hit area vertically -->
                        <button class="text-gray-300 hover:text-gold-400 focus:outline-none flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </button>
                        <!-- Dropdown with Bridge -->
                        <div class="absolute right-0 top-full w-48 pt-2 hidden group-hover:block z-50">
                            <div class="bg-gray-800 border border-gray-700 rounded-md shadow-lg py-1">
                                @auth
                                    <div class="px-4 py-2 text-sm text-gold-400 border-b border-gray-700 font-bold">Hi, {{ Auth::user()->name }}</div>
                                    <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">Profile</a>
                                    <a href="{{ route('profile.orders.index') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">Orders</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-gray-700 hover:text-red-300">Logout</button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">Login</a>
                                    <a href="{{ route('register') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">Register</a>
                                @endauth
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('cart.index') }}" class="relative group text-gray-300 hover:text-gold-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        @if(session('cart'))
                            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">{{ count(session('cart')) }}</span>
                        @endif
                    </a>
                    <!-- Mobile menu button -->
                    <button type="button" class="md:hidden text-gray-300 hover:text-white focus:outline-none" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden md:hidden border-t border-gray-800 bg-dark-900" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800 uppercase tracking-wide">Home</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800 uppercase tracking-wide">About</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800 uppercase tracking-wide">Contact</a>
                <a href="{{ route('shop.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800 uppercase tracking-wide">Shop</a>
                <a href="{{ route('sell.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800 uppercase tracking-wide">Sell to Us</a>
                <a href="{{ route('gold-price') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gold-400 hover:text-white hover:bg-gray-800 uppercase tracking-wide bg-gray-800/50">Gold & Silver Rate</a>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-600 text-white text-center py-3 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-black border-t border-gray-800 py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-serif text-gold-400 mb-4">TJ Jewelers</h3>
                    <p class="text-gray-500 text-sm">Crafting timeless elegance since 1990. Certified gold and diamond jewelry for your precious moments.</p>
                </div>
                <div>
                    <h3 class="text-xl font-serif text-white mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-gold-400">Collections</a></li>
                        <li><a href="{{ route('gold-price') }}" class="hover:text-gold-400">Today's Rate</a></li>
                        <li><a href="#" class="hover:text-gold-400">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                     <h3 class="text-xl font-serif text-white mb-4">Contact</h3>
                     <p class="text-gray-500 text-sm">Shop 45, Liberty Market, Gulberg III</p>
                     <p class="text-gray-500 text-sm">Lahore, Pakistan - 54000</p>
                     <p class="text-gray-500 text-sm mt-2">0332 2825959</p>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-900 pt-8 text-center text-xs text-gray-600">
                &copy; {{ date('Y') }} TJ Jewelers. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
