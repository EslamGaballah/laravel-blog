<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostImage extends Model
{
    protected $fillable = ['post_id','image', 'image_alt'];

    public function post()
{
    return $this->belongsTo(post::class);
}

}

