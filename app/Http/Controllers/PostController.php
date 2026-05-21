<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    function index()
    {
        // Eloquent ORM to get all posts
        $posts = Post::all();
        return view('post.index', ['posts' => $posts], ['pageTitle' => 'Blog']);
    }

    function show($id)
    {
        $post = Post::findOrFail($id);
        return view('post.show', ['post' => $post], ['pageTitle' => $post->title]);
    }

    function create()
    {
        Post::create([
            'author' => 'John Doe',
            'title' => 'My First Post',
            'body' => 'This is the content of my first post.',
            'published' => true,
        ]);

        return redirect('/blog');
    }

}
