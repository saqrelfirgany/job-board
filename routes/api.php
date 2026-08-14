<?php

// These three imports were broken before:
//   - `PosController`  -> typo, missing the "t"
//   - `tagController`  -> wrong capital letter (PHP class names are case-sensitive here)
//   - CommentController was imported but the routes below used the long name anyway
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API routes
|--------------------------------------------------------------------------
|
| Laravel adds the /api prefix to every route in this file automatically.
| So `Route::post('/blog')` below is really:  POST /api/blog
|
| These routes CHANGE data, so they use POST and DELETE instead of GET.
| You cannot open them by typing the URL in the browser (that sends a GET) —
| use a tool like Postman, or curl:
|
|     curl -X POST http://127.0.0.1:8000/api/blog
|
*/

// -------------------------------------------------------------------------
// Blog
// -------------------------------------------------------------------------
// Route::post('/blog', [PostController::class, 'create']);
// Route::delete('/blog/{id}', [PostController::class, 'delete']);

// // -------------------------------------------------------------------------
// // Comments
// // -------------------------------------------------------------------------
// Route::post('/comments', [CommentController::class, 'create']);

// // -------------------------------------------------------------------------
// // Tags
// // -------------------------------------------------------------------------
// Route::post('/tags', [TagController::class, 'create']);
