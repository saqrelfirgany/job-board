<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;

class TagController extends Controller
{
    public function index()
    {
        // Eloquent ORM to get all tags
        $tags = Tag::all();

        return view('tag.index', ['tags' => $tags], ['pageTitle' => 'Tags']);
    }

    public function create()
    {
        Tag::create([
            'title' => 'New Tag ' . rand(1, 100),
        ]);

        return redirect('/tags');
    }

    public function testManytoMany()
    {
        // $post2 = Post::find(2);
        // $post4 = Post::find(4);

        // $post2->tags()->attach([1, 2]);
        // $post4->tags()->attach([1, 3]);

        // return response()->json([
        //     'post2_tags' => $post2->tags,
        //     'post4_tags' => $post4->tags,
        // ]);

        $tag = Tag::find(1);
        $tag->posts()->syncWithoutDetaching([4]);

        return response()->json([
            'tag' => $tag->title,
            'tag_posts' => $tag->posts,
        ]);
    }
}
