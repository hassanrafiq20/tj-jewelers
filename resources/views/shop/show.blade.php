<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Image -->
            <div class="rounded-lg overflow-hidden bg-gray-800 p-4 border border-gray-700">
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-auto rounded hover:scale-105 transition duration-500">
            </div>
            
            <!-- Details -->
            <div class="flex flex-col justify-center">
                <nav class="flex mb-4" aria-label="Breadcrumb">
                  <ol class="flex items-center space-x-2 text-sm text-gray-500">
                    <li><a href="{{ route('shop.index') }}" class="hover:text-gold-400">Shop</a></li>
                    <li>/</li>
                    <li><span class="text-gray-300">{{ $product->category }}</span></li>
                  </ol>
                </nav>
                
                <h1 class="text-4xl font-serif font-bold text-white mb-2">{{ $product->name }}</h1>
                <p class="text-2xl text-gold-400 font-bold mb-6">PKR {{ number_format($product->price) }}</p>
                
                <div class="prose prose-invert mb-8 text-gray-400">
                    <p>{{ $product->description }}</p>
                </div>
                
                <div class="border-t border-b border-gray-700 py-6 mb-8 space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Weight</span>
                        <span class="text-white">{{ $product->weight_g }} grams</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Purity</span>
                        <span class="text-white">{{ $product->purity }}</span>
                    </div>
                </div>
                
                <a href="{{ route('cart.add', $product->id) }}" class="w-full bg-gold-400 text-dark-900 font-bold uppercase py-4 rounded hover:bg-gold-500 transition text-center shadow-lg shadow-gold-400/20">
                    Add to Bag
                </a>
            </div>
        </div>

        @if($related->count() > 0)
        <div class="mt-24 border-t border-gray-800 pt-12">
            <h2 class="text-2xl font-serif text-white mb-8">You May Also Like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                 @foreach($related as $r)
                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                    <a href="{{ route('shop.show', $r->slug) }}">
                        <div class="h-48 overflow-hidden">
                            <img src="{{ $r->image }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-4">
                            <h3 class="text-white font-serif">{{ $r->name }}</h3>
                            <p class="text-gold-400 text-sm font-semibold mt-1">PKR {{ number_format($r->price) }}</p>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-layout>
