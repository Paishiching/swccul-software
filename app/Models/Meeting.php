<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = [
        'title',
        'description',
        'meeting_date',
        'meeting_time',
        'location',
        'status',
    ];

    protected $casts = [
        'meeting_date' => 'date',
    ];
}
