@extends('layouts.app') 

@section('content')
    <h1>{{ __('messages.notifications') }}</h1>

    @if($unreadNotifications->count() > 0)
        <form method="POST" action="{{ route('notifications.mark_as_read') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Mark All As Read</button>
        </form>
        <p>You have {{ $unreadNotifications->count() }} unread notifications.</p>
    @endif

    @forelse ($notifications as $notification)
        <div class="card mb-2 @if(is_null($notification->read_at)) bg-light @endif">
            <div class="card-body">
                @if ($notification->type == 'App\Notifications\NewCommentNotification')
                    <p>
                        <strong>{{ $notification->data['commenter_name'] }}</strong>
                        commented on your post: 
                        <a href="{{ $notification->data['post_url'] }}">
                            "{{ $notification->data['post_title'] }}"
                        </a>
                    </p>
                    <small>{{ human_date($notification->created_at) }}</small>
                @endif
            </div>
        </div>
    @empty
        <p>No notifications found.</p>
    @endforelse

    {{ $notifications->links() }}
@endsection