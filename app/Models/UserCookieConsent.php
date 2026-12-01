<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCookieConsent extends Model
{
    protected $fillable = ['analytics', 'consented_at'];

    protected $casts = ['analytics' => 'boolean', 'consented_at' => 'datetime'];
}
