<x-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-serif font-bold text-white mb-8">Your Shopping Bag</h1>
        
        @if(count($cart) > 0)
            <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden border border-gray-700">
                <ul class="divide-y divide-gray-700">
                    @foreach($cart as $id => $item)
                    <li class="flex p-6">
                        <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-md border border-gray-600">
                            <img src="{{ $item['image'] }}" class="h-full w-full object-cover object-center">
                        </div>

                        <div class="ml-4 flex flex-1 flex-col">
                            <div>
                                <div class="flex justify-between text-base font-medium text-white">
                                    <h3 class="font-serif"><a href="#">{{ $item['name'] }}</a></h3>
                                    <p class="ml-4">PKR {{ number_format($item['price'] * $item['quantity']) }}</p>
                                </div>
                                <p class="mt-1 text-sm text-gray-400">Qty: {{ $item['quantity'] }}</p>
                            </div>
                            <div class="flex flex-1 items-end justify-between text-sm">
                                <a href="{{ route('cart.remove', $id) }}" class="font-medium text-red-400 hover:text-red-300">Remove</a>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
                <div class="border-t border-gray-700 p-6 bg-gray-900">
                     <div class="flex justify-between text-base font-medium text-white mb-6">
                        <p>Subtotal</p>
                        <p>PKR {{ number_format($total) }}</p>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('checkout.index') }}" class="flex items-center justify-center rounded-md border border-transparent bg-gold-400 px-6 py-3 text-base font-medium text-dark-900 shadow-sm hover:bg-gold-500">Checkout</a>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-24 bg-gray-800 rounded-lg border border-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <p class="text-gray-400 text-lg">Your bag is empty.</p>
                <a href="{{ route('shop.index') }}" class="mt-4 inline-block text-gold-400 hover:text-gold-300 font-medium">Continue Shopping &rarr;</a>
            </div>
        @endif
    </div>
</x-layout>
