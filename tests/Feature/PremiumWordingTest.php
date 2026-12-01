<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MembershipPlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PremiumWordingTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = ['/', '/register', '/support/faq', '/support/guides', '/membership'];

    protected function setUp(): void
    {
        parent::setUp();
        config(['parla.match_url' => 'https://match.test']);
        $this->seed(MembershipPlanSeeder::class);
    }

    private function matchSays(int $free, int $extension, int $premium): void
    {
        Cache::flush();
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake(['match.test/api/limits' => Http::response(['free_minutes' => $free, 'extension_minutes' => $extension, 'premium_minutes' => $premium])]);
    }

    private function text(string $url): string
    {
        // Sign-up is for visitors; the membership page for members
        auth()->logout();
        if ($url === '/membership') {
            $this->actingAs(User::factory()->create());
        }

        return html_entity_decode(preg_replace('/\s+/', ' ', strip_tags($this->get($url)->assertOk()->getContent())));
    }

    public function test_every_page_says_what_matching_enforces(): void
    {
        $this->matchSays(7, 3, 33);

        foreach (self::PAGES as $url) {
            $text = $this->text($url);
            // No page may promise what does not exist
            $this->assertDoesNotMatchRegularExpression('/priority matching|faster matching|smarter connections|early access|30[- ]minute|15 minutes\)|minutes\/day/i', $text, $url);
            $this->assertMatchesRegularExpression('/longer calls|calls of up to/i', $text, $url);
        }
        foreach (['/', '/register', '/support/faq', '/membership'] as $url) {
            $this->assertStringContainsString('Calls of up to 33 minutes, for you and the person you talk with. Free calls last up to 7 minutes, plus 3 more if both people ask.', $this->text($url), $url);
        }
    }

    public function test_the_wording_follows_the_settings(): void
    {
        $this->matchSays(20, 0, 0);
        $this->assertStringContainsString('Calls with no time limit, for you and the person you talk with. Free calls last up to 20 minutes.', $this->text('/'));

        // No limit for anyone: longer calls are not a benefit
        $this->matchSays(0, 0, 0);
        foreach (self::PAGES as $url) {
            $this->assertDoesNotMatchRegularExpression('/longer calls|calls of up to|no time limit/i', $this->text($url), $url);
        }
    }

    public function test_the_defaults_are_used_while_matching_is_unreachable(): void
    {
        Cache::flush();
        Http::fake(['match.test/*' => Http::response('', 500)]);

        $this->assertStringContainsString('Calls of up to 45 minutes', $this->text('/'));
    }

    public function test_prices_come_from_the_plans(): void
    {
        $this->matchSays(10, 5, 45);
        \App\Models\MembershipPlan::where('code', 'premium_monthly')->update(['price_cents' => 555]);

        $faq = $this->text('/support/faq');
        $this->assertStringContainsString('€5.55, paid once', $faq);
        $this->assertStringNotContainsString('7.99', $faq);
        $this->getJson('/api/plans')->assertOk()->assertJsonPath('data.0.price_cents', 555);
    }
}
