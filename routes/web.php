<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title' => 'Home Page', 'header' => 'Home Page | QieCoding']);
});

Route::get('/about', function () {
    return view('about', ['title' => 'About Page', 'name' => 'Syauqie Billah', 'header' => 'About Page | QieCoding']);
});

Route::get('/contact', function () {
    return view('contact', ['title' => 'Contact Page', 'header' => 'Contact Page | QieCoding']);
});

Route::get('/posts', function () {
    // $posts = Post::with(['author', 'category'])->latest()->get();
    $posts = Post::latest()->get();
    return view('posts', [
        'title' => 'Blog Page',
        'header' => 'Blog Page | QieCoding',
        'posts' => $posts
    ]);
});

Route::get('/posts/{post:slug}', function (Post $post) {

    // $post = Post::find($slug);
    return view('post', ['title' => 'Single Post', 'header' => 'Single Post | QieCoding', 'post' => $post]);
});

Route::get('/authors/{user:username}', function (User $user) {

    // $post = Post::find($slug);
    // $posts = $user->posts->load('category', 'author');

    return view('posts', ['title' => count($user->posts) . ' Articles by ' . $user->name, 'header' => 'Single Post | QieCoding', 'posts' => $user->posts]);
});
Route::get('/categories/{category:slug}', function (Category $category) {

    // $posts = $category->posts->load('category', 'author');
    // $post = Post::find($slug);
    return view('posts', ['title' => 'Articles in ' . $category->name, 'header' => 'Single Post | QieCoding', 'posts' => $category->posts]);
});
