<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'post';

    // fields that can be updated
    protected $fillable = [
        'author',
        'title',
        'body',
        'published',
    ];

    // fields that cannot be updated
    protected $guards = ['id'];
}
