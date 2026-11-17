<?php

namespace App\Notifications;

use App\Notifications\Channels\SmsChannel;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoanInstallmentPaidNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Transaction $transaction) {}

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
        ->subject('SWCCU — Installment Payment Successful')
        ->greeting("Dear {$notifiable->name},")
        ->line("Your installment payment of ৳" . number_format($this->transaction->amount) . " has been successfully received.")
        ->line("Receipt Number: {$this->transaction->receipt_number}")
        ->salutation('Regards, SWCCU');
}

public function toSms($notifiable)
{
    return "SWCCU: Your installment payment of ৳" . number_format($this->transaction->amount) . " has been received. Receipt: {$this->transaction->receipt_number}";
}
}
