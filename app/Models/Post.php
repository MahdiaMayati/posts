<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasImageUpload;


class Post extends Model
{
   protected $fillable=['title','comment','image'];
   use HasFactory, HasImageUpload; 

    protected static function booted()
    {
        static::deleting(function ($post) {
        $post->deleteImage('posts', $post->image); 
        });
    }
}
