<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    public function index()
    {
        // Eloquent ORM to get all comments
        $comments = Comment::all();

        return view('comment.index', ['comments' => $comments], ['pageTitle' => 'Comments']);
    }

    public function create()
    {
        // $post = Post::latest()->first();

        // if (! $post) {
        //     return redirect('/blog');
        // }

        // Comment::create([
        //     'author' => 'John Doe',
        //     'content' => 'This is my second comment.',
        //     'post_id' => $post->id,
        // ]);
        Comment::factory(5)->create();

        return redirect('/comments');
    }
}
