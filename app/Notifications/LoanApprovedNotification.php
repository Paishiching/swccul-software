<?php

namespace App\Notifications;

use App\Notifications\Channels\SmsChannel;
use App\Models\Loan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoanApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Loan $loan) {}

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
        ->subject('SWCCU — Your Loan Has Been Approved')
        ->greeting("Dear {$notifiable->name},")
        ->line("Your loan ({$this->loan->loan_id}) has been approved and disbursed.")
        ->line("Amount: ৳" . number_format($this->loan->principal_amount))
        ->line("Monthly Installment: ৳" . number_format($this->loan->monthly_installment))
        ->salutation('Regards, SWCCU');
}

public function toSms($notifiable)
{
    return "SWCCU: Your loan {$this->loan->loan_id} has been approved. Monthly installment ৳" . number_format($this->loan->monthly_installment) . ".";
}
}
