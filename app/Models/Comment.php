<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'comment',
        'post_id',
        'parent_id',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(user::class);
    }
    
     public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

     public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')->with('replies');
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
