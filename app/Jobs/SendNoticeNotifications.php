<?php

namespace App\Jobs;

use App\Models\Member;
use App\Models\Notice;
use App\Notifications\NoticePublishedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendNoticeNotifications implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Notice $notice) {}

public function handle(): void
{
    Member::active()
        ->whereNotNull('email')
        ->orWhereNotNull('phone')
        ->chunk(100, function ($members) {
            foreach ($members as $member) {
                $member->notify(new NoticePublishedNotification($this->notice));
            }
        });
}
}
