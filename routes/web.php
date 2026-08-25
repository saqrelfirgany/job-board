<?php

// Import the controllers so we can write `PostController::class`
// instead of the long `App\Http\Controllers\PostController::class`.

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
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
Route::get('/', IndexController::class);
Route::get('/about', AboutController::class);
Route::get('/contact', ContactController::class);

// -------------------------------------------------------------------------
// Jobs  (note: the URL is /job, singular)
// -------------------------------------------------------------------------
Route::get('/job', [JobController::class, 'index']);

// -------------------------------------------------------------------------
// Blog
// -------------------------------------------------------------------------
Route::resource('blog', PostController::class);

// -------------------------------------------------------------------------
// Comments
// -------------------------------------------------------------------------
Route::resource('comments', CommentController::class);

// -------------------------------------------------------------------------
// Tags
// -------------------------------------------------------------------------
Route::resource('tags', TagController::class);
