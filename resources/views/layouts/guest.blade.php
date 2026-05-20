<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans text-gray-900 antialiased bg-warm-white">
        <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <div class="flex-shrink-0 w-1/4">
                    <a href="/" class="text-2xl font-serif font-bold text-gray-900 tracking-tighter">
                        Jurnal<span class="text-terracotta">Kreatif.</span>
                    </a>
                </div>

                <div class="flex-1 max-w-md mx-auto">
                    <form action="/" method="GET" class="relative group">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari inspirasi di sini..." 
                            class="w-full bg-gray-50 border-none rounded-2xl py-2.5 pl-11 pr-4 text-sm focus:ring-2 focus:ring-terracotta/20 transition-all placeholder-gray-400">
                        <div class="absolute left-4 top-3 text-gray-300 group-focus-within:text-terracotta transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </form>
                </div>

                <div class="flex items-center justify-end space-x-6 w-1/4">
                    @auth
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-bold text-gray-900 leading-none">{{ auth()->user()->name }}</p>
                            <p class="text-[9px] text-terracotta font-black mt-1 uppercase">{{ auth()->user()->roles->first()->name }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button type="submit" class="text-gray-300 hover:text-red-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg></button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-900">Login</a>
                        <a href="{{ route('register') }}" class="bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-bold">Register</a>
                    @endauth
                </div>

            </div>
        </div>
    </nav>
    <main class="py-12">
        {{ $slot }}
    </main>
</body>
</html>
