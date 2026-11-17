<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    protected $fillable = [
        'phone', 'message', 'status', 'gateway_response',
        'notifiable_type', 'notifiable_id',
    ];
}
