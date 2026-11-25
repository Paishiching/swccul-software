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
        $type = match ($this->transaction->type) {
            'deposit' => 'Share deposit',
            'monthly_savings' => 'Savings deposit',
            'share_penalty' => 'Share penalty payment',
            'loan_penalty' => 'Loan penalty payment',
            'withdraw' => 'Withdrawal',
            default => 'Transaction',
        };

        $mail = (new MailMessage)
            ->subject('SWCCU — Your Transaction Has Been Approved')
            ->greeting("Dear {$notifiable->name},")
            ->line("Your {$type} request of ৳{$this->transaction->amount} has been successfully approved.")
            ->line("Receipt Number: {$this->transaction->receipt_number}");

        if ($this->transaction->balance_after !== null) {
            $mail->line("Current Balance: ৳{$this->transaction->balance_after}");
        }

        return $mail->salutation('Regards, SWCCU');
    }

    public function toSms($notifiable)
    {
        $type = match ($this->transaction->type) {
            'deposit' => 'Share deposit',
            'monthly_savings' => 'Savings deposit',
            'share_penalty' => 'Share penalty payment',
            'loan_penalty' => 'Loan penalty payment',
            'withdraw' => 'Withdrawal',
            default => 'Transaction',
        };
        $message = "SWCCU: Your {$type} of ৳{$this->transaction->amount} has been approved. Receipt: {$this->transaction->receipt_number}";
        if ($this->transaction->balance_after !== null) {
            $message .= " Balance: ৳{$this->transaction->balance_after}";
        }
        return $message;
    }
}
