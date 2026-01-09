<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-white mb-6">Get in <span class="text-gold-400">Touch</span></h1>
            <p class="max-w-2xl mx-auto text-xl text-gray-400">We are here to help you find the perfect piece.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div class="bg-gray-800 p-8 rounded-lg border border-gray-700 h-full">
                <h2 class="text-2xl font-serif text-white mb-8">Contact Information</h2>
                
                <div class="space-y-8">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-base font-medium text-white">Phone</p>
                            <p class="mt-1 text-lg text-gray-300 font-bold">0332 2825959</p>
                            <p class="text-sm text-gray-500">Mon-Sat, 11am - 9pm</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-base font-medium text-white">Showroom</p>
                            <p class="mt-1 text-gray-300">Shop 45, Liberty Market, Gulberg III</p>
                            <p class="text-gray-300">Lahore, Pakistan - 54000</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                         <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-base font-medium text-white">Email</p>
                            <p class="mt-1 text-gray-300">contact@tjjewelers.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-gray-800 p-8 rounded-lg border border-gray-700">
                <h2 class="text-2xl font-serif text-white mb-6">Send us a Message</h2>
                
                @if(session('success'))
                    <div class="bg-green-500/10 border border-green-500 text-green-500 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300">Name</label>
                        <input type="text" name="name" id="name" required class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 p-3">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300">Email</label>
                        <input type="email" name="email" id="email" required class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 p-3">
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-300">Message</label>
                        <textarea name="message" id="message" rows="4" required class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 p-3"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-gold-400 text-dark-900 font-bold uppercase py-3 rounded hover:bg-gold-500 transition">
                        Send Message
                    </button>
                    <p class="text-xs text-gray-500 text-center mt-2">*We usually respond within 24 hours.</p>
                </form>
            </div>
        </div>
    </div>
</x-layout>
