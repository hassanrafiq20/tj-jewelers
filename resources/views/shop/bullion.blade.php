<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-white mb-4">Investment <span class="gold-gradient">Bullion</span></h1>
            <p class="text-gray-400 max-w-2xl mx-auto italic">Secure your future with our certified 24k Gold and .999 Fine Silver bars. Timeless assets for the ultimate portfolio.</p>
        </div>
        
        <!-- Gold Bars Section -->
        <div class="mb-20">
            <div class="flex items-center mb-8">
                <h2 class="text-2xl font-serif font-bold text-gold-400 mr-4">Gold Bars</h2>
                <div class="flex-grow h-px bg-gradient-to-right from-gold-500/50 to-transparent"></div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($products->where('category', 'Gold Bar') as $product)
                <div class="group relative bg-gray-900 rounded-xl overflow-hidden shadow-2xl border border-gray-800 hover:border-gold-500/40 transition-all duration-500">
                    <div class="h-64 overflow-hidden relative">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700 opacity-80 group-hover:opacity-100">
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 to-transparent opacity-60"></div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-gold-500/90 text-dark-900 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest">{{ $product->purity }}</span>
                        </div>
                    </div>
                    <div class="p-6 relative">
                        <h3 class="text-white font-serif text-xl mb-2">{{ $product->name }}</h3>
                        <div class="flex justify-between items-baseline mb-6">
                            <div class="text-gold-400 text-2xl font-bold">PKR {{ number_format($product->price) }}</div>
                            <div class="text-sm text-gray-500 uppercase tracking-tighter">{{ $product->weight_g }} Grams</div>
                        </div>
                        <a href="{{ route('cart.add', $product->id) }}" class="block w-full py-3 bg-gold-600 hover:bg-gold-500 text-dark-900 text-center rounded-lg transition-all duration-300 font-bold uppercase tracking-wider shadow-lg shadow-gold-900/20">Invest Now</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Silver Bars Section -->
        <div>
            <div class="flex items-center mb-8">
                <h2 class="text-2xl font-serif font-bold text-gray-300 mr-4">Silver Bars</h2>
                <div class="flex-grow h-px bg-gradient-to-right from-gray-500/50 to-transparent"></div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($products->where('category', 'Silver Bar') as $product)
                <div class="group relative bg-gray-900 rounded-xl overflow-hidden shadow-2xl border border-gray-800 hover:border-gray-500/40 transition-all duration-500">
                    <div class="h-64 overflow-hidden relative">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700 opacity-80 group-hover:opacity-100 italic">
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 to-transparent opacity-60"></div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-gray-400/90 text-dark-900 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest">{{ $product->purity }}</span>
                        </div>
                    </div>
                    <div class="p-6 relative">
                        <h3 class="text-white font-serif text-xl mb-2">{{ $product->name }}</h3>
                        <div class="flex justify-between items-baseline mb-6">
                            <div class="text-gray-300 text-2xl font-bold">PKR {{ number_format($product->price) }}</div>
                            <div class="text-sm text-gray-500 uppercase tracking-tighter">{{ $product->weight_g }} Grams</div>
                        </div>
                        <a href="{{ route('cart.add', $product->id) }}" class="block w-full py-3 bg-gray-600 hover:bg-gray-500 text-white text-center rounded-lg transition-all duration-300 font-bold uppercase tracking-wider">Invest Now</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout>
