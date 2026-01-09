<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="mb-6">
            <a href="{{ route('profile.orders.index') }}" class="text-gray-400 hover:text-white transition flex items-center">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Orders
            </a>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <div class="lg:w-2/3">
                <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 mb-6">
                    <div class="flex justify-between items-center mb-6 border-b border-gray-700 pb-6">
                        <div>
                            <h1 class="text-2xl font-serif font-bold text-white">Order #{{ $order->order_number }}</h1>
                            <p class="text-gray-400 text-sm mt-1">Placed on {{ $order->created_at->format('F d, Y') }}</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-900/50 text-green-400 border border-green-500/20 capitalize">
                            {{ $order->status }}
                        </span>
                    </div>

                    <!-- Items -->
                    <ul class="divide-y divide-gray-700">
                        @foreach($order->items as $item)
                        <li class="py-4 flex gap-4">
                             <!-- Placeholder Image if no product image -->
                            <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-md border border-gray-700 bg-gray-900">
                                @if($item->product)
                                    <img src="{{ Str::startsWith($item->product->image, 'http') ? $item->product->image : asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover object-center">
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-gray-600 text-xs">Deleted</div>
                                @endif
                            </div>
                            <div class="flex flex-1 flex-col">
                                <div>
                                    <div class="flex justify-between text-base font-medium text-white">
                                        <h3>{{ $item->product ? $item->product->name : 'Product Unavailable' }}</h3>
                                        <p class="ml-4">PKR {{ number_format($item->price) }}</p>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-400">Qty {{ $item->quantity }}</p>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="lg:w-1/3">
                 <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                     <h2 class="text-lg font-medium text-white mb-4">Order Summary</h2>
                     <dl class="space-y-4">
                         <div class="flex items-center justify-between">
                             <dt class="text-sm text-gray-400">Subtotal</dt>
                             <dd class="text-sm font-medium text-white">PKR {{ number_format($order->total_amount) }}</dd>
                         </div>
                         <div class="flex items-center justify-between">
                             <dt class="text-sm text-gray-400">Shipping</dt>
                             <dd class="text-sm font-medium text-white">Free</dd>
                         </div>
                         <div class="border-t border-gray-700 pt-4 flex items-center justify-between">
                             <dt class="text-base font-bold text-white">Total</dt>
                             <dd class="text-base font-bold text-gold-400">PKR {{ number_format($order->total_amount) }}</dd>
                         </div>
                     </dl>
                 </div>

                 <div class="mt-6 bg-gray-800 rounded-lg p-6 border border-gray-700">
                     <h2 class="text-lg font-medium text-white mb-4">Shipping Details</h2>
                     <address class="not-italic text-sm text-gray-300">
                         <p class="font-bold text-white mb-1">{{ $order->customer_name }}</p>
                         <p class="whitespace-pre-wrap">{{ $order->shipping_address }}</p>
                         <p class="mt-2">{{ $order->customer_phone }}</p>
                     </address>
                 </div>
            </div>
        </div>
    </div>
</x-layout>
