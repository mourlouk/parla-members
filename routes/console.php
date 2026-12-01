<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// For requests sent to support
Artisan::command('members:delete {email}', function () {
    $user = App\Models\User::where('email', $this->argument('email'))->first();

    if (!$user) {
        $this->error('No account with that address.');

        return 1;
    }
    if (!$this->confirm("Delete {$user->email} for good?")) {
        return 1;
    }
    App\Support\AccountDeletion::delete($user);
    $this->info('Deleted.');
})->purpose('Erase a member account');

Artisan::command('members:prune', function () {
    $unpaid = App\Models\PaymentRecord::whereNull('paid_at')->where('created_at', '<', now()->subDays(30))->delete();
    $years = max(1, (int) config('members.payment_record_years'));
    $old = App\Models\PaymentRecord::where('paid_at', '<', now()->subYears($years))->delete();
    $this->info(($unpaid + $old).' record(s) removed.');
})->purpose('Remove payment records of deleted accounts that are no longer needed');

// Needs "php artisan schedule:run" every minute on the server
Schedule::command('members:sync')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('members:prune')->daily();
// In the daytime; a failed send is tried again an hour later
Schedule::command('members:remind')->hourly()->between('9:00', '20:00')->timezone('Europe/Athens')->withoutOverlapping();
