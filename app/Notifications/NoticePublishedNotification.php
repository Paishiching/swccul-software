<?php

namespace App\Notifications;

use App\Notifications\Channels\SmsChannel;
use App\Models\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NoticePublishedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Notice $notice) {}

public function via($notifiable)
{
    $channels = [];
    if ($notifiable->email) $channels[] = 'mail';
    if ($notifiable->phone) $channels[] = SmsChannel::class;
    return $channels;
}

public function toMail($notifiable)
{
    return (new MailMessage)
        ->subject('SWCCU — New Notice: ' . $this->notice->title)
        ->greeting("Dear {$notifiable->name},")
        ->line($this->notice->title_bn ?: $this->notice->title)
        ->line(str($this->notice->body_bn ?: $this->notice->body)->limit(200))
        ->salutation('Regards, SWCCU');
}

public function toSms($notifiable)
{
    $title = $this->notice->title_bn ?: $this->notice->title;
    return "SWCCU Notice: " . str($title)->limit(100);
}
}
