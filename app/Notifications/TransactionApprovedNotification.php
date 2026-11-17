<?php

namespace App\Notifications;

use App\Notifications\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TransactionApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $transaction;

    public function __construct($transaction)
    {
        $this->transaction = $transaction;
    }

    public function via($notifiable)
    {
        $channels = [];
        if ($notifiable->email) $channels[] = 'mail';
        if ($notifiable->phone) $channels[] = SmsChannel::class;
        return $channels;
    }

    public function toMail($notifiable)
    {
        $type = $this->transaction->type === 'deposit' ? 'Deposit' : 'Withdrawal';

        return (new MailMessage)
            ->subject('SWCCU — Your Transaction Has Been Approved')
            ->greeting("Dear {$notifiable->name},")
            ->line("Your {$type} request of ৳{$this->transaction->amount} has been successfully approved.")
            ->line("Receipt Number: {$this->transaction->receipt_number}")
            ->line("Current Balance: ৳{$this->transaction->balance_after}")
            ->salutation('Regards, SWCCU');
    }

    public function toSms($notifiable)
    {
        $type = $this->transaction->type === 'deposit' ? 'Deposit' : 'Withdrawal';
        return "SWCCU: Your {$type} of ৳{$this->transaction->amount} has been approved. Current Balance: ৳{$this->transaction->balance_after}";
    }
}
