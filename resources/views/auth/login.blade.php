<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    
    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100 w-full sm:max-w-md mx-auto">
        
        <h2 class="text-2xl font-semibold text-purple-950 mb-6">Log In Form</h2>
        </h2>
        

        @if (session('status'))
            <div class="mb-4 text-sm text-red-500">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
           
            @csrf

            <div>
                <label for="email" class="block font-medium text-sm text-gray-500 mb-2">Email</label>
                <input id="email" 
                    class="block w-full border-gray-200 focus:border-purple-600 focus:ring-purple-600 rounded-md shadow-sm px-4 py-2.5 transition-colors text-sm" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}"
                    required 
                    autofocus 
                    autocomplete="username" />

                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-5">
                <label for="password" class="block font-medium text-sm text-gray-500 mb-2">Password</label>
                <input id="password" 
                    class="block w-full border-gray-200 focus:border-purple-600 focus:ring-purple-600 rounded-md shadow-sm px-4 py-2.5 transition-colors text-sm" 
                    type="password" 
                    name="password" 
                    required 
                    autocomplete="current-password" />

                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-8">
                <button type="submit" 
                        class="w-full flex justify-center items-center py-3 px-4 bg-purple-600 hover:bg-purple-700 text-white rounded-md text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-600">
                    Log In
                </button>
            </div>
        </form>
    </div>

</body>
</html>