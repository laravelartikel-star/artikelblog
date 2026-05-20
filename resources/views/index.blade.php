<x-guest-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-8 space-y-8">
                
                @forelse($posts as $post)
                    <article class="bg-pure-white rounded-[16px] shadow-warm overflow-hidden border border-gray-50 flex flex-col group transition-all hover:shadow-lg">
                        
                        @if($post->thumbnail)
                            <div class="w-full h-72 overflow-hidden">
                                <img src="{{ asset('storage/' . $post->thumbnail) }}" 
                                     alt="{{ $post->title }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>
                        @endif

                        <div class="p-8">
                            <div class="flex items-center space-x-2 mb-4">
                                <span class="bg-terracotta/10 text-terracotta px-3 py-1 rounded-full text-[10px] font-bold tracking-widest uppercase">
                                    {{ $post->category }}
                                </span>
                                <span class="text-gray-400 text-xs font-sans">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            
                            <h2 class="text-3xl font-serif font-bold text-gray-900 mb-4 leading-tight group-hover:text-terracotta transition-colors">
                                <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
                            </h2>
                            
                            <p class="text-gray-600 font-sans leading-relaxed mb-6">
                                {{ Str::limit($post->content, 200) }}
                            </p>
                            
                            <div class="flex items-center justify-between border-t border-gray-50 pt-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full bg-terracotta flex items-center justify-center text-sm font-bold text-white uppercase shadow-sm">
                                        {{ substr($post->user->name, 0, 1) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-gray-900">{{ $post->user->name }}</span>
                                        <span class="text-[10px] text-gray-400 uppercase tracking-tighter">Penulis Utama</span>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col items-end space-y-2">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="text-sm font-bold text-terracotta hover:underline">
                                        Baca Selengkapnya →
                                    </a>

                                    @auth
                                        @if(auth()->user()->hasRole('admin') || auth()->id() === $post->user_id)
                                            <div class="flex items-center space-x-3">
                                                <a href="{{ route('posts.edit', $post->id) }}" class="text-[9px] font-bold text-gray-400 hover:text-terracotta uppercase tracking-[0.2em] transition-colors">
                                                    [ Edit ]
                                                </a>

                                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" 
                                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus jurnal ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-[9px] font-bold text-red-400 hover:text-red-600 uppercase tracking-[0.2em] transition-colors">
                                                        [ Hapus ]
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="bg-pure-white rounded-[16px] p-24 text-center border-2 border-dashed border-gray-100">
                        <div class="mb-4 text-5xl">✍️</div>
                        <h3 class="font-serif text-2xl text-gray-900 mb-2">Jurnal Masih Kosong</h3>
                        <p class="text-gray-400 font-sans italic">Tidak menemukan artikel yang kamu cari atau jurnal memang belum ada.</p>
                    </div>
                @endforelse
            </div>

            <aside class="lg:col-span-4 space-y-10">
                
                <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-[24px] p-8 shadow-2xl border border-slate-700/50 group">
                    <div class="absolute -top-24 -right-24 w-48 h-48 bg-terracotta/20 rounded-full blur-[80px] group-hover:bg-terracotta/30 transition-all duration-700"></div>
                    <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-blue-500/10 rounded-full blur-[80px]"></div>

                    <div class="relative z-10">
                        <h3 class="text-white text-2xl font-serif font-bold mb-3 leading-tight">
                            Eksplorasi Ide <br/>Tanpa Batas.
                        </h3>
                        <p class="text-slate-400 text-sm leading-relaxed mb-8">
                            Temukan perspektif baru dari para kreator di seluruh penjuru negeri.
                        </p>

                        @auth
                            @can('write-post')
                                <div class="space-y-3">
                                    <a href="{{ route('posts.create') }}" class="flex items-center justify-center space-x-2 w-full bg-terracotta hover:bg-terracotta/90 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-terracotta/20 active:scale-[0.98]">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        <span>Mulai Menulis</span>
                                    </a>
                                </div>
                            @endcan
                        @else
                            <a href="{{ route('register') }}" class="block w-full bg-white/10 hover:bg-white/20 text-white text-center font-bold py-4 rounded-xl backdrop-blur-md border border-white/10 transition-all">
                                Gabung Komunitas
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 ml-2">Pencarian Jurnal</label>
                    <form action="/" method="GET" class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400 group-focus-within:text-terracotta transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" 
                            name="search" 
                            value="{{ request('search') }}"
                            placeholder="Cari judul atau topik..." 
                            class="block w-full pl-11 pr-4 py-4 bg-pure-white border-none rounded-2xl text-sm shadow-warm ring-1 ring-slate-100 focus:ring-2 focus:ring-terracotta/50 transition-all outline-none text-slate-600 placeholder:text-slate-400">
                        
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center opacity-0 group-focus-within:opacity-100 transition-opacity">
                            <kbd class="hidden sm:inline-block px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 bg-slate-50 border border-slate-200 rounded-md">ENTER</kbd>
                        </div>
                    </form>
                </div>
                

                <div class="bg-pure-white rounded-[16px] shadow-warm border border-gray-50 p-6 sticky top-20">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="font-bold text-gray-900 tracking-tight">Terbaru di Jurnal</h3>
                        <div class="w-8 h-[2px] bg-terracotta"></div>
                    </div>
                    
                    <div class="space-y-6">
                        @foreach($recent_posts as $recent)
                        <a href="{{ route('posts.show', $recent->slug) }}" class="flex items-start space-x-4 group cursor-pointer">
                            <div class="w-16 h-16 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden border border-gray-50">
                                @if($recent->thumbnail)
                                    <img src="{{ asset('storage/' . $recent->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-terracotta font-serif font-bold text-xl">
                                        {{ substr($recent->title, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h4 class="text-[13px] font-bold text-gray-800 leading-snug group-hover:text-terracotta transition-colors">{{ Str::limit($recent->title, 45) }}</h4>
                                <span class="text-[10px] text-gray-400 uppercase font-medium">{{ $recent->created_at->format('M d, Y') }}</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

            </aside>
        </div>
    </div>
</x-guest-layout>