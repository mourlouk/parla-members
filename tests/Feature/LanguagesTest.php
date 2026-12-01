<?php

namespace Tests\Feature;

use App\Support\Languages;
use Tests\TestCase;

class LanguagesTest extends TestCase
{
    /** Every text in the code, as __() would be asked for it. */
    private function texts(): array
    {
        $texts = [];
        $folders = [resource_path('views'), app_path(), base_path('routes')];
        foreach ($folders as $folder) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($folder, \FilesystemIterator::SKIP_DOTS)) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }
                preg_match_all('/\b(?:__|trans_choice)\(\s*(?:\'((?:[^\'\\\\]|\\\\.)*)\'|"((?:[^"\\\\$]|\\\\.)*)")/u', file_get_contents($file->getPathname()), $found, PREG_SET_ORDER);
                foreach ($found as $one) {
                    $text = $one[1] !== '' ? str_replace(["\\'", '\\\\'], ["'", '\\'], $one[1]) : stripcslashes($one[2] ?? '');
                    $texts[$text] = $file->getFilename();
                }
            }
        }

        return array_diff_key($texts, ['' => 1]);
    }

    private function greek(): array
    {
        return json_decode(file_get_contents(lang_path('el.json')), true, 512, JSON_THROW_ON_ERROR);
    }

    public function test_every_text_has_its_greek_and_none_is_left_over(): void
    {
        $texts = $this->texts();
        $named = array_filter(array_keys($texts), fn ($text) => preg_match('/^(auth|passwords|pagination|validation)\.[a-z_.]+$/', $text));
        $texts = array_diff_key($texts, array_flip($named));
        $greek = $this->greek();

        $this->assertSame([], array_diff_key($texts, $greek), 'without Greek');
        $this->assertSame([], array_values(array_diff(LanguagesTestExtra::TEXTS, array_keys($greek))), 'without Greek');
        $this->assertSame([], array_values(array_diff(array_keys($greek), array_keys($texts), LanguagesTestExtra::TEXTS)), 'no longer used');
    }

    public function test_translations_keep_placeholders_and_tags(): void
    {
        foreach ($this->greek() as $english => $greek) {
            foreach (['/(?<![\w:]):[a-z_]+/', '/<\/?\d>/', '/<br>/'] as $pattern) {
                preg_match_all($pattern, $english, $a);
                preg_match_all($pattern, $greek, $b);
                $a = array_unique($a[0]);
                $b = array_unique($b[0]);
                sort($a);
                sort($b);
                $this->assertSame($a, $b, $english);
            }
            // Nothing but our own numbered tags, as some texts are printed unescaped
            $this->assertDoesNotMatchRegularExpression('/<(?!\/?\d>|br>)/', $greek, $english);
        }
    }

    public function test_no_text_is_taken_for_a_language_file(): void
    {
        foreach (array_keys($this->greek()) as $text) {
            $this->assertNotContains(strtolower($text), ['auth', 'passwords', 'pagination', 'validation']);
        }
        foreach (['auth', 'passwords', 'pagination', 'validation'] as $file) {
            $this->assertFileExists(lang_path("el/$file.php"));
        }
    }

    public function test_choosing_a_language(): void
    {
        $this->get('/login', ['Accept-Language' => 'el-GR,en;q=0.5'])->assertOk()->assertSee('lang="el"', false)->assertHeader('Content-Language', 'el');
        $this->get('/login', ['Accept-Language' => 'en'])->assertSee('lang="en"', false);
        $this->get('/login', ['Accept-Language' => 'de'])->assertSee('lang="'.config('app.locale').'"', false);
        $this->get('/login?lang=el', ['Accept-Language' => 'en'])->assertRedirect('/login')->assertPlainCookie(Languages::COOKIE, 'el');
        $this->get('/login?lang=xx', ['Accept-Language' => 'en'])->assertOk()->assertSee('lang="en"', false);
        $this->withUnencryptedCookie(Languages::COOKIE, 'el')->get('/login', ['Accept-Language' => 'en'])->assertSee('lang="el"', false);
        $this->withUnencryptedCookie(Languages::COOKIE, '<script>')->get('/login', ['Accept-Language' => 'en'])->assertSee('lang="en"', false);
    }

    public function test_the_choice_is_shared_on_the_live_sites_only(): void
    {
        $domain = fn (string $host) => Languages::cookieDomain(\Illuminate\Http\Request::create("https://$host/"));
        $this->assertSame('.parla.gr', $domain('members.parla.gr'));
        $this->assertNull($domain('localhost'));
        $this->assertNull($domain('notparla.gr'));
    }
}
