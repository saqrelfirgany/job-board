<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Note: TagSeeder must run before this so tags exist to attach.
     */
    public function run(): void
    {
        // Grab every tag once so we can hand a few to each post.
        $tags = Tag::all();

        // Make 10 fake posts using PostFactory...
        Post::factory()
            ->count(10)
            ->create()
            ->each(function (Post $post) use ($tags) {
                // ...give each post 2-4 comments (tied to this post's id)...
                Comment::factory()
                    ->count(rand(2, 4))
                    ->create(['post_id' => $post->id]);

                // ...and attach 1-3 random tags. The unique rule on the
                // post_tag table stops the same tag being added twice.
                $post->tags()->attach(
                    $tags->random(rand(1, 3))->pluck('id')
                );
            });
    }
}
