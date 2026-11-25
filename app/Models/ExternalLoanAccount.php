<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalLoanAccount extends Model
{
    protected $fillable = ['name', 'phone', 'password'];

    protected $hidden = ['password'];
}
