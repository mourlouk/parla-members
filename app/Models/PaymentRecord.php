<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A payment of an account that has since been deleted. */
class PaymentRecord extends Model
{
    protected $fillable = ['source_reference', 'plan_code', 'amount_cents', 'currency', 'provider_order_id', 'status', 'paid_at'];

    protected $casts = ['amount_cents' => 'integer', 'paid_at' => 'datetime'];
}
