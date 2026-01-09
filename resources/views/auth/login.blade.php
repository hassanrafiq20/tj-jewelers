<x-layout>
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-serif font-bold text-white">Welcome Back</h1>
            <p class="text-gray-400 mt-2">Sign in to access your account</p>
        </div>

        <div class="bg-gray-800 p-8 rounded-lg border border-gray-700 shadow-xl">
            <form method="POST" action="{{ route('login.post') }}" class="space-y-6">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300">Email Address</label>
                    <input type="email" name="email" id="email" required class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 p-3" value="{{ old('email') }}">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                    <input type="password" name="password" id="password" required class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 p-3">
                </div>

                <button type="submit" class="w-full bg-gold-400 text-dark-900 font-bold uppercase py-3 rounded hover:bg-gold-500 transition">
                    Sign In
                </button>
            </form>

            <div class="mt-6 text-center text-sm">
                <p class="text-gray-400">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="text-gold-400 hover:text-gold-300 font-medium">Create one</a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
