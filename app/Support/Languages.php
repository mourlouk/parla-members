<?php

namespace App\Support;

use Illuminate\Http\Request;

/** Greek and English. Texts are written in English in the code; lang/el.json holds the Greek. */
class Languages
{
    public const NAMES = ['el' => 'Ελληνικά', 'en' => 'English'];

    /** Shared by the Parla sites, so a choice made on one counts on all. */
    public const COOKIE = 'parla_language';

    /** The language chosen before, else the browser's, else the site's. */
    public static function preferred(Request $request): string
    {
        $chosen = $request->cookie(self::COOKIE);

        if (is_string($chosen) && isset(self::NAMES[$chosen])) {
            return $chosen;
        }

        return self::ofBrowser($request);
    }

    /** In the order the browser (or the app) prefers; "el-GR" and "el" are the same to us. */
    public static function ofBrowser(Request $request): string
    {
        foreach ($request->getLanguages() as $language) {
            $code = strtolower(substr($language, 0, 2));
            if (isset(self::NAMES[$code])) {
                return $code;
            }
        }

        return config('app.locale');
    }

    /** ".parla.gr" on the live sites, nothing elsewhere. */
    public static function cookieDomain(Request $request): ?string
    {
        $host = $request->getHost();

        return $host === 'parla.gr' || str_ends_with($host, '.parla.gr') ? '.parla.gr' : null;
    }

    /** This page in another language. */
    public static function url(string $language): string
    {
        return request()->isMethod('GET') ? request()->fullUrlWithQuery(['lang' => $language]) : url('/').'?lang='.$language;
    }

    /** "Read the <1>terms</1>." with the real tags put in; the translation never holds any itself. */
    public static function tags(string $text, array $tags): string
    {
        foreach ($tags as $i => $tag) {
            $name = preg_match('/^<([a-z0-9]+)/i', $tag, $m) ? $m[1] : 'span';
            $text = str_replace(['<'.($i + 1).'>', '</'.($i + 1).'>'], [$tag, "</$name>"], $text);
        }

        return $text;
    }

    /** A stored value such as "in_progress" as a word for people. */
    public static function word(?string $value): string
    {
        return (string) $value === '' ? '' : __(ucfirst(str_replace('_', ' ', $value)));
    }
}
