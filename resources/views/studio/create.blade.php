<x-app-layout>
    <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet">

    <div class="max-w-4xl mx-auto py-16 px-6">
        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
            @csrf
            
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-gray-400">Cover Image</label>
                <input type="file" name="thumbnail" id="thumbnail" class="filepond">
            </div>

            <div class="bg-white p-12 rounded-3xl shadow-warm border border-gray-50">
                <div class="mb-8">
                    <label class="text-xs font-bold uppercase tracking-widest text-terracotta block mb-2">Category</label>
                    <input type="text" name="category" placeholder="E.g. TUTORIAL, LIFESTYLE..." 
                        class="w-full border-b border-gray-100 border-t-0 border-l-0 border-r-0 focus:ring-0 focus:border-terracotta px-0 pb-2 text-sm font-medium tracking-wide placeholder-gray-200 uppercase transition-all">
                </div>
                
                <div class="mb-10">
                    <label class="text-xs font-bold uppercase tracking-widest text-gray-400 block mb-2">Post Title</label>
                    <input type="text" name="title" placeholder="Enter a compelling title..." 
                        class="w-full border-none focus:ring-0 text-5xl font-serif font-bold text-gray-900 placeholder-gray-100 p-0 leading-tight">
                </div>

                <div>
                    <label class="text-xs font-bold uppercase tracking-widest text-gray-400 block mb-4">The Story</label>
                    <textarea name="content" rows="15" placeholder="Once upon a time..." 
                        class="w-full border-none focus:ring-0 text-xl text-gray-700 leading-relaxed placeholder-gray-100 resize-none p-0"></textarea>
                </div>
            </div>

            <div class="flex justify-between items-center pt-6">
                <a href="/" class="text-gray-400 hover:text-gray-600 font-medium transition">Cancel</a>
                <button type="submit" class="bg-terracotta text-white px-12 py-4 rounded-full font-bold shadow-xl hover:shadow-2xl hover:-translate-y-1 transition transform active:scale-95">
                    Publish to Journal
                </button>
            </div>
        </form>
    </div>

    <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
    <script src="https://unpkg.com/filepond/dist/filepond.js"></script>

    <script>
        // Registrasi plugin preview gambar
        FilePond.registerPlugin(FilePondPluginImagePreview);

        // Inisialisasi input file menjadi FilePond
        const inputElement = document.querySelector('input[id="thumbnail"]');
        const pond = FilePond.create(inputElement, {
            labelIdle: 'Drag & Drop your image or <span class="filepond--label-action">Browse</span>',
            imagePreviewHeight: 300,
            stylePanelAspectRatio: '16:9',
            imageResizeTargetWidth: 1200,
            stylePanelLayout: 'integrated',
            
            storeAsFile: true, 
    });
    </script>

    <style>
        /* Kustomisasi FilePond agar senada dengan Terracotta */
        .filepond--panel-root {
            background-color: #ffffff;
            border: 2px dashed #e5e7eb;
        }
        .filepond--label-action {
            text-decoration-color: #B3541E;
            color: #B3541E;
        }
        .filepond--drop-label {
            color: #9ca3af;
        }
    </style>
</x-app-layout>