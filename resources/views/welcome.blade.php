<x-layout>
    <!-- Hero Section -->
    <!-- Hero Carousel Section -->
    <div class="relative bg-dark-900 overflow-hidden h-[600px]">
        <!-- Carousel Slides -->
        <div id="hero-carousel" class="relative h-full">
            <!-- Slide 1 -->
            <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100" data-index="0">
                <div class="absolute inset-0">
                    <img class="w-full h-full object-cover opacity-40 ken-burns" src="https://images.unsplash.com/photo-1584302179602-e4c3d3fd629d?q=80&w=2668&auto=format&fit=crop" alt="Timeless Elegance">
                </div>
                <div class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 sm:px-6 lg:px-8 text-center flex flex-col justify-center h-full">
                    <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-7xl font-serif slide-text">
                        <span class="block">Timeless Elegance</span>
                        <span class="block text-gold-400">Crafted for You</span>
                    </h1>
                    <p class="mt-6 max-w-lg mx-auto text-xl text-gray-300 text-shadow slide-text-delay">
                        Discover our exquisite collection of handcrafted gold and diamond jewelry designed to make you shine.
                    </p>
                    <div class="mt-10 max-w-sm mx-auto sm:max-w-none sm:flex sm:justify-center slide-text-delay-2">
                        <a href="{{ route('shop.index') }}" class="flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-dark-900 bg-gold-400 hover:bg-gold-500 md:py-4 md:text-lg md:px-10 transition shadow-lg shadow-gold-400/20">
                            Shop Collection
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0" data-index="1">
                <div class="absolute inset-0">
                    <img class="w-full h-full object-cover opacity-40 ken-burns" src="https://images.unsplash.com/photo-1515562141207-7a88fb0ce33e?q=80&w=2670&auto=format&fit=crop" alt="Exquisite Jewelry">
                </div>
                <div class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 sm:px-6 lg:px-8 text-center flex flex-col justify-center h-full">
                    <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-7xl font-serif slide-text">
                        <span class="block">Pure Brilliance</span>
                        <span class="block text-gold-400">Diamond Classics</span>
                    </h1>
                    <p class="mt-6 max-w-lg mx-auto text-xl text-gray-300 text-shadow slide-text-delay">
                        Elegance is the only beauty that never fades. Explore our premium diamond masterpieces.
                    </p>
                    <div class="mt-10 max-w-sm mx-auto sm:max-w-none sm:flex sm:justify-center slide-text-delay-2">
                        <a href="{{ route('shop.index') }}" class="flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-dark-900 bg-gold-400 hover:bg-gold-500 md:py-4 md:text-lg md:px-10 transition shadow-lg shadow-gold-400/20">
                            View Diamonds
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0" data-index="2">
                <div class="absolute inset-0">
                    <img class="w-full h-full object-cover opacity-40 ken-burns" src="https://images.unsplash.com/photo-1611085583191-a3b1363439cc?q=80&w=2574&auto=format&fit=crop" alt="Investment Gold">
                </div>
                <div class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 sm:px-6 lg:px-8 text-center flex flex-col justify-center h-full">
                    <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-7xl font-serif slide-text">
                        <span class="block">Secure Your Future</span>
                        <span class="block text-gold-400">Gold & Silver Bullion</span>
                    </h1>
                    <p class="mt-6 max-w-lg mx-auto text-xl text-gray-300 text-shadow slide-text-delay">
                        Invest in highly pure gold and silver bars. Your partner in secure assets.
                    </p>
                    <div class="mt-10 max-w-sm mx-auto sm:max-w-none sm:flex sm:justify-center slide-text-delay-2">
                        <a href="{{ route('shop.bullion') }}" class="flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-dark-900 bg-gold-400 hover:bg-gold-500 md:py-4 md:text-lg md:px-10 transition shadow-lg shadow-gold-400/20">
                            Invest Now
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carousel Nav -->
        <div class="absolute bottom-10 left-0 right-0 flex justify-center space-x-3 z-20">
            <button class="w-3 h-3 rounded-full bg-white/30 hover:bg-gold-400 transition" onclick="setSlide(0)"></button>
            <button class="w-3 h-3 rounded-full bg-white/30 hover:bg-gold-400 transition" onclick="setSlide(1)"></button>
            <button class="w-3 h-3 rounded-full bg-white/30 hover:bg-gold-400 transition" onclick="setSlide(2)"></button>
        </div>
    </div>

    <style>
        .carousel-slide[data-index].opacity-100 .slide-text { animation: fadeInUp 0.8s ease-out forwards; }
        .carousel-slide[data-index].opacity-100 .slide-text-delay { animation: fadeInUp 0.8s ease-out 0.2s forwards; opacity: 0; }
        .carousel-slide[data-index].opacity-100 .slide-text-delay-2 { animation: fadeInUp 0.8s ease-out 0.4s forwards; opacity: 0; }
        
        @keyframes fadeInUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .ken-burns { animation: kenburns 20s infinite alternate; }
        @keyframes kenburns {
            from { transform: scale(1); }
            to { transform: scale(1.15); }
        }
    </style>

    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.absolute.bottom-10 button');

        function setSlide(index) {
            slides[currentSlide].classList.replace('opacity-100', 'opacity-0');
            dots[currentSlide].classList.replace('bg-gold-400', 'bg-white/30');
            
            currentSlide = index;
            
            slides[currentSlide].classList.replace('opacity-0', 'opacity-100');
            dots[currentSlide].classList.replace('bg-white/30', 'bg-gold-400');
        }

        function nextSlide() {
            let next = (currentSlide + 1) % slides.length;
            setSlide(next);
        }

        setInterval(nextSlide, 6000);
        document.addEventListener('DOMContentLoaded', () => setSlide(0));
    </script>

    <!-- Featured Section -->
    <div class="bg-dark-900 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-white font-serif">Featured Masterpieces</h2>
                <p class="mt-4 text-gray-400">Hand-picked favorites from our latest collection.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($featured as $product)
                <div class="group relative bg-gray-900 rounded-lg overflow-hidden border border-gray-800 hover:border-gold-500 transition-colors duration-300">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-t-lg bg-gray-200 group-hover:opacity-75 h-64">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center">
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-white font-serif">
                            <a href="{{ route('shop.show', $product->slug) }}">
                                <span aria-hidden="true" class="absolute inset-0"></span>
                                {{ $product->name }}
                            </a>
                        </h3>
                        <p class="mt-1 text-sm text-gray-400">{{ $product->category }} • {{ $product->weight_g }}g</p>
                        <p class="mt-2 text-xl font-semibold text-gold-400">PKR {{ number_format($product->price) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            
             <div class="mt-12 text-center">
                <a href="{{ route('shop.index') }}" class="inline-block border border-gold-500 text-gold-400 hover:bg-gold-500 hover:text-dark-900 py-3 px-8 rounded-full font-medium transition duration-300">View All Products</a>
            </div>
        </div>
    </div>
</x-layout>
