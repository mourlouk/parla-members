<?php

namespace Tests\Feature;

use App\Models\MembershipPlan;
use App\Models\MemberProfile;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class MembersTest extends TestCase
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

    private function plan(int $months = 1): MembershipPlan
    {
        return MembershipPlan::create(['code' => "plan-$months", 'name' => "Plan $months", 'currency' => 'EUR', 'price_cents' => 799 * $months, 'billing_months' => $months, 'is_active' => true]);
    }

    private function member(bool $premium = true, bool $profile = true): User
    {
        $user = User::factory()->create();

        if ($profile) {
            $user->profile()->create(['birth_year' => now()->year - 30, 'gender' => 'female', 'language' => 'el']);
        }

        if ($premium) {
            Subscription::create(['user_id' => $user->id, 'membership_plan_id' => ($plan = MembershipPlan::first() ?? $this->plan())->id, 'status' => 'pending', 'checkout_session_id' => (string) Str::uuid()])
                ->setRelation('plan', $plan)->activate();
        }

        return $user->fresh();
    }

    private function paymentResult(Subscription $subscription, string $status = 'paid', array $overrides = [], string $secret = 'pay-secret')
    {
        $json = json_encode($overrides + [
            'purpose' => 'membership', 'status' => $status, 'source_reference' => $subscription->checkout_session_id,
            'amount_cents' => $subscription->plan->price_cents, 'currency' => 'EUR', 'provider_order_id' => 'O-1',
        ]);

        return $this->postJson('/webhooks/payments/membership', ['payload' => base64_encode($json), 'sig' => hash_hmac('sha256', $json, $secret)]);
    }

    private function pending(User $user, MembershipPlan $plan): Subscription
    {
        return Subscription::create(['user_id' => $user->id, 'membership_plan_id' => $plan->id, 'status' => 'pending', 'checkout_session_id' => (string) Str::uuid()]);
    }

    /** Sign the app in the way a member would, and return its headers. */
    private function app_(User $user): array
    {
        auth()->shouldUse('web');
        $code = $this->actingAs($user, 'web')->post('/membership/app-code')->assertSessionHas('link_code')->getSession()->get('link_code');
        auth('web')->logout();
        $token = $this->postJson('/api/app/activate', ['code' => strtolower($code)])->assertOk()->json('token');
        auth()->forgetGuards();

        return ['Authorization' => "Bearer $token"];
    }

    public function test_pages_render(): void
    {
        $this->plan();
        $this->plan(12);

        foreach (['/', '/login', '/register', '/legal/terms', '/legal/privacy', '/support/faq'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/membership')->assertRedirect('/login');
        $this->actingAs($this->member(false, false))->get('/membership')->assertOk()->assertSee('Your profile')->assertSee('Free');
        $this->actingAs($this->member())->get('/membership')->assertOk()->assertSee('Paid until');
    }

    public function test_registration_and_profile_are_for_adults(): void
    {
        $form = ['name' => 'N', 'email' => 'n@example.test', 'password' => 'long-enough-1', 'password_confirmation' => 'long-enough-1', 'skip_payment' => '1'];
        $this->post('/register', $form)->assertSessionHasErrors('adult');
        $this->post('/register', $form + ['adult' => '1'])->assertSessionHasNoErrors();

        $profile = ['gender' => 'male', 'language' => 'el'];
        $this->post('/membership/profile', $profile + ['birth_year' => now()->year - 18])->assertSessionHasErrors('birth_year');
        $this->post('/membership/app-code')->assertSessionHasErrors('birth_year');
        $this->post('/membership/profile', $profile + ['birth_year' => now()->year - 19])->assertSessionHasNoErrors();
        $this->assertSame(18, MemberProfile::first()->age);
    }

    public function test_a_payment_buys_one_period_once(): void
    {
        $user = $this->member(false);
        $monthly = $this->pending($user, $this->plan());

        $this->paymentResult($monthly, secret: 'wrong')->assertForbidden();
        $this->paymentResult($monthly, 'paid', ['amount_cents' => 1])->assertStatus(422);
        $this->assertFalse($user->isPremium());

        $this->paymentResult($monthly)->assertOk();
        $until = $monthly->fresh()->ends_at;
        $this->assertTrue($until->between(now()->addDays(27), now()->addDays(32)));

        $this->paymentResult($monthly)->assertOk();
        $this->assertEquals($until, $monthly->fresh()->ends_at);
        $this->assertSame('active', $monthly->fresh()->status);

        // Buying again adds to the time already paid
        $yearly = $this->pending($user, $this->plan(12));
        $this->paymentResult($yearly)->assertOk();
        $this->assertEquals($until->copy()->addMonthsNoOverflow(12), $yearly->fresh()->ends_at);

        $this->travel(2)->months();
        $this->assertTrue($user->isPremium());
        $this->travel(13)->months();
        $this->assertFalse($user->isPremium());
    }

    public function test_the_app_signs_in_with_a_one_time_code(): void
    {
        $user = $this->member();
        $first = $this->app_($user);
        $this->getJson('/api/app/me', $first)->assertOk()->assertJsonPath('member.premium', true)->assertJsonMissingPath('member.email');

        auth()->forgetGuards();
        $code = $user->profile->newLinkCode();
        $this->travel(16)->minutes();
        $this->postJson('/api/app/activate', ['code' => $code])->assertStatus(422);
        $code = $user->profile->newLinkCode();
        $second = ['Authorization' => 'Bearer '.$this->postJson('/api/app/activate', ['code' => $code])->assertOk()->json('token')];
        auth()->forgetGuards();
        $this->postJson('/api/app/activate', ['code' => $code])->assertStatus(422);

        // One phone at a time
        auth()->forgetGuards();
        $this->getJson('/api/app/me', $first)->assertUnauthorized();
        auth()->forgetGuards();
        $this->getJson('/api/app/me', $second)->assertOk();
        $this->postJson('/api/app/sign-out', [], $second)->assertOk();
        auth()->forgetGuards();
        $this->getJson('/api/app/me', $second)->assertUnauthorized();
    }

    public function test_adults_with_a_profile_get_a_pass_that_says_if_they_are_premium(): void
    {
        $this->postJson('/api/app/pass')->assertUnauthorized();

        $free = $this->app_($this->member(false));
        $claims = json_decode(base64_decode(strtr(explode('.', $this->postJson('/api/app/pass', [], $free)->assertOk()->json('pass'))[0], '-_', '+/')), true);
        $this->assertFalse($claims['premium']);

        auth()->forgetGuards();
        $user = $this->member();
        $headers = $this->app_($user);
        $pass = $this->postJson('/api/app/pass', [], $headers)->assertOk()->json('pass');

        [$body, $signature] = explode('.', $pass);
        $this->assertSame(hash_hmac('sha256', $body, 'pass-secret'), $signature);
        $claims = json_decode(base64_decode(strtr($body, '-_', '+/')), true);
        $this->assertSame($user->profile->member_ref, $claims['sub']);
        $this->assertSame([true, 29, 'female'], [$claims['premium'], $claims['age'], $claims['gender']]);
        $this->assertLessThanOrEqual(now()->addMinutes(15)->timestamp, $claims['exp']);
        $this->assertStringNotContainsString($user->email, json_encode($claims));

        config(['members.pass_secret' => '']);
        $this->postJson('/api/app/pass', [], $headers)->assertStatus(503);
    }

    public function test_communities_hear_when_premium_starts_and_ends(): void
    {
        $user = $this->member();
        $this->member(false);

        $this->artisan('members:sync')->assertSuccessful();
        $this->artisan('members:sync')->assertSuccessful();
        Http::assertSentCount(1);

        $this->travel(2)->months();
        $this->artisan('members:sync')->assertSuccessful();

        Http::assertSentCount(2);
        $sent = Http::recorded()->last()[0];
        $json = base64_decode($sent['payload']);
        $this->assertSame(hash_hmac('sha256', $json, 'pass-secret'), $sent['sig']);
        $this->assertFalse(json_decode($json, true)['premium']);
        $this->assertSame('expired', $user->subscriptions()->first()->status);
    }

    public function test_a_failed_message_is_sent_again(): void
    {
        $user = $this->member();
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fakeSequence()->push('', 500)->push(['ok' => true]);

        $this->artisan('members:sync');
        $this->assertFalse($user->profile->fresh()->communities_told_premium);
        $this->artisan('members:sync');
        $this->assertTrue($user->profile->fresh()->communities_told_premium);
    }
}
