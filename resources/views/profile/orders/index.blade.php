<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar -->
            <div class="md:w-1/4">
                <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                    <div class="text-center pb-6 border-b border-gray-700">
                         <div class="h-20 w-20 rounded-full bg-gray-700 mx-auto flex items-center justify-center text-gray-400 text-2xl font-bold font-serif mb-4 shadow-inner">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <h3 class="text-white font-medium">{{ Auth::user()->name }}</h3>
                        <p class="text-gray-400 text-sm mt-1">Member since {{ Auth::user()->created_at->format('M Y') }}</p>
                    </div>
                    <nav class="mt-6 space-y-2">
                        <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 rounded transition">Overview</a>
                        <a href="{{ route('profile.orders.index') }}" class="block px-4 py-2 bg-gold-400/10 text-gold-400 rounded transition font-medium">My Orders</a>
                    </nav>
                </div>
            </div>

            <!-- Content -->
            <div class="md:w-3/4">
                <h1 class="text-3xl font-serif font-bold text-white mb-6">Order History</h1>
                
                @if($orders->isEmpty())
                    <div class="bg-gray-800 rounded-lg p-16 border border-gray-700 text-center">
                        <svg class="h-16 w-16 text-gray-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <h2 class="text-xl font-medium text-white mb-2">No orders yet</h2>
                        <p class="text-gray-400 mb-6">Start shopping to fill your jewelry box.</p>
                        <a href="{{ route('shop.index') }}" class="inline-block bg-gold-400 text-dark-900 px-6 py-3 rounded font-bold uppercase hover:bg-gold-500 transition">Start Shopping</a>
                    </div>
                @else
                    <div class="bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
                        <div class="divide-y divide-gray-700">
                            @foreach($orders as $order)
                                <div class="p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <p class="text-sm text-gray-400">Order <span class="text-white font-mono">#{{ $order->order_number }}</span></p>
                                            <p class="text-xs text-gray-500">{{ $order->created_at->format('F d, Y') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-lg font-bold text-gold-400">PKR {{ number_format($order->total_amount) }}</p>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900/50 text-green-400 border border-green-500/20 capitalize">
                                                {{ $order->status }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex justify-end">
                                        <a href="{{ route('profile.orders.show', $order) }}" class="text-sm text-gray-300 hover:text-white underline">View Details &rarr;</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layout>
