<?php

namespace Tests\Feature;

use App\Models\MembershipPlan;
use App\Models\PaymentRecord;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class AccountDeletionTest extends TestCase
{
    use RefreshDatabase;

    private int $communities = 200;

    protected function setUp(): void
    {
        parent::setUp();
        config(['members.pass_secret' => 'pass-secret', 'members.communities_url' => 'https://community.test', 'payments.shared_secret' => 'pay-secret']);
        Http::fake(['community.test/*' => fn () => Http::response(['ok' => true], $this->communities)]);
    }

    private function member(): User
    {
        $plan = MembershipPlan::firstOrCreate(['code' => 'monthly'], ['name' => 'Monthly', 'currency' => 'EUR', 'price_cents' => 799, 'billing_months' => 1, 'is_active' => true]);
        $user = User::factory()->create(['email' => 'gone@example.test', 'password' => Hash::make('the-password')]);
        $user->profile()->create(['birth_year' => 1990, 'gender' => 'male', 'language' => 'el']);
        $user->billingProfile()->create(['full_name' => 'Real Name', 'address_line1' => 'Street 1']);
        $user->createToken('parla-app');
        Subscription::create(['user_id' => $user->id, 'membership_plan_id' => $plan->id, 'status' => 'pending', 'checkout_session_id' => 'paid-ref', 'provider_order_id' => 'O-1'])
            ->setRelation('plan', $plan)->activate();
        Subscription::create(['user_id' => $user->id, 'membership_plan_id' => $plan->id, 'status' => 'pending', 'checkout_session_id' => 'open-ref']);

        return $user->fresh();
    }

    private function delete_(array $data = [])
    {
        return $this->post('/membership/delete', $data + ['delete_password' => 'the-password', 'understood' => '1']);
    }

    private function sendResult(string $reference, string $status)
    {
        $json = json_encode(['purpose' => 'membership', 'status' => $status, 'source_reference' => $reference, 'amount_cents' => 799, 'currency' => 'EUR', 'provider_order_id' => 'O-2']);

        return $this->postJson('/webhooks/payments/membership', ['payload' => base64_encode($json), 'sig' => hash_hmac('sha256', $json, 'pay-secret')]);
    }

    public function test_deleting_needs_the_password_and_a_yes(): void
    {
        $this->actingAs($this->member());

        $this->get('/membership')->assertSee('Delete account')->assertSee('it is lost, with no refund');
        $this->delete_(['delete_password' => 'guess'])->assertSessionHasErrors('delete_password', null, 'deletion');
        $this->delete_(['understood' => ''])->assertSessionHasErrors('understood', null, 'deletion');

        $this->assertDatabaseHas('users', ['email' => 'gone@example.test']);
    }

    public function test_personal_data_goes_and_only_bare_payment_facts_stay(): void
    {
        $user = $this->member();
        $ref = $user->profile->member_ref;
        $this->actingAs($user);

        $this->delete_()->assertRedirect('/login')->assertSessionHas('status');

        $this->assertGuest();
        foreach (['users', 'member_profiles', 'billing_profiles', 'subscriptions', 'personal_access_tokens', 'deleted_members'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
        $record = PaymentRecord::where('source_reference', 'paid-ref')->firstOrFail();
        $this->assertSame(['paid', 799, 'O-1'], [$record->status, $record->amount_cents, $record->provider_order_id]);
        $this->assertStringNotContainsString('gone@example.test', PaymentRecord::all()->toJson());
        $this->assertStringNotContainsString('Real Name', PaymentRecord::all()->toJson());

        Http::assertSent(function ($request) use ($ref) {
            $message = json_decode(base64_decode($request['payload']), true);

            return ($message['deleted'] ?? false) && $message['member_ref'] === $ref;
        });

        // The address is free again
        $this->post('/register', ['name' => 'N', 'email' => 'gone@example.test', 'password' => 'long-enough-1', 'password_confirmation' => 'long-enough-1', 'adult' => '1', 'skip_payment' => '1'])
            ->assertSessionHasNoErrors();
    }

    public function test_communities_is_told_again_if_it_was_down(): void
    {
        $this->communities = 500;
        $this->actingAs($this->member());
        $this->delete_();
        $this->assertSame(1, DB::table('deleted_members')->count());

        $this->communities = 200;
        $this->artisan('members:sync')->assertSuccessful();
        $this->assertSame(0, DB::table('deleted_members')->count());
    }

    public function test_money_arriving_or_returned_afterwards_is_recorded(): void
    {
        $this->actingAs($this->member());
        $this->delete_();

        $this->sendResult('open-ref', 'paid')->assertOk();
        $this->assertSame('refund_due', PaymentRecord::where('source_reference', 'open-ref')->value('status'));
        $this->sendResult('paid-ref', 'failed')->assertOk();
        $this->assertSame('refunded', PaymentRecord::where('source_reference', 'paid-ref')->value('status'));
        $this->sendResult((string) Str::uuid(), 'paid')->assertNotFound();
    }

    public function test_records_are_removed_when_no_longer_needed(): void
    {
        $this->actingAs($this->member());
        $this->delete_();
        config(['members.payment_record_years' => 5]);

        $this->travel(31)->days();
        $this->artisan('members:prune')->assertSuccessful();
        $this->assertSame(['paid-ref'], PaymentRecord::pluck('source_reference')->all());

        $this->travel(5)->years();
        $this->artisan('members:prune')->assertSuccessful();
        $this->assertDatabaseCount('payment_records', 0);
    }

    public function test_support_can_delete_on_request(): void
    {
        $this->member();

        $this->artisan('members:delete', ['email' => 'gone@example.test'])->expectsConfirmation('Delete gone@example.test for good?', 'no')->assertFailed();
        $this->artisan('members:delete', ['email' => 'gone@example.test'])->expectsConfirmation('Delete gone@example.test for good?', 'yes')->assertSuccessful();
        $this->assertDatabaseCount('users', 0);
    }
}
