<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        // Eloquent ORM to get all posts
        $posts = Post::cursorPaginate(5);
        return view('post.index', ['posts' => $posts], ['pageTitle' => 'Blog']);
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('post.show', ['post' => $post], ['pageTitle' => $post->title]);
    }

    public function create()
    {
        // Post::create([
        //     'author' => 'Saqr ElFirgany ' . rand(1, 100),
        //     'title' => 'My First Post ' . rand(1, 100),
        //     'body' => 'This is my first post.',
        //     'published' => true,
        // ]);

        Post::factory(100)->create();

        return redirect('/blog');
    }

    public function delete()
    {
        Post::latest()->first()?->delete();

        return redirect('/blog');
    }
}
