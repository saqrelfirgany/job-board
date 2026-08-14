<?php

// Import the controllers so we can write `PostController::class`
// instead of the long `App\Http\Controllers\PostController::class`.
use App\Http\Controllers\CommentController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web routes
|--------------------------------------------------------------------------
|
| These are the pages you open in the browser. They are all GET routes:
| they read data and show a Blade view. Anything that CHANGES data
| (create / delete) lives in routes/api.php instead.
|
*/

// -------------------------------------------------------------------------
// Static pages
// -------------------------------------------------------------------------
Route::get('/', [IndexController::class, 'index']);
Route::get('/about', [IndexController::class, 'about']);
Route::get('/contact', [IndexController::class, 'contact']);

// -------------------------------------------------------------------------
// Jobs  (note: the URL is /job, singular)
// -------------------------------------------------------------------------
Route::get('/job', [JobController::class, 'index']);

// -------------------------------------------------------------------------
// Blog
// -------------------------------------------------------------------------
Route::resource('blog', PostController::class);
// Route::get('/blog', [PostController::class, 'index']);

// IMPORTANT: {id} matches ANY word, so /blog/anything hits this route.
// Laravel checks routes in the order they are written here, so if you ever
// add a fixed URL like /blog/create it must go ABOVE this line.
// Route::get('/blog/{id}', [PostController::class, 'show']);

// -------------------------------------------------------------------------
// Comments
// -------------------------------------------------------------------------
Route::resource('comments', CommentController::class);

// -------------------------------------------------------------------------
// Tags
// -------------------------------------------------------------------------
Route::resource('tags', TagController::class);
