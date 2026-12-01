<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Subscription extends Model
{
    /** The provider of periods a donor paid for (parla-donations). */
    public const DONATION = 'donation';

    protected $fillable = [
        'user_id','membership_plan_id',
        'status','starts_at','ends_at','canceled_at',
        'provider','provider_customer_id','provider_subscription_id','provider_order_id',
        'checkout_session_id','meta',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'canceled_at' => 'datetime',
        'reminded_at' => 'datetime',
        'meta' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function isActive(): bool
    {
        if ($this->status !== 'active') return false;
        if ($this->ends_at === null) return true;
        return $this->ends_at->isFuture();
    }

    /** Subscriptions that make their owner premium right now. */
    public function scopeCurrent($query)
    {
        return $query->where('status', 'active')->where('ends_at', '>', now());
    }

    /** A payment buys one period, added after any time already paid for. */
    public function activate(array $details = []): void
    {
        $paidUntil = static::where('user_id', $this->user_id)->current()->max('ends_at');
        $from = $paidUntil ? Carbon::parse($paidUntil) : now();

        $this->fill(array_filter($details) + [
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => $from->copy()->addMonthsNoOverflow(max(1, (int) $this->plan->billing_months)),
            'canceled_at' => null,
        ])->save();
    }

    /**
     * The payment was refunded or reversed: this period is taken back. Periods
     * bought after it were added on top, so they move earlier by its length.
     */
    public function refund(): void
    {
        if ($this->ends_at?->isFuture()) {
            $months = max(1, (int) $this->plan->billing_months);

            static::where('user_id', $this->user_id)->where('id', '!=', $this->id)
                ->where('provider', '!=', self::DONATION)
                ->current()->where('ends_at', '>', $this->ends_at)->get()
                ->each(fn (self $later) => $later->update(['ends_at' => $later->ends_at->subMonthsNoOverflow($months)]));

            $this->ends_at = now();
        }

        $this->status = 'refunded';
        $this->save();
    }
}
