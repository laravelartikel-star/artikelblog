<x-guest-layout>
    <article class="max-w-3xl mx-auto py-20 px-6">
        <header class="mb-12 text-center">
            <div class="flex justify-center items-center space-x-2 mb-6">
                <span class="bg-terracotta/10 text-terracotta px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest">
                    {{ $post->category }}
                </span>
                <span class="text-gray-400 text-sm italic">&bull; {{ $post->created_at->format('M d, Y') }}</span>
            </div>
            
            <h1 class="text-5xl font-serif font-bold text-gray-900 leading-tight mb-8">
                {{ $post->title }}
            </h1>

            <div class="flex items-center justify-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-terracotta flex items-center justify-center text-white font-bold uppercase shadow-md">
                    {{ substr($post->user->name, 0, 1) }}
                </div>
                <div class="text-left">
                    <p class="text-sm font-bold text-gray-900 leading-none">{{ $post->user->name }}</p>
                    <p class="text-[10px] text-gray-400 uppercase tracking-widest">Featured Author</p>
                </div>
            </div>
        </header>

        {{-- @if($post->thumbnail)
            <div class="mb-16 relative overflow-hidden rounded-[32px] shadow-2xl bg-slate-100 group">
                <div class="absolute inset-0 scale-110 blur-2xl opacity-30 transform group-hover:scale-125 transition-transform duration-1000">
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" class="w-full h-full object-cover">
                </div>

                <div class="relative flex justify-center items-center h-[500px] w-full p-4 md:p-8">
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" 
                        alt="{{ $post->title }}"
                        class="max-w-full max-h-full object-contain drop-shadow-2xl rounded-lg">
                </div>
            </div>
        @endif --}}

        @if($post->thumbnail)
            <div class="mb-16 bg-slate-50 border border-slate-100 rounded-[32px] overflow-hidden">
                <div class="w-full h-[300px] md:h-[550px] flex items-center justify-center p-4">
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" 
                        class="max-w-full max-h-full object-contain shadow-sm rounded-sm">
                </div>
            </div>
        @endif

        <div class="prose prose-lg max-w-none font-sans text-gray-700 leading-loose">
            {!! nl2br(e($post->content)) !!}
        </div>

        <footer class="mt-20 pt-10 border-t border-gray-100 flex justify-between items-center">
            <a href="/" class="text-sm font-bold text-gray-400 hover:text-terracotta transition">
                ← Kembali ke Jurnal
            </a>
            <div class="flex items-center space-x-4">
    <span class="text-[10px] text-slate-300 uppercase tracking-[0.2em] font-bold">Bagikan Cerita</span>
    
    <div class="flex items-center space-x-3">
        <a href="https://wa.me/?text={{ urlencode($post->title . ' - ' . url()->current()) }}" 
           target="_blank" 
           class="text-slate-400 hover:text-green-500 transition-colors"
           title="Bagikan ke WhatsApp">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.588-5.946 0-6.556 5.332-11.888 11.888-11.888 3.176 0 6.161 1.237 8.404 3.48s3.481 5.229 3.481 8.406c0 6.555-5.332 11.89-11.888 11.89-2.015 0-3.991-.511-5.741-1.486l-6.241 1.707zm6.205-3.693c1.554.922 3.15 1.408 4.793 1.408 5.232 0 9.491-4.259 9.491-9.491 0-2.535-.987-4.918-2.778-6.708s-4.173-2.779-6.712-2.779c-5.233 0-9.492 4.259-9.492 9.491 0 1.734.475 3.424 1.373 4.89l-.953 3.481 3.582-.979zm10.741-6.196c-.276-.139-1.631-.805-1.885-.898-.253-.093-.438-.139-.623.139-.185.278-.716.898-.876 1.084-.16.185-.32.21-.595.071-.276-.139-1.164-.429-2.217-1.368-.82-.731-1.374-1.633-1.535-1.91-.161-.277-.017-.427.121-.565.125-.124.276-.324.414-.486.138-.162.184-.278.276-.463.092-.185.046-.347-.023-.486-.069-.139-.623-1.503-.853-2.059-.224-.544-.47-.468-.623-.476-.16-.008-.344-.01-.528-.01s-.484.069-.738.347c-.253.278-.97 1.084-.97 2.641s1.141 3.058 1.29 3.26c.15.201 2.245 3.428 5.438 4.803.759.327 1.352.522 1.815.669.762.243 1.455.209 2.004.127.612-.091 1.631-.666 1.862-1.317.23-.652.23-1.214.161-1.317-.069-.103-.253-.16-.529-.299z"/></svg>
        </a>

        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ url()->current() }}" 
           target="_blank" 
           class="text-slate-400 hover:text-slate-900 transition-colors"
           title="Bagikan ke X">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        </a>
    </div>
</div>
        </footer>
    </article>
</x-guest-layout>