<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Post;

class Comment extends Model
{
    use HasFactory;

    protected $table = 'comment';

    // fields that can be updated
    protected $fillable = [
        'post_id',
        'author',
        'content',
    ];

    // fields that cannot be updated
    protected $guards = ['id'];


    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
