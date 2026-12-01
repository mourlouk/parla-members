<?php

namespace App\Support;

use App\Models\MembershipPlan;
use Illuminate\Support\Str;

/** What premium is, said once for every page. Only what really exists belongs here. */
class Premium
{
    /** @return array<int, array{title: string, text: string}> */
    public static function benefits(): array
    {
        return array_values(array_filter([
            self::longerCalls(),
            ['title' => __(__('No advertising')), 'text' => __('The Parla app shows premium members no ads.')],
            ['title' => __(__('Premium communities')), 'text' => __('Join private communities and talk with their members.')],
        ]));
    }

    /** "longer calls, no advertising and premium communities" */
    public static function summary(): string
    {
        return Str::lower(collect(self::benefits())->pluck('title')->join(', ', __(' and ')));
    }

    private static function longerCalls(): ?array
    {
        ['free_minutes' => $free, 'extension_minutes' => $extension, 'premium_minutes' => $premium] = CallLimits::current();

        // Nothing to offer when free calls are not limited, or premium is no longer
        if (!$free || ($premium && $premium <= $free)) {
            return null;
        }

        $long = $premium ? __('Calls of up to :time', ['time' => self::minutes($premium)]) : __('Calls with no time limit');
        $freeText = $extension
            ? __('Free calls last up to :time, plus :more more if both people ask.', ['time' => self::minutes($free), 'more' => $extension])
            : __('Free calls last up to :time.', ['time' => self::minutes($free)]);

        return ['title' => __('Longer calls'), 'text' => __(':calls, for you and the person you talk with.', ['calls' => $long]).' '.$freeText];
    }

    private static function minutes(int $count): string
    {
        return trans_choice(':count minute|:count minutes', $count);
    }

    /** The monthly price from the plans on sale, or null when there is none. */
    public static function monthlyPrice(): ?string
    {
        $plan = MembershipPlan::where('is_active', true)->where('billing_months', 1)->orderBy('sort_order')->first();

        return $plan ? self::price($plan->price_cents, $plan->currency) : null;
    }

    private static function price(int $cents, string $currency): string
    {
        return ($currency === 'EUR' ? '€' : $currency.' ').number_format($cents / 100, 2);
    }
}
