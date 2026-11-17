<?php

namespace App\Notifications;

use App\Notifications\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemberApprovedNotification extends Notification implements ShouldQueue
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
            ->subject('SWCCU — Your Membership Has Been Approved')
            ->greeting("Dear {$notifiable->name},")
            ->line("Congratulations! Your member ID {$notifiable->member_id} has been successfully activated.")
            ->line('You can now log in to the member portal.')
            ->salutation('Regards, SWCCU');
    }

    public function toSms($notifiable)
    {
        return "SWCCU: Congratulations! Your membership ({$notifiable->member_id}) has been approved and activated.";
    }
}
