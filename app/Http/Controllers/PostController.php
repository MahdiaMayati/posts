<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Traits\HasImageUpload;
class PostController extends Controller
{

        public function update(Request $request, Post $post)
        {
            
            if ($request->hasFile('image')) {
                $oldImageName = $post->image;
                
                $post->image = $post->uploadImage($request->file('image'), 'posts', $oldImageName);
            }
            
        }

        public function store(Request $request)
         {
                 $post = new Post();

            if ($request->hasFile('image')) {
                $post->image = $post->uploadImage($request->file('image'), 'posts', null); 
        }
            $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
            ]);

                $post = new Post();
                if ($request->hasFile('image')) {
                    $post->image = $this->uploadImage($request->file('image'), 'posts', null); 
                }
                $post->user_id = auth()->id(); 
                $post->title = $request->title;
                $post->content = $request->content;
                $post->save();
        return redirect()->route('posts.index')
                         ->with('success', __('messages.saved_successfully')); 
    
    }
    
    public function show(Post $post)
    {
        // نستخدم eager loading لجلب التعليقات والمستخدمين المرتبطين مرة واحدة
        $post->load('user', 'comments.user');
        return view('posts.show', compact('post'));
    }
    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(10); 
        return view('posts.index', compact('posts'));
    }
    public function create()
    {
        return view('posts.create');
    }






}