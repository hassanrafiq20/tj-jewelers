<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Hero Section -->
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-white mb-6">Our Legacy of <span class="text-gold-400">Brilliance</span></h1>
            <p class="max-w-2xl mx-auto text-xl text-gray-400">Crafting timeless stories in gold and diamond since 1990.</p>
        </div>

        <!-- Story Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-24">
            <div class="relative">
                <div class="absolute -inset-4 bg-gold-500/20 rounded-lg blur-lg"></div>
                <img src="https://images.unsplash.com/photo-1617038224558-28309c991ce3?q=80&w=2670&auto=format&fit=crop" alt="Jewelry Crafting" class="relative rounded-lg shadow-2xl border border-gray-800">
            </div>
            <div class="space-y-6">
                <h2 class="text-3xl font-serif text-white">A Tradition of Trust</h2>
                <p class="text-gray-400 leading-relaxed text-lg">
                    At <strong class="text-gold-400">TJ Jewelers</strong>, we believe that jewelry is more than just an accessory—it's a cherished memory, a symbol of love, and an heirloom passed down through generations.
                </p>
                <p class="text-gray-400 leading-relaxed text-lg">
                    Founded in the heart of Lahore, our journey began with a simple promise: to offer the purest gold and the most exquisite craftsmanship to our patrons. Over three decades later, that promise remains the cornerstone of our identity.
                </p>
                <div class="pt-4">
                    <div class="flex items-center space-x-4">
                        <div class="text-center px-6 py-4 bg-gray-800 rounded border border-gray-700">
                            <span class="block text-3xl font-bold text-gold-400">30+</span>
                            <span class="text-sm text-gray-500 uppercase tracking-widest">Years</span>
                        </div>
                        <div class="text-center px-6 py-4 bg-gray-800 rounded border border-gray-700">
                            <span class="block text-3xl font-bold text-gold-400">50k+</span>
                            <span class="text-sm text-gray-500 uppercase tracking-widest">Customers</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <div class="bg-gray-800 p-8 rounded-lg border border-gray-700 hover:border-gold-500 transition duration-300">
                <div class="w-12 h-12 bg-gold-500/10 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-serif text-white mb-3">Certified Purity</h3>
                <p class="text-gray-400">Every piece we sell comes with a guarantee of authenticity. We deal strictly in hallmarked gold and certified gem stones.</p>
            </div>
            <div class="bg-gray-800 p-8 rounded-lg border border-gray-700 hover:border-gold-500 transition duration-300">
                <div class="w-12 h-12 bg-gold-500/10 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-serif text-white mb-3">Timeless Design</h3>
                <p class="text-gray-400">From traditional bridal sets to contemporary office wear, our designs blend modern aesthetics with classical elegance.</p>
            </div>
            <div class="bg-gray-800 p-8 rounded-lg border border-gray-700 hover:border-gold-500 transition duration-300">
                <div class="w-12 h-12 bg-gold-500/10 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-serif text-white mb-3">Specific Customer Care</h3>
                <p class="text-gray-400">We believe in building relationships. Our after-sales support includes polishing, resizing, and buy-back guarantees.</p>
            </div>
        </div>

        <div class="text-center border-t border-gray-800 pt-16">
            <h2 class="text-2xl font-serif text-white mb-6">Visit Our Showroom</h2>
            <p class="text-gray-400 mb-8">Experience the brilliance in person.</p>
            <a href="{{ route('shop.index') }}" class="inline-block bg-transparent border border-gold-400 text-gold-400 px-8 py-3 rounded-md uppercase tracking-wider font-semibold hover:bg-gold-400 hover:text-dark-900 transition duration-300">Browse Online</a>
        </div>
    </div>
</x-layout>
