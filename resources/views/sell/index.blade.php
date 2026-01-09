<x-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-serif font-bold text-white mb-4">Sell Your <span class="gold-gradient">Gold & Silver</span></h1>
            <p class="text-gray-400 max-w-2xl mx-auto">Get the best market rates for your jewelry and bullion. Fill out the form below and our experts will get back to you with a valuation.</p>
        </div>

        @if(session('success'))
            <div class="mb-8 bg-green-900/30 border border-green-500/50 text-green-400 p-4 rounded-lg text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-gray-800 rounded-2xl shadow-2xl border border-gray-700 overflow-hidden">
            <form action="{{ route('sell.store') }}" method="POST" class="p-8 space-y-8">
                @csrf
                
                <!-- Contact Information -->
                <div>
                    <h2 class="text-xl font-serif font-bold text-gold-400 mb-6 flex items-center">
                        <span class="bg-gold-400/10 p-2 rounded-lg mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                        Contact Information
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', $user->name ?? '') }}" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-gold-500 focus:ring-1 focus:ring-gold-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', $user->email ?? '') }}" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-gold-500 focus:ring-1 focus:ring-gold-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="e.g. 03xx xxxxxxx" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-gold-500 focus:ring-1 focus:ring-gold-500 outline-none transition">
                        </div>
                    </div>
                </div>

                <hr class="border-gray-700">

                <!-- Item Specifications -->
                <div>
                    <h2 class="text-xl font-serif font-bold text-gold-400 mb-6 flex items-center">
                        <span class="bg-gold-400/10 p-2 rounded-lg mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </span>
                        Item Specifications
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Metal Type</label>
                            <select name="metal_type" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-gold-500 focus:ring-1 focus:ring-gold-500 outline-none transition">
                                <option value="Gold">Gold</option>
                                <option value="Silver">Silver</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Item Type</label>
                            <select name="item_type" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-gold-500 focus:ring-1 focus:ring-gold-500 outline-none transition">
                                <option value="Ring">Ring</option>
                                <option value="Necklace">Necklace</option>
                                <option value="Bangle">Bangle</option>
                                <option value="Earrings">Earrings</option>
                                <option value="Pendant">Pendant</option>
                                <option value="Bar">Bar/Bullion</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Weight (Grams)</label>
                            <input type="number" step="0.01" name="weight_g" value="{{ old('weight_g') }}" required placeholder="e.g. 11.66" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-gold-500 focus:ring-1 focus:ring-gold-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Purity / Karat</label>
                            <input type="text" name="purity" value="{{ old('purity') }}" required placeholder="e.g. 21k, 22k, 24k" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-gold-500 focus:ring-1 focus:ring-gold-500 outline-none transition">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Item Description & Additional Details</label>
                    <textarea name="description" rows="4" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-gold-500 focus:ring-1 focus:ring-gold-500 outline-none transition" placeholder="Tell us more about the condition, brand, or any certificate it has..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Reference Image URL (Optional)</label>
                    <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://..." class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-gold-500 focus:ring-1 focus:ring-gold-500 outline-none transition">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-gold-400 hover:bg-gold-500 text-dark-900 font-bold py-4 rounded-xl transition shadow-lg shadow-gold-400/20 uppercase tracking-widest">Submit Valuation Request</button>
                </div>
            </form>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gray-800/50 p-6 rounded-xl border border-gray-700 flex items-start">
                <div class="bg-gold-400/10 p-3 rounded-lg mr-4 text-gold-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-white font-bold mb-1">Best Rates</h3>
                    <p class="text-gray-400 text-sm">We offer competitive market prices based on current gold/silver rates.</p>
                </div>
            </div>
            <div class="bg-gray-800/50 p-6 rounded-xl border border-gray-700 flex items-start">
                <div class="bg-gold-400/10 p-3 rounded-lg mr-4 text-gold-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-white font-bold mb-1">Fast Response</h3>
                    <p class="text-gray-400 text-sm">Our experts usually respond within 24 hours with an initial valuation.</p>
                </div>
            </div>
            <div class="bg-gray-800/50 p-6 rounded-xl border border-gray-700 flex items-start">
                <div class="bg-gold-400/10 p-3 rounded-lg mr-4 text-gold-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-white font-bold mb-1">Secure Payments</h3>
                    <p class="text-gray-400 text-sm">Instant cash or bank transfer once your item is verified.</p>
                </div>
            </div>
        </div>
    </div>
</x-layout>
