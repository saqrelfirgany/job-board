<?php

// These three imports were broken before:
//   - `PosController`  -> typo, missing the "t"
//   - `tagController`  -> wrong capital letter (PHP class names are case-sensitive here)
//   - CommentController was imported but the routes below used the long name anyway
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Api\PostApiController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API routes (v1)
|--------------------------------------------------------------------------
|
| This file is loaded and prefixed with /api/v1 by bootstrap/app.php.
| So `Route::apiResource('post', ...)` below is really:  /api/v1/post
|
| These routes CHANGE data, so they use POST and DELETE instead of GET.
| You cannot open them by typing the URL in the browser (that sends a GET) —
| use a tool like Postman, or curl:
|
|     curl -X POST http://127.0.0.1:8000/api/v1/post
|
*/

// -------------------------------------------------------------------------
// Blog
// -------------------------------------------------------------------------
Route::apiResource('post', PostApiController::class);

// -------------------------------------------------------------------------
// Comments
// -------------------------------------------------------------------------
Route::apiResource('comments', CommentController::class);

// -------------------------------------------------------------------------
// Tags
// -------------------------------------------------------------------------
Route::apiResource('tags', TagController::class);
