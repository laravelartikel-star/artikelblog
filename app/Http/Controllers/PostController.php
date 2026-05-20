<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // Tampilan Halaman Utama (dengan Search & Sidebar)
    public function index(Request $request)
{
    // 1. Mulai Query (Jangan langsung get())
    $query = Post::with('user')->latest();

    // 2. Cek apakah ada orang yang lagi ngetik di kolom search
    if ($request->has('search') && $request->search != '') {
        $key = $request->search;
        
        $query->where(function($q) use ($key) {
            $q->where('title', 'like', "%{$key}%")
              ->orWhere('content', 'like', "%{$key}%")
              ->orWhere('category', 'like', "%{$key}%");
        });
    }

    // 3. Baru eksekusi get() setelah difilter
    $posts = $query->get();

    // 4. Ambil data buat sidebar (biar nggak error undefined)
    $recent_posts = Post::latest()->take(5)->get();

    return view('index', compact('posts', 'recent_posts'));
}

    // Fungsi Detail Artikel (PENTING: Agar link di sidebar/beranda bisa dibuka)
    public function show($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        $recent_posts = Post::latest()->take(5)->get(); // Kirim juga ke halaman detail
        
        return view('posts.show', compact('post', 'recent_posts'));
    }

    public function create()
    {
        return view('studio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        $filename = null;

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            $manager = new ImageManager(new Driver());
            $image = $manager->read($file);
            $image->scale(width: 1200); 
            
            if (!file_exists(storage_path('app/public/thumbnails'))) {
                mkdir(storage_path('app/public/thumbnails'), 0755, true);
            }
            
            $image->save(storage_path('app/public/thumbnails/' . $filename), quality: 70);
            $filename = 'thumbnails/' . $filename;
        }

        Post::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title), // Pastikan slug dibuat
            'content' => $request->content,
            'category' => $request->category ?? 'Insight',
            'user_id' => auth()->id(),
            'thumbnail' => $filename,
        ]);

        return redirect('/')->with('success', 'Artikel berhasil diterbitkan!');
    }

    public function dashboard()
    {
        $posts = Post::where('user_id', auth()->id())->latest()->get();
        return view('dashboard', compact('posts'));
    }

    public function edit(Post $post)
    {
        if (!auth()->user()->hasRole('admin') && auth()->id() !== $post->user_id) {
            abort(403, 'Anda tidak punya akses untuk mengedit karya orang lain.');
        }
        return view('studio.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if (!auth()->user()->hasRole('admin') && auth()->id() !== $post->user_id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        $post->title = $request->title;
        $post->slug = Str::slug($request->title);
        $post->content = $request->content;
        $post->category = $request->category;

        if ($request->hasFile('thumbnail')) {
            // Hapus foto lama
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }

            $file = $request->file('thumbnail');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            $manager = new ImageManager(new Driver());
            $image = $manager->read($file);
            $image->scale(width: 1200); 
            $image->save(storage_path('app/public/thumbnails/' . $filename), quality: 70);
            
            $post->thumbnail = 'thumbnails/' . $filename;
        }

        $post->save();
        return redirect()->route('dashboard')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroy(Post $post)
    {
        if (!auth()->user()->hasRole('admin') && auth()->id() !== $post->user_id) {
            abort(403, 'Anda tidak bisa menghapus karya orang lain.');
        }

        if ($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnail);
        }
        
        $post->delete();
        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}