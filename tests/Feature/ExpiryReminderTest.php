<?php

namespace Tests\Feature;

use App\Models\MembershipPlan;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\PremiumEnding;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\TestCase;

class ExpiryReminderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->freezeSecond();
        config(['members.expiry_reminder_days' => 3]);
    }

    private function buy(User $user): Subscription
    {
        $plan = MembershipPlan::firstOrCreate(['code' => 'monthly'], ['name' => 'Monthly', 'currency' => 'EUR', 'price_cents' => 799, 'billing_months' => 1, 'is_active' => true]);
        $subscription = Subscription::create(['user_id' => $user->id, 'membership_plan_id' => $plan->id, 'status' => 'pending', 'checkout_session_id' => (string) Str::uuid()]);
        $subscription->setRelation('plan', $plan)->activate();

        return $subscription->fresh();
    }

    public function test_a_member_is_told_once_shortly_before_the_end(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $subscription = $this->buy($user);

        $this->travelTo($subscription->ends_at->subDays(4));
        $this->artisan('members:remind')->expectsOutput('0 reminder(s) sent.');

        $this->travelTo($subscription->ends_at->subDays(3));
        $this->artisan('members:remind')->expectsOutput('1 reminder(s) sent.');
        $this->artisan('members:remind')->expectsOutput('0 reminder(s) sent.');

        Notification::assertSentToTimes($user, PremiumEnding::class, 1);
    }

    public function test_nobody_who_has_paid_further_ahead_or_already_ended_is_told(): void
    {
        Notification::fake();
        $stacked = User::factory()->create();
        $first = $this->buy($stacked);
        $second = $this->buy($stacked);
        $ended = User::factory()->create();
        $this->buy($ended);

        $this->travelTo($first->ends_at->subDay());
        Subscription::where('user_id', $ended->id)->update(['ends_at' => now()->subMinute()]);
        $this->artisan('members:remind')->expectsOutput('0 reminder(s) sent.');

        // The last period of the one who bought twice
        $this->travelTo($second->ends_at->subDays(2));
        $this->artisan('members:remind')->expectsOutput('1 reminder(s) sent.');
        Notification::assertSentTo($stacked, PremiumEnding::class, fn ($n) => $n->subscription->is($second));
        Notification::assertNotSentTo($ended, PremiumEnding::class);
    }

    public function test_the_email_says_when_and_how(): void
    {
        $user = User::factory()->create(['name' => 'Maria']);
        $subscription = $this->buy($user);

        $mail = (new PremiumEnding($subscription))->toMail($user);

        $this->assertSame('Your Parla Premium ends on '.$subscription->ends_at->format('j F Y'), $mail->subject);
        $text = (string) $mail->render();
        foreach (['Hello Maria', 'does not renew by itself', 'longer calls', route('membership.profile')] as $words) {
            $this->assertStringContainsString($words, $text);
        }
    }

    public function test_a_mail_failure_is_tried_again(): void
    {
        $subscription = $this->buy(User::factory()->create());
        $this->travelTo($subscription->ends_at->subDay());
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1]);

        $this->artisan('members:remind')->expectsOutput('0 reminder(s) sent.');
        $this->assertNull($subscription->fresh()->reminded_at);

        Notification::fake();
        $this->artisan('members:remind')->expectsOutput('1 reminder(s) sent.');
    }

    public function test_reminders_can_be_switched_off(): void
    {
        Notification::fake();
        config(['members.expiry_reminder_days' => 0]);
        $subscription = $this->buy(User::factory()->create());
        $this->travelTo($subscription->ends_at->subDay());

        $this->artisan('members:remind')->expectsOutput('Reminders are switched off.');
        Notification::assertNothingSent();
    }
}
