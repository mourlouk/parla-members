<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Notifications\PremiumEnding;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RemindExpiring extends Command
{
    protected $signature = 'members:remind';

    protected $description = 'Email members whose premium is about to end';

    /** After this many failures in a row the mail server is taken to be down. */
    private const GIVE_UP_AFTER = 5;

    public function handle(): int
    {
        $days = (int) config('members.expiry_reminder_days');

        if ($days < 1) {
            $this->info('Reminders are switched off.');

            return self::SUCCESS;
        }

        // The end of the last period each member has paid for, when it is near
        $ending = Subscription::with('user')
            ->current()
            ->whereNull('reminded_at')
            ->where('ends_at', '<=', now()->addDays($days))
            ->whereNotExists(fn ($query) => $query->from('subscriptions as later')
                ->whereColumn('later.user_id', 'subscriptions.user_id')
                ->where('later.status', 'active')
                ->whereColumn('later.ends_at', '>', 'subscriptions.ends_at'));

        $sent = $inARow = 0;

        foreach ($ending->lazyById(200) as $subscription) {
            try {
                $subscription->user->notify(new PremiumEnding($subscription));
            } catch (\Throwable $e) {
                Log::error('Expiry reminder not sent', ['subscription' => $subscription->id, 'error' => $e->getMessage()]);
                if (++$inARow >= self::GIVE_UP_AFTER) {
                    break;
                }

                continue;
            }

            $subscription->forceFill(['reminded_at' => now()])->save();
            $sent++;
            $inARow = 0;
        }

        $this->info("$sent reminder(s) sent.");

        return self::SUCCESS;
    }
}
