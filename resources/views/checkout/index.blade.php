<x-layout>
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-serif font-bold text-white mb-2">Checkout</h1>
        <p class="text-gray-400 mb-8">Complete your order details.</p>

        <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 shadow-lg">
                <h2 class="text-xl font-medium text-gold-400 mb-6 font-serif">Contact & Shipping Info</h2>
                
                 <!-- Customer Name -->
                <div class="mb-4">
                    <label for="customer_name" class="block text-sm font-medium text-gray-300">Full Name</label>
                    <input type="text" name="customer_name" id="customer_name" required class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 sm:text-sm p-3" value="{{ $user->name ?? '' }}">
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="customer_email" class="block text-sm font-medium text-gray-300">Email Address</label>
                    <input type="email" name="customer_email" id="customer_email" required class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 sm:text-sm p-3" value="{{ $user->email ?? '' }}">
                </div>

                <!-- Phone -->
                <div class="mb-4">
                    <label for="customer_phone" class="block text-sm font-medium text-gray-300">Phone Number (Optional)</label>
                    <input type="text" name="customer_phone" id="customer_phone" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 sm:text-sm p-3">
                </div>
                
                 <!-- Address -->
                <div class="mb-4">
                    <label for="shipping_address" class="block text-sm font-medium text-gray-300">Shipping Address</label>
                    <textarea name="shipping_address" id="shipping_address" rows="3" required class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 sm:text-sm p-3"></textarea>
                </div>
            </div>

                <!-- Payment Method -->
                <div class="mt-8">
                    <h2 class="text-xl font-serif font-bold text-gold-400 mb-6 flex items-center">
                        Payment Method
                    </h2>
                    
                    <div class="space-y-4">
                        <label class="relative flex items-center p-4 bg-gray-900 border border-gray-700 rounded-lg cursor-pointer hover:border-gold-500 transition group">
                            <input type="radio" name="payment_method" value="bank_transfer" checked class="h-4 w-4 text-gold-500 focus:ring-gold-500 border-gray-700 bg-gray-800" onclick="document.getElementById('bank-details').classList.remove('hidden')">
                            <div class="ml-4">
                                <span class="block text-sm font-medium text-white">Bank Transfer</span>
                                <span class="block text-xs text-gray-400">Transfer directly to our bank account.</span>
                            </div>
                        </label>

                        <label class="relative flex items-center p-4 bg-gray-900 border border-gray-700 rounded-lg cursor-pointer hover:border-gold-500 transition group">
                            <input type="radio" name="payment_method" value="cod" class="h-4 w-4 text-gold-500 focus:ring-gold-500 border-gray-700 bg-gray-800" onclick="document.getElementById('bank-details').classList.add('hidden')">
                            <div class="ml-4">
                                <span class="block text-sm font-medium text-white">Cash on Delivery</span>
                                <span class="block text-xs text-gray-400">Pay when your order is delivered.</span>
                            </div>
                        </label>
                    </div>

                    <!-- Bank Details Info Box -->
                    <div id="bank-details" class="mt-6 p-6 bg-gold-400/5 border border-gold-400/20 rounded-xl space-y-3">
                        <h3 class="text-gold-400 font-bold text-sm uppercase tracking-wider">Bank Account Details</h3>
                        <div class="grid grid-cols-1 gap-2 text-sm">
                            <p class="text-gray-400">Bank Name: <span class="text-white">Meezan Bank</span></p>
                            <p class="text-gray-400">Account Title: <span class="text-white">TJ Jewelers</span></p>
                            <p class="text-gray-400">Account No/IBAN: <span class="text-white font-mono">PK12 MEZN 0123 4567 8901 2345</span></p>
                        </div>
                        <p class="text-xs text-gray-500 pt-2 italic">Please share payment proof after transfer.</p>
                    </div>
                </div>

                <div class="mt-10">
                    <button type="submit" class="w-full bg-gold-400 hover:bg-gold-500 text-dark-900 font-bold py-4 rounded-xl transition shadow-lg shadow-gold-400/20 uppercase tracking-widest">
                        Complete Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
