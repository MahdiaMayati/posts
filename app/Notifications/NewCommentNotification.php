<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Comment;   
use Illuminate\Support\Str;

class NewCommentNotification extends Notification
{
    use Queueable;
    protected $comment;
    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        $this->comment = $comment;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
    return ['database'];   
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }
    public function toDatabase($notifiable)
    {
        return [
            'commenter_name' => $this->comment->user->name, 
            
            'comment_text' => Str::limit($this->comment->content, 50, '...'),
            
            'post_title' => $this->comment->post->title,
           
            'post_url' => route('posts.show', $this->comment->post_id) 
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
