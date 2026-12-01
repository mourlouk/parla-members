<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        MembershipPlan::updateOrCreate(
            ['code' => 'premium_monthly'],
            [
                'name' => 'Premium Monthly',
                'description' => 'Billed month by month.',
                'currency' => 'EUR',
                'price_cents' => 799,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        MembershipPlan::updateOrCreate(
            ['code' => 'premium_yearly'],
            [
                'name' => 'Premium Yearly',
                'description' => 'Best value: a full year at once.',
                'currency' => 'EUR',
                'price_cents' => 6999,
                'is_active' => true,
                'sort_order' => 2,
                'billing_months' => 12,
            ]
        );
    }
}
