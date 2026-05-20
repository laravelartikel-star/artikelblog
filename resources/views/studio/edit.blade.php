<x-guest-layout>
    <div class="max-w-4xl mx-auto py-20 px-6">
        <header class="mb-12">
            <h1 class="text-4xl font-serif font-bold text-gray-900">Perbaiki Cerita</h1>
            <p class="text-gray-500 italic">"Selalu ada ruang untuk penyempurnaan."</p>
        </header>

        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-gray-400">Judul Jurnal</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" 
                       class="w-full border-0 border-b-2 border-gray-100 focus:ring-0 focus:border-terracotta text-3xl font-serif px-0 transition-colors">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-gray-400">Kategori</label>
                <select name="category" class="w-full border-gray-100 rounded-xl focus:ring-terracotta focus:border-terracotta">
                    <option value="Insight" {{ $post->category == 'Insight' ? 'selected' : '' }}>Insight</option>
                    <option value="Karya" {{ $post->category == 'Karya' ? 'selected' : '' }}>Karya</option>
                    <option value="Daily" {{ $post->category == 'Daily' ? 'selected' : '' }}>Daily</option>
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-gray-400">Gambar Sampul (Biarkan kosong jika tidak ingin ganti)</label>
                @if($post->thumbnail)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" class="w-40 h-24 object-cover rounded-lg shadow-sm border">
                    </div>
                @endif
                <input type="file" name="thumbnail" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-gray-400">Isi Cerita</label>
                <textarea name="content" rows="12" 
                          class="w-full border-gray-100 rounded-[20px] focus:ring-terracotta focus:border-terracotta p-6 leading-loose text-lg">{{ old('content', $post->content) }}</textarea>
            </div>

            <div class="flex items-center justify-between pt-6">
                <a href="/" class="text-gray-400 text-sm font-bold">Batal</a>
                <button type="submit" class="bg-terracotta text-white px-10 py-4 rounded-full font-bold shadow-lg hover:bg-opacity-90 transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>