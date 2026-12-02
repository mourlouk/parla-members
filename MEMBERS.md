# members.parla.gr

Owns Parla members: account, free or premium status, profile, app sign-in and the member pass other services trust.

## Premium

A member is premium while they have a subscription that is `active` and not past `ends_at`. A confirmed payment from `parla-payments` buys one period (`membership_plans.billing_months`), added after any time already paid. Nothing renews by itself, so there is nothing to cancel. A `failed` message for an already paid order is a refund or reversal: that period is taken back (status `refunded`), later periods move earlier, and communities is told.

## Profile and age

Year of birth, gender (male or female), language and country. Where people live is kept only as the country, never a town. Adults only: with just a year, the youngest possible age is counted, so some people who have just turned 18 must wait until next year.

## App API

| Request | Purpose |
|---|---|
| `POST /api/app/activate` `code` | Exchange the one-time code from the Membership page for a token |
| `GET /api/app/me` | Premium state and profile |
| `PUT /api/app/profile` | `birth_year`, `gender` (male, female), `language`, `country` |
| `POST /api/app/pass` | 15-minute member pass for anyone with a complete profile; it says whether they are premium (experts in communities need not be) |
| `POST /api/app/sign-out` | End this phone's sign-in |

All but `activate` need `Authorization: Bearer <token>`. One phone is signed in at a time.

## What premium is said to include

`App\Support\Premium` words it for every page; call lengths come from `parla-match` (`/api/limits`) and prices from `membership_plans`. `GET /api/plans` gives the public site the prices. Add a benefit there only once it exists.

## Expiry reminder

`members:remind` (hourly, 9:00 to 20:00 Athens time) emails a member once, `PARLA_EXPIRY_REMINDER_DAYS` (default 3, 0 off) before the last period they paid for ends. Needs working `MAIL_` settings and `APP_URL` (used for the link). A failed send is tried again the next hour.

## Premium paid by a donor

parla-donations sells gifts: a donor pays the premium of people who want to take part in a community. It knows members only by `member_ref`. Messages both ways are a form with `payload` (base64 JSON with `to`, `sent_at`, `purpose`) and `sig` (hex HMAC-SHA256 of the JSON with `PARLA_DONATIONS_SECRET`), good for ten minutes. While the secret is empty nothing about it is shown or accepted.

- `POST /webhooks/donations`, purpose `grant`: one month for one member. Kept as a subscription with provider `donation` and the grant's id as `provider_order_id`, so a grant sent twice counts once. Answers `{given: true}` or `{given: false, reason}`: `unknown`, `incomplete` (profile or age), `expired`, `has_premium`.
- `/membership/place`: ask for a place (complete profile, not premium), see it, give it up. Asks donations through `App\Support\Donations`.
- A refund of the member's own payment never shortens a donated period; a donated period is not kept as a payment record when the account is deleted.
- A deleted account is told to donations (`forget`), and again by `members:sync` until heard (`donation_forgets`).

## Account deletion

From the membership page (password and confirmation), or `php artisan members:delete <email>` for a request sent to support. Account, profile, billing details and app sign-ins are erased. `payment_records` keeps plan, amount, date and order number for `PARLA_PAYMENT_RECORD_YEARS` (default 10: confirm with your accountant); unpaid references 30 days (`members:prune`, daily). Communities is told (`deleted: true`) and retried until it hears. A payment arriving afterwards is logged as an error and marked `refund_due`. Reports and bans in match and communities are kept. Administrator accounts of parla-payments (same database) cannot be deleted here.

## Settings

```
PARLA_MEMBER_PASS_SECRET=   # long random value, the same in parla-communities
PARLA_COMMUNITIES_URL=https://community.parla.gr
PARLA_MATCH_URL=https://match.parla.gr
PARLA_APP_CODE_MINUTES=15
PARLA_PASS_MINUTES=15
# PARLA_FREE_CALL_MINUTES etc.: only shown while parla-match cannot be reached
```

## Server

- `php artisan migrate`
- cron: `* * * * * php artisan schedule:run` (marks ended subscriptions and tells communities)
- Seed the plans once: `php artisan db:seed --class=MembershipPlanSeeder`

## Tests

Create `parla_members_test`, then `php artisan test`. Tests refuse any database not ending in `_test`.

## Note

`public/index.php` expects the production layout (`../laravel_members_app`), so this folder does not run as is on a local web server.
