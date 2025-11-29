<h1>{{ $post->title }}</h1>

<p>{{ __('messages.author_name') }}: {{ username($post->user) }}</p>

<small>Added: {{ human_date($post->created_at) }}</small>

<p>{{ $post->content }}</p>

<h2>{{ __('messages.add_comment') }}</h2>

@foreach($post->comments as $comment)
    <p>
        <strong>{{ username($comment->user) }}</strong> commented 
        ({{ human_date($comment->created_at) }}): 
        {{ $comment->content }}
    </p>
@endforeach