<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GSupply')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-white">

    <div class="flex h-screen overflow-hidden text-gray-900">

        <aside class="w-64 border-r border-gray-100 flex flex-col bg-white shrink-0 no-print">
            <div class="p-6 pt-8 mb-2">
                <h1 class="text-xl font-bold tracking-tight text-purple-900">GSupply</h1>
            </div>

            <nav class="flex-1 px-4 space-y-2">
                <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors {{ request()->is('dashboard*') ? 'bg-purple-600 text-white shadow-sm' : 'text-gray-500 hover:bg-purple-50 hover:text-purple-700' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012-2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>

                <a href="/produk" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors {{ request()->is('produk*') ? 'bg-purple-600 text-white shadow-sm' : 'text-gray-500 hover:bg-purple-50 hover:text-purple-700' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Produk
                </a>

                <a href="/pembelian" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors {{ request()->is('pembelian*') ? 'bg-purple-600 text-white shadow-sm' : 'text-gray-500 hover:bg-purple-50 hover:text-purple-700' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Pembelian
                </a>

                @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="/user" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors {{ request()->is('user*') ? 'bg-purple-600 text-white shadow-sm' : 'text-gray-500 hover:bg-purple-50 hover:text-purple-700' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    User
                </a>
                @endif
            </nav>
        </aside>

        <main class="flex-1 flex flex-col bg-white overflow-hidden">
            
            <header class="h-20 flex items-center justify-between px-10 relative z-50">
                <div class="flex items-center gap-3 text-gray-400 w-96 px-4 py-2 rounded-lg">
                    @yield('search_bar')
                </div>

                <div class="relative" id="profile-menu-container">
                    <button id="avatar-btn" class="flex items-center gap-2 focus:outline-none p-1 rounded-full hover:bg-gray-50 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-purple-600 border-2 border-purple-100 shadow-sm flex items-center justify-center text-white font-bold text-lg">
                           {{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 1)) : 'P' }}
                        </div>
                        <svg class="w-4 h-4 text-gray-400 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <div id="dropdown-menu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-100 overflow-hidden transform transition-all origin-top-right">
                        <div class="px-4 py-3 bg-purple-50/50 border-b border-gray-50">
                            <p class="text-sm font-bold text-gray-900">{{ auth()->check() ? auth()->user()->name : 'Petugas Kasir' }}</p>
                            <p class="text-xs text-gray-500 truncate mt-0.5">{{ auth()->check() ? auth()->user()->email : 'petugas@GSupply.com' }}</p>
                            <span class="inline-block mt-2 px-2 py-1 text-[10px] font-semibold text-purple-700 bg-purple-100 rounded-md uppercase">
                                {{ auth()->check() ? auth()->user()->role : 'Cashier' }}
                            </span>
                        </div>

                        <div class="border-t border-gray-100 p-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-3 px-3 py-2.5 text-sm font-medium text-red-600 rounded-lg hover:bg-red-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <div class="px-10 py-6 flex-1 overflow-y-auto bg-[#FAFAFA]">
                @yield('content')
            </div>
        </main>

    </div>

    @stack('modals')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const avatarBtn = document.getElementById('avatar-btn');
            const dropdownMenu = document.getElementById('dropdown-menu');
            
            if(avatarBtn && dropdownMenu) {
                avatarBtn.addEventListener('click', function(event) {
                    event.stopPropagation();
                    dropdownMenu.classList.toggle('hidden');
                });

                document.addEventListener('click', function(event) {
                    if (!avatarBtn.contains(event.target) && !dropdownMenu.contains(event.target)) {
                        dropdownMenu.classList.add('hidden');
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>