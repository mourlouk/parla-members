<?php

namespace Tests\Feature;

use App\Models\MembershipPlan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'members.pass_secret' => 'pass-secret', 'members.communities_url' => 'https://community.test',
            'payments.shared_secret' => 'pay-secret', 'payments.proxy_base_url' => 'https://payments.test',
        ]);
        Http::fake(['community.test/*' => Http::response(['ok' => true])]);
    }

    private function plan(): MembershipPlan
    {
        return MembershipPlan::firstOrCreate(['code' => 'monthly'], ['name' => 'Monthly', 'currency' => 'EUR', 'price_cents' => 799, 'billing_months' => 1, 'is_active' => true]);
    }

    private function bought(User $user): Subscription
    {
        $subscription = Subscription::create(['user_id' => $user->id, 'membership_plan_id' => $this->plan()->id, 'status' => 'pending', 'checkout_session_id' => (string) Str::uuid()]);
        $this->sendResult($subscription, 'paid')->assertOk();

        return $subscription->fresh();
    }

    private function sendResult(Subscription $subscription, string $status)
    {
        $json = json_encode(['purpose' => 'membership', 'status' => $status, 'source_reference' => $subscription->checkout_session_id, 'amount_cents' => 799, 'currency' => 'EUR']);

        return $this->postJson('/webhooks/payments/membership', ['payload' => base64_encode($json), 'sig' => hash_hmac('sha256', $json, 'pay-secret')]);
    }

    public function test_signed_in_visitors_are_not_sent_to_a_missing_page(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/login', '/register'] as $url) {
            $this->get($url)->assertRedirect('/membership');
        }
    }

    public function test_no_page_links_to_a_page_that_does_not_exist(): void
    {
        $this->plan();
        $checked = 0;

        foreach (['/', '/login', '/register', '/support/faq', '/support/guides', '/support/contact', '/legal/terms', '/legal/privacy', '/legal/cookies'] as $url) {
            // Links to this site, whatever address it was rendered with
            $own = '/href="(?:https?:\/\/(?:localhost|members\.parla\.gr))(\/[^"#?]*)?/';
            preg_match_all($own, $this->get($url)->assertOk()->getContent(), $links);

            foreach (array_unique($links[1]) as $path) {
                $path = $path ?: '/';
                if (preg_match('/^\/(favicon|build|css)/', $path)) {
                    continue;
                }
                $status = $this->get($path)->getStatusCode();
                $this->assertContains($status, [200, 302], "$url links to $path");
                $checked++;
            }
        }
        $this->assertGreaterThan(20, $checked);
    }

    public function test_a_refund_takes_premium_back(): void
    {
        $user = User::factory()->create();
        $user->profile()->create(['birth_year' => 1990, 'gender' => 'male', 'language' => 'el']);
        $first = $this->bought($user);
        $second = $this->bought($user);
        $until = $second->ends_at;

        // The first payment is refunded: only its month goes
        $this->sendResult($first, 'failed')->assertOk();
        $this->assertSame('refunded', $first->fresh()->status);
        $this->assertTrue($user->isPremium());
        $this->assertEquals($until->copy()->subMonthsNoOverflow(1), $second->fresh()->ends_at);

        $this->sendResult($second, 'failed')->assertOk();
        $this->assertFalse($user->isPremium());
        Http::assertSent(fn ($r) => json_decode(base64_decode($r['payload']), true)['premium'] === false);

        // Sent again, or a dispute won
        $this->sendResult($second, 'failed')->assertOk();
        $this->sendResult($second, 'paid')->assertOk();
        $this->assertTrue($user->isPremium());
    }

    public function test_a_refund_of_another_charge_changes_nothing(): void
    {
        $user = User::factory()->create();
        $subscription = $this->bought($user);
        $subscription->update(['meta' => ['provider_refno' => 'A']]);
        $json = json_encode(['purpose' => 'membership', 'status' => 'failed', 'source_reference' => $subscription->checkout_session_id, 'provider_refno' => 'B']);

        $this->postJson('/webhooks/payments/membership', ['payload' => base64_encode($json), 'sig' => hash_hmac('sha256', $json, 'pay-secret')])->assertOk();

        $this->assertTrue($user->isPremium());
    }

    public function test_nothing_claims_that_premium_renews(): void
    {
        $this->plan();
        $user = User::factory()->create();
        $this->bought($user);

        foreach (['/support/faq', '/support/guides', '/membership', '/'] as $url) {
            $text = strip_tags($this->actingAs($user)->get($url)->getContent());
            $this->assertDoesNotMatchRegularExpression('/billed monthly|until you cancel|cancel anytime|cancel at any time|do not renew|end of the current month|re-activate/i', $text, $url);
        }
        $this->get('/membership')->assertSee('does not renew by itself');
    }

    public function test_a_forgotten_password_can_be_reset(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'who@example.test']);
        $user->createToken('parla-app');

        $this->get('/login')->assertSee('/forgot-password');
        $this->get('/forgot-password')->assertOk();
        $known = $this->post('/forgot-password', ['email' => 'who@example.test'])->assertSessionHas('status')->getSession()->get('status');
        // The answer does not tell whether an address has an account
        $this->assertSame($known, $this->post('/forgot-password', ['email' => 'nobody@example.test'])->getSession()->get('status'));

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use (&$token) {
            $token = $notification->token;

            return true;
        });

        $this->get("/reset-password/$token?email=who@example.test")->assertOk();
        $new = ['email' => 'who@example.test', 'password' => 'a-new-password', 'password_confirmation' => 'a-new-password'];
        $this->post('/reset-password', ['token' => 'wrong'] + $new)->assertSessionHasErrors('email');
        $this->post('/reset-password', ['token' => $token] + $new)->assertRedirect('/login');

        $this->assertTrue(Hash::check('a-new-password', $user->fresh()->password));
        $this->assertCount(0, $user->tokens()->get());
    }

    public function test_the_password_can_be_changed_and_signs_the_phone_out(): void
    {
        $user = User::factory()->create(['password' => Hash::make('the-old-password')]);
        $user->createToken('parla-app');
        $this->actingAs($user);
        $new = ['password' => 'a-new-password', 'password_confirmation' => 'a-new-password'];

        $this->post('/membership/password', ['current_password' => 'guess'] + $new)->assertSessionHasErrors('current_password');
        $this->post('/membership/password', ['current_password' => 'the-old-password'] + $new)->assertSessionHas('status');

        $this->assertTrue(Hash::check('a-new-password', $user->fresh()->password));
        $this->assertCount(0, $user->tokens()->get());
        $this->assertAuthenticatedAs($user);
    }

    public function test_coming_back_from_payment_says_what_happened(): void
    {
        $this->plan();
        $this->actingAs(User::factory()->create());

        $url = $this->post('/membership/upgrade', ['plan_id' => $this->plan()->id])->headers->get('Location');
        parse_str(parse_url($url, PHP_URL_QUERY), $query);
        $payload = json_decode(base64_decode($query['payload']), true);

        foreach (['success_return_url' => 'Thank you', 'cancel_return_url' => 'You have not been charged', 'fail_return_url' => 'did not go through'] as $key => $words) {
            $this->get($payload[$key].'&merchant_order_id=x')->assertOk()->assertSee($words);
        }
        $this->get('/membership?payment=<script>')->assertOk()->assertDontSee('<script>x', false);
    }

    public function test_a_payment_service_fault_is_explained_not_crashed(): void
    {
        config(['payments.shared_secret' => '']);
        $this->actingAs(User::factory()->create());

        $this->post('/membership/upgrade', ['plan_id' => $this->plan()->id])->assertRedirect()->assertSessionHas('error');

        auth()->logout();
        $this->post('/register', ['name' => 'N', 'email' => 'n@example.test', 'password' => 'long-enough-1', 'password_confirmation' => 'long-enough-1', 'adult' => '1', 'plan_id' => $this->plan()->id])
            ->assertRedirect('/membership')->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['email' => 'n@example.test']);
    }
}
