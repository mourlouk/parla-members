# members.parla.gr

Member accounts and Premium. See [MEMBERS.md](MEMBERS.md).

## Local setup

Copy `.env.example` to `.env`, set the database, then `composer install`, `php artisan key:generate` and `php artisan migrate`.

## Server and upgrading

Laravel 13, PHP 8.3 or newer, MySQL. Scheduled work is in `routes/console.php`; the server's cron only needs `php artisan schedule:run` every minute. `/up` answers when the site is running.

When the Laravel 13 version is put on the server (back up the database first):

```
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
```

People may have to sign in again once.

## Languages

Pages, form messages, emails to members and the app API are in Greek and English. Greek speaks to the reader in the informal singular; legal pages use the plural.

- The language is the one the person chose (cookie `parla_language`, shared by all parla.gr sites), else the browser's, else `APP_LOCALE`. A request with `Accept-Language` gets API messages in that language. `?lang=el` or `?lang=en` changes it.
- `users.locale` remembers it for emails.
- Texts are written in English in the code as `__('Text')`; `lang/el.json` holds the Greek. Framework messages are in `lang/el/*.php`.
- Links inside a text are numbered, `Read the <1>terms</1>.`, and filled in by `Languages::tags()`, so translations never hold HTML.
- In scripts use `@js(__('Text'))`; `@json` breaks on commas.
- Numbers of things: `trans_choice(':count day|:count days', $n)`. Dates: `translatedFormat()`.
- A text that is not written out in the code (a status from the database, a config list) goes in `tests/Feature/LanguagesTestExtra.php`. `LanguagesTest` fails when a text has no Greek.

## Look

The site wears the parla.gr look: evening colours, Alegreya and Commissioner, the same header and footer.

- `public/css/parla.css` is a copy of the main site's; copy it again when that one changes. `public/css/microsite.css` holds what only the microsites need and is the same in parla-members, parla-communities and parla-ads, like `partials/theme`, `partials/footer`, `partials/consent` and `partials/language`.
- Older pages still use Tailwind classes. `partials/theme` maps Tailwind's colours onto the evening palette (indigo and emerald become violet, grey becomes the warm grey), so they match without being rewritten.
- A page can open with the dark header band by filling `@section('door')`; `@section('card')` lets a form card overlap it.
- The pictures are inline SVG and move gently (`partials/scene` or `partials/circle`); they stand still for visitors who ask for less motion.
- The header and footer link to the other sites through `config('parla.sites')` (`PARLA_MAIN_URL`, `PARLA_TALK_URL`, `PARLA_MEMBERS_SITE_URL`, `PARLA_COMMUNITIES_SITE_URL`, `PARLA_ADS_URL`).
