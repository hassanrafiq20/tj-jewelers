<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-serif font-bold text-white mb-8 border-b border-gray-800 pb-4">Our Collection</h1>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
            <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700 hover:border-gold-500/50 transition duration-300">
                <a href="{{ route('shop.show', $product->slug) }}" class="block relative group">
                    <div class="h-64 overflow-hidden">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="p-4">
                        <h2 class="text-white font-serif text-lg mb-1 truncate">{{ $product->name }}</h2>
                        <div class="flex justify-between items-center mt-2">
                             <div class="text-gold-400 font-bold">PKR {{ number_format($product->price) }}</div>
                             <div class="text-xs text-gray-400 border border-gray-600 px-2 py-1 rounded">{{ $product->weight_g }}g</div>
                        </div>
                    </div>
                </a>
                <div class="px-4 pb-4">
                    <a href="{{ route('cart.add', $product->id) }}" class="block w-full bg-gray-700 hover:bg-gold-500 hover:text-dark-900 text-white text-center py-2 rounded transition-colors text-sm uppercase tracking-wide font-medium">Add to Cart</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-layout>
