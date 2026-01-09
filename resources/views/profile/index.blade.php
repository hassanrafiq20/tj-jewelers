<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar -->
            <div class="md:w-1/4">
                <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                    <div class="text-center pb-6 border-b border-gray-700">
                        <div class="h-20 w-20 rounded-full bg-gold-400 mx-auto flex items-center justify-center text-dark-900 text-2xl font-bold font-serif mb-4">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <h3 class="text-white font-medium">{{ Auth::user()->name }}</h3>
                        <p class="text-gray-400 text-sm mt-1">Member since {{ Auth::user()->created_at->format('M Y') }}</p>
                    </div>
                    <nav class="mt-6 space-y-2">
                        <a href="{{ route('profile.index') }}" class="block px-4 py-2 bg-gold-400/10 text-gold-400 rounded transition font-medium">Overview</a>
                        <a href="{{ route('profile.orders.index') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 rounded transition">My Orders</a>
                    </nav>
                </div>
            </div>

            <!-- Content -->
            <div class="md:w-3/4">
                <h1 class="text-3xl font-serif font-bold text-white mb-6">Account Overview</h1>
                
                <div class="bg-gray-800 rounded-lg p-8 border border-gray-700">
                    <h2 class="text-xl font-serif text-white mb-4">Profile Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400">Full Name</label>
                            <p class="mt-1 text-white text-lg">{{ Auth::user()->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400">Email Address</label>
                            <p class="mt-1 text-white text-lg">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 bg-gold-400/5 rounded-lg p-8 border border-gold-500/20">
                     <h2 class="text-xl font-serif text-gold-400 mb-2">Need Help?</h2>
                     <p class="text-gray-300">If you have questions about your account or orders, please <a href="{{ route('contact') }}" class="text-white underline hover:text-gold-400">contact us</a>.</p>
                </div>
            </div>
        </div>
    </div>
</x-layout>
