<x-guest-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between mb-10">
            <div>
                <a href="/" class="group inline-flex items-center text-sm font-bold text-gray-400 hover:text-terracotta transition-colors mb-6">
                    <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
                <h1 class="text-3xl font-serif font-bold text-gray-900">Meja Kerja</h1>
                <p class="text-gray-500 mt-1">Kelola semua karya dan ide-idemu di sini.</p>
            </div>
            <a href="{{ route('posts.create') }}" class="bg-slate-900 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-slate-800 transition-all">
                + Tulis Jurnal Baru
            </a>
        </div>

        <div class="bg-white rounded-[24px] shadow-warm border border-gray-50 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-widest text-gray-400">Artikel</th>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-widest text-gray-400">Kategori</th>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-widest text-gray-400">Tanggal</th>
                        <th class="px-8 py-5 text-xs font-bold uppercase tracking-widest text-gray-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($posts as $post)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                                    @if($post->thumbnail)
                                        <img src="{{ asset('storage/' . $post->thumbnail) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-300">🖼️</div>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('posts.show', $post->slug) }}" class="font-bold text-gray-900 hover:text-terracotta transition-colors line-clamp-1">
                                        {{ $post->title }}
                                    </a>
                                    <span class="text-xs text-gray-400 uppercase tracking-tighter">ID: #{{ $post->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-[10px] font-bold uppercase tracking-wide">
                                {{ $post->category }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-sm text-gray-500">
                            {{ $post->created_at->format('d M Y') }}
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-end space-x-4">
                                <a href="{{ route('posts.edit', $post->id) }}" class="text-xs font-bold text-gray-400 hover:text-terracotta uppercase">Edit</a>
                                
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus permanen artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-red-300 hover:text-red-500 uppercase">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-20 text-center">
                            <p class="text-gray-400 italic">Kamu belum pernah menulis jurnal. Ayo mulai sekarang!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-guest-layout>