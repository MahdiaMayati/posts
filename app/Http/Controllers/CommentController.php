<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;
use App\Notifications\NewCommentNotification;

class CommentController extends Controller
{ public function store(Request $request, Post $post)
    {
        $comment = $post->comments()->create([
            'user_id' => auth()->id(), 
            'content' => $request->input('content'),
        ]);

        if ($post->user_id !== auth()->id()) {
            $post->user->notify(new NewCommentNotification($comment));
        }

        return redirect()->route('posts.show', $post)->with('success', 'تم إضافة التعليق بنجاح.');
    }
}
        
    

