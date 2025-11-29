@extends('layouts.app') 
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ __('messages.posts_page') }}</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">{{ __('messages.add_post') }}</a>
    </div>

    @forelse ($posts as $post)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ $post->title }}</h5>
                
                {{-- 💡 استخدام دالة limit_text لقص المحتوى --}}
                <p class="card-text">{{ limit_text($post->content, 20) }}</p>
                
                <p class="card-subtitle mb-2 text-muted">
                    {{-- 💡 استخدام دالة username و human_date --}}
                    {{ __('messages.author_name') }}: {{ username($post->user) }} | 
                    {{ human_date($post->created_at) }}
                </p>
                
                <a href="{{ route('posts.show', $post) }}" class="card-link">Read More</a>
            </div>
        </div>
    @empty
        <p>No posts found yet.</p>
    @endforelse
{{ $posts->links() }}
@endsection