<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home', ['title' => 'Home Page']);
});
Route::get('/about', function () {
    // $about = [
    //     [
    //         'title' => 'About',
    //         'nama' => 'Muhammad Iqbal'
    //     ]
    //     ];
    return view('about', ['title' => 'About']);
});

Route::get('/posts', function () {
    // n+1 problem (eager loading)
    return view('posts', ['title' => 'Blog', 'posts' => Post::filter(request(['search', 'category', 'author']))->latest()->paginate(9)->withQueryString()]);
});

Route::get('/posts/{post:slug}', function (Post $post) {

        // $post = Post::find($slug);
        return view('post', ['title' => 'Single post', 'post' => $post]);
});

Route::get('/authors/{user:username}', function (User $user) {

        // $post = Post::find($slug);
        // Lazy eager loading
        // $posts = $user->posts->load('category', 'author');
        return view('posts', ['title' => count($user->posts) . ' Articles by ' . $user->name, 'posts' => $user->posts]);
});
Route::get('/categories/{category:slug}', function (Category $category) {

        // $post = Post::find($slug);
        // $posts = $category->posts->load('category', 'author');
        return view('posts', ['title' => 'Articles in ' . $category->name, 'posts' => $category->posts]);
});

Route::get('/contact', function () {
    // $contact = [
    //     [
    //         'title' => 'Contact',
    //     ],
    //     [
    //         'merk' => 'Faceboook',
    //         'name' => 'BelajarLaravel'
    //     ],
    //     [
    //         'merk' => 'Instagram',
    //         'name' => 'BelajarLaravel'
    //     ]
    // ];
    return view('contact', ['title' => 'Contact']);
});
