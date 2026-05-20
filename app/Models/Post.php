<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // Tambahkan ini

class Post extends Model
{
    // Tambahkan 'slug' dan 'thumbnail' ke fillable
    protected $fillable = [
    'title',
    'slug',      // HARUS ADA
    'content',
    'category',
    'user_id',
    'thumbnail', // HARUS ADA
];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Fungsi otomatis membuat slug saat menyimpan title
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            $post->slug = Str::slug($post->title);
        });
    }
}