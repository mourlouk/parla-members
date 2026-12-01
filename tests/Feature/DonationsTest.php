<?php

namespace Tests\Feature;

use App\Models\MembershipPlan;
use App\Models\PaymentRecord;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\PlaceReady;
use App\Notifications\PremiumEnding;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\TestCase;

class DonationsTest extends TestCase
{
    use RefreshDatabase;

    private array $answer = ['seat' => null];

    private int $status = 200;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'members.pass_secret' => 'pass-secret', 'members.communities_url' => 'https://community.test',
            'members.donations_secret' => 'gift-secret', 'members.donations_url' => 'https://donations.test',
            'payments.shared_secret' => 'pay-secret',
        ]);
        Http::fake([
            'community.test/*' => Http::response(['ok' => true]),
            'donations.test/*' => fn () => Http::response($this->answer, $this->status),
        ]);
        Notification::fake();
    }

    private function plan(): MembershipPlan
    {
        return MembershipPlan::firstOrCreate(['code' => 'monthly'], ['name' => 'Monthly', 'currency' => 'EUR', 'price_cents' => 799, 'billing_months' => 1, 'is_active' => true]);
    }

    private function member(?int $born = 1990): User
    {
        $this->plan();
        $user = User::factory()->create(['password' => Hash::make('the-password')]);
        $user->profile()->create(['birth_year' => $born, 'gender' => 'female', 'language' => 'el']);

        return $user->fresh();
    }

    private function tell(array $data, string $secret = 'gift-secret')
    {
        $json = json_encode($data + ['to' => 'members', 'sent_at' => now()->timestamp, 'purpose' => 'grant']);

        return $this->post('/webhooks/donations', ['payload' => base64_encode($json), 'sig' => hash_hmac('sha256', $json, $secret)]);
    }

    private function grant(User $user, array $data = [])
    {
        return $this->tell($data + [
            'grant' => (string) Str::uuid(), 'member_ref' => $user->profile->member_ref, 'community' => 'Night owls', 'first' => true,
            'from' => now()->timestamp, 'until' => now()->addMonthNoOverflow()->timestamp,
        ]);
    }

    private function sent(string $purpose): array
    {
        return Http::recorded(fn ($request) => str_contains($request->url(), 'donations.test'))
            ->map(function ($pair) {
                parse_str($pair[0]->body(), $form);
                $json = base64_decode($form['payload']);
                $this->assertSame(hash_hmac('sha256', $json, 'gift-secret'), $form['sig']);

                return json_decode($json, true);
            })->where('purpose', $purpose)->values()->all();
    }

    public function test_only_genuine_fresh_messages_for_us_count(): void
    {
        $user = $this->member();
        $good = ['grant' => 'g1', 'member_ref' => $user->profile->member_ref, 'from' => now()->timestamp, 'until' => now()->addMonth()->timestamp];

        $this->tell($good, 'guess')->assertForbidden();
        $this->tell($good + ['to' => 'communities'])->assertForbidden();
        $this->tell($good + ['sent_at' => now()->subMinutes(11)->timestamp])->assertForbidden();
        $this->tell(['purpose' => 'other'] + $good)->assertForbidden();
        $this->tell(['until' => now()->addYear()->timestamp] + $good)->assertStatus(422);
        $this->tell(['grant' => ''] + $good)->assertStatus(422);

        config(['members.donations_secret' => '']);
        $this->tell($good, '')->assertForbidden();

        $this->assertFalse($user->isPremium());
    }

    public function test_a_grant_makes_premium_once(): void
    {
        $user = $this->member();
        $until = now()->addMonthNoOverflow();

        $this->grant($user, ['grant' => 'g1'])->assertOk()->assertJson(['given' => true]);
        $this->grant($user, ['grant' => 'g1'])->assertOk()->assertJson(['given' => true]);

        $this->assertTrue($user->isPremium());
        $this->assertSame(1, $user->subscriptions()->count());
        $this->assertEqualsWithDelta($until->timestamp, $user->currentSubscription()->ends_at->timestamp, 5);
        $this->assertTrue((bool) $user->profile->fresh()->communities_told_premium);
        Notification::assertSentToTimes($user, PlaceReady::class, 1);
        $this->assertStringContainsString('Night owls', (new PlaceReady('Night owls', $until))->toMail($user)->render());

        // The next month, before this one ends
        $this->grant($user, ['grant' => 'g2', 'first' => false, 'from' => $until->timestamp, 'until' => $until->copy()->addMonthNoOverflow()->timestamp])->assertJson(['given' => true]);
        $this->assertEqualsWithDelta($until->copy()->addMonthNoOverflow()->timestamp, $user->currentSubscription()->ends_at->timestamp, 5);
        Notification::assertSentToTimes($user, PlaceReady::class, 1);
    }

    public function test_who_is_refused(): void
    {
        $this->grant($this->member(), ['member_ref' => 'nobody'])->assertJson(['given' => false, 'reason' => 'unknown']);
        $this->grant($this->member((int) now()->format('Y') - 15))->assertJson(['given' => false, 'reason' => 'incomplete']);

        $user = $this->member();
        $this->grant($user, ['from' => now()->subMonth()->timestamp, 'until' => now()->subMinute()->timestamp])->assertJson(['given' => false, 'reason' => 'expired']);

        Subscription::create(['user_id' => $user->id, 'membership_plan_id' => $this->plan()->id, 'status' => 'pending', 'checkout_session_id' => 'x'])->setRelation('plan', $this->plan())->activate();
        $this->grant($user)->assertJson(['given' => false, 'reason' => 'has_premium']);
        $this->assertSame(1, $user->subscriptions()->count());
    }

    public function test_bought_time_is_added_and_its_refund_leaves_the_gift_alone(): void
    {
        $user = $this->member();
        $this->grant($user, ['grant' => 'g1']);
        $given = $user->currentSubscription()->ends_at;

        $bought = Subscription::create(['user_id' => $user->id, 'membership_plan_id' => $this->plan()->id, 'status' => 'pending', 'checkout_session_id' => 'x']);
        $bought->setRelation('plan', $this->plan())->activate();
        $this->assertTrue($bought->ends_at->isAfter($given->copy()->addDays(27)));

        $bought->refund();
        $this->assertEquals($given->timestamp, $user->fresh()->currentSubscription()->ends_at->timestamp);
    }

    public function test_the_pages(): void
    {
        $user = $this->member();
        $this->get('/membership/place?community=7')->assertRedirect('/login');
        $this->actingAs($user);

        $this->get('/membership')->assertSee(route('membership.place'));
        $this->get('/membership/place')->assertOk()->assertSee('https://donations.test/receive');
        $this->get('/membership/place?community=7')->assertOk()->assertSee('Ask for a place');

        $this->answer = ['ok' => true, 'seat' => ['status' => 'waiting', 'community_id' => 7, 'community' => 'Night owls', 'position' => 2, 'until' => null, 'stopping' => false]];
        $this->post('/membership/place', ['community' => 7, 'invite_code' => 'abc'])->assertRedirect('/membership/place');
        $ask = $this->sent('ask')[0];
        $this->assertSame([7, 'female', 'abc', $user->profile->member_ref], [$ask['community_id'], $ask['gender'], $ask['invite_code'], $ask['member_ref']]);
        $this->assertGreaterThan(30, $ask['age']);
        $this->assertArrayNotHasKey('email', $ask);

        $this->get('/membership/place')->assertSee('number')->assertSee('Night owls')->assertSee('Leave the line');
        $this->post('/membership/place/leave')->assertRedirect('/membership/place');
        $this->assertCount(1, $this->sent('leave'));

        $this->answer = ['ok' => false, 'error' => 'barred', 'seat' => null];
        $this->post('/membership/place', ['community' => 7])->assertSessionHas('error', 'You cannot ask for a place in this community.');

        $this->status = 500;
        $this->get('/membership/place')->assertOk()->assertSee('cannot look this up');
        $this->post('/membership/place', ['community' => 7])->assertSessionHas('error');
    }

    public function test_asking_needs_a_complete_profile_and_no_premium(): void
    {
        $this->actingAs($this->member(null))->get('/membership/place?community=7')->assertSee('Complete my profile');
        $this->post('/membership/place', ['community' => 7])->assertSessionHas('error', 'Complete your profile first.');

        $user = $this->member();
        $this->grant($user);
        $this->actingAs($user)->post('/membership/place', ['community' => 7])->assertSessionHas('error');
        $this->get('/membership')->assertSee('Premium, paid by a donor');
        $this->assertCount(0, $this->sent('ask'));
    }

    public function test_nothing_is_shown_while_not_set_up(): void
    {
        config(['members.donations_secret' => null]);
        $this->actingAs($this->member());
        $this->get('/membership')->assertOk()->assertDontSee('paid by a donor');
        $this->get('/membership/place')->assertNotFound();
        $this->post('/membership/place', ['community' => 7])->assertNotFound();
    }

    public function test_someone_new_comes_back_to_the_place_after_signing_up(): void
    {
        $this->plan();
        $this->get('/membership/place?community=7')->assertRedirect('/login');
        $this->post('/register', ['name' => 'Nova', 'email' => 'nova@example.test', 'password' => 'a-long-password', 'password_confirmation' => 'a-long-password', 'terms' => '1', 'adult' => '1'])
            ->assertSessionHasNoErrors()->assertRedirect(url('/membership/place?community=7'));
    }

    public function test_the_reminder_tells_a_gift_from_a_purchase(): void
    {
        $user = $this->member();
        $this->grant($user);
        $mail = (new PremiumEnding($user->currentSubscription()))->toMail($user)->render();
        $this->assertStringContainsString('A donor paid', $mail);
        $this->assertStringNotContainsString('799', $mail);
    }

    public function test_deleting_the_account_is_told_until_heard(): void
    {
        $user = $this->member();
        $this->grant($user);
        $ref = $user->profile->member_ref;

        $this->status = 500;
        $this->actingAs($user)->post('/membership/delete', ['delete_password' => 'the-password', 'understood' => '1'])->assertSessionHasNoErrors();
        $this->assertNull(User::find($user->id));
        $this->assertSame(0, PaymentRecord::count()); // the donor paid, not the member
        $this->assertSame([$ref], DB::table('donation_forgets')->pluck('member_ref')->all());

        $this->artisan('members:sync');
        $this->assertSame(1, DB::table('donation_forgets')->count());

        $this->status = 200;
        $this->artisan('members:sync');
        $this->assertSame(0, DB::table('donation_forgets')->count());
        $this->assertSame($ref, $this->sent('forget')[0]['member_ref']);
    }
}
