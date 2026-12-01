<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipPlan extends Model
{
    protected $fillable = [
        'code','name','description',
        'currency','price_cents',
        'max_chat_minutes_per_day','matching_priority',
        'is_active','sort_order','billing_months',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_cents' => 'integer',
        'max_chat_minutes_per_day' => 'integer',
        'matching_priority' => 'integer',
        'sort_order' => 'integer',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function getPriceHumanAttribute(): string
    {
        return number_format(($this->price_cents ?? 0) / 100, 2) . ' ' . $this->currency;
    }
}
