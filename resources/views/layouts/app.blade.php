<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-warm-white">
        <div class="min-h-screen flex">
            <aside class="w-64 border-r border-gray-100 sticky top-0 h-screen p-8 flex flex-col justify-between bg-white">
                <div>
                    <a href="/">
                        <h1 class="text-2xl font-serif text-terracotta mb-12 italic tracking-tighter">Journal.</h1>
                    </a>
                    
                    <nav class="space-y-6">
                        <form action="/" method="GET" class="mb-8">
                            <div class="relative group">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari artikel..." 
                                    class="w-full bg-gray-50 border-none rounded-xl py-3 pl-10 pr-4 text-xs font-bold uppercase tracking-widest focus:ring-2 focus:ring-terracotta/20 transition-all">
                                <svg class="w-4 h-4 text-gray-300 absolute left-3 top-3 group-focus-within:text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </form>

                        <a href="/" class="block text-sm font-bold {{ request()->is('/') ? 'text-terracotta' : 'text-gray-400' }} hover:text-terracotta transition-colors uppercase tracking-widest">
                            Beranda
                        </a>

                        <a href="{{ route('dashboard') }}" class="block text-sm font-bold {{ request()->routeIs('dashboard') ? 'text-terracotta' : 'text-gray-400' }} hover:text-terracotta transition-colors uppercase tracking-widest">
                            Meja Kerja
                        </a>

                        <div class="pt-8">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-300 mb-6">Terbaru di Jurnal</p>
                            <div class="space-y-6">
                                @isset($recent_posts)
                                    @foreach($recent_posts as $recent)
                                    <a href="{{ route('posts.show', $recent->slug) }}" class="group flex items-start space-x-3">
                                        <div class="w-2 h-2 rounded-full bg-gray-100 mt-1.5 group-hover:bg-terracotta transition-colors"></div>
                                        <div>
                                            <h4 class="text-[13px] font-bold text-gray-900 leading-snug group-hover:text-terracotta transition-colors line-clamp-2">
                                                {{ $recent->title }}
                                            </h4>
                                            <span class="text-[10px] text-gray-400 uppercase tracking-tighter">{{ $recent->created_at->diffForHumans() }}</span>
                                        </div>
                                    </a>
                                    @endforeach
                                @endisset
                            </div>
                        </div>
                    </nav>

                </div>

                <div class="pt-6 border-t border-gray-100">
                    <div class="mb-4">
                        <span class="text-[10px] text-gray-300 font-black uppercase tracking-[0.2em] block mb-1">Penulis</span>
                        <span class="text-sm font-bold text-gray-900 block truncate">{{ Auth::user()->name }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 hover:text-red-500 transition-colors">
                            [ KELUAR ]
                        </button>
                    </form>
                </div>
            </aside>

            <main class="flex-1 p-12 overflow-y-auto">
                <div class="max-w-4xl mx-auto">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>