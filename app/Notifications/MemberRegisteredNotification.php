<?php

namespace App\Notifications;

use App\Notifications\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemberRegisteredNotification extends Notification implements ShouldQueue
{
    use Queueable;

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
            ->subject('SWCCU — Registration Completed')
            ->greeting("Dear {$notifiable->name},")
            ->line("Your member ID: {$notifiable->member_id}")
            ->line('Your registration has been successfully submitted and is pending verification.')
            ->line('You will be notified again once the admin approves it.')
            ->salutation('Regards, SWCCU');
    }

    public function toSms($notifiable)
    {
        return "SWCCU: Your member ID is {$notifiable->member_id}. Your registration is pending verification.";
    }
}
