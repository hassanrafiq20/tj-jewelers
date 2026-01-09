<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TJ Jewelers</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 h-screen flex items-center justify-center">
    <div class="bg-gray-800 p-8 rounded-lg shadow-xl w-96 border border-yellow-500/20">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-serif text-white font-bold">Admin Panel</h1>
            <p class="text-gray-400 mt-2">Enter your password to continue</p>
        </div>
        
        <form method="POST" action="{{ route('admin.authenticate') }}">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" class="w-full p-3 rounded bg-gray-700 border border-gray-600 text-white focus:border-yellow-500 focus:outline-none" placeholder="••••••••" required>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 rounded transition">
                Login
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-300 text-sm">&larr; Back to Store</a>
        </div>
    </div>
</body>
</html>
