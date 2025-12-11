<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'parent_id',
        'slug'
    ];

    public function parent() 
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id');
        
    }

    public function children()
    {
         return $this->hasMany(Category::class, 'parent_id', 'id');
    }

    public function posts()
    {
        return $this->hasMany(post::class,'category_id', 'id');
    }
}

