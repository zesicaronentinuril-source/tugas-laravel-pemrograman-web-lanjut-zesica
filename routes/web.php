<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;

Route::get('/', function () {
    return view('utama');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/blog', function () {
    return view('blog', [   
        'title' => 'Blog',
        'posts' => App\Models\Post::all() //mengubah blog menjadi pots agar sesuai dengan @foreach($posts as $post) pada blog.blade.php
    ]);
});

// 2. perbaikan: membungkus logika single post ke dalam route dengan parameter slug
Route::get('/blog/{slug}', function ($slug) {
    //mengambil semua data post dari model Post
    $allPosts = App\Models\Post::all();

    //mencari 1 post spesifik berdasarkan slug yang diterima sebagai parameter
    $post = Arr::first($allPosts, function ($post) use ($slug) {
        return $post['slug'] === $slug;
    });

    //jika post tidak ditemukan, maka tampilkan halaman 404
    if (!$post) {
        abort(404);
    }   
    
    return view('post', [
        'title' => 'Single Post',
        'post' => $post
    ]);
});
