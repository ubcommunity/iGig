# iGig

iGig (**igig.co.ke**) is a freelancing, gig-selling and job-seeking marketplace localised for Kenya. It connects clients with freelancers/talent, supports job-seeker and employer profiles, and processes payments in Kenyan Shillings via local rails.

Operated by **Unique Brand Creatives**. This is a private, proprietary codebase — not open source.

## Stack

- **Laravel 10** (PHP **8.3**), Blade views
- **MySQL**
- Front-end assets via Laravel Mix (legacy; a Vite migration is planned)
- Multi-guard auth: buyer (`web`), seller, admin

## Key features

- **Profile modes** — job seeker, gig freelancer, employer, or both
- **Services marketplace** — listings, packages, add-ons, orders, messaging, reviews, disputes
- **Payments (KES)** — Co-operative Bank STK Push (M-Pesa), Paystack, Flutterwave
- **Seller payouts** — held balances, withdrawal requests, anti-fraud velocity controls, admin approval
- **Trust & safety** — seller ID verification + verified badge, dispute resolution, private storage for PII (CVs, ID documents, invoices) served via authorised routes
- **Admin** — two-factor authentication (TOTP) with payout step-up, append-only activity audit trail
- **Ops** — nightly database + uploads backup command, scheduled tasks
- **Localisation** — KES currency, `Africa/Nairobi` timezone, multi-language

## Local setup

> The production database is provisioned from a SQL dump; feature work is layered on top as Laravel migrations dated `2026_*`. For a fresh local environment, import a database dump (or seed) and then run the feature migrations.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate

# configure DB + mail in .env, then:
php artisan migrate
php artisan serve
```

Most operational settings (SMTP, payment gateways, currency, reCAPTCHA) are managed at runtime from the admin panel / `basic_settings`, not from `.env`.

## Tests

```bash
php artisan test
```

## Scheduled tasks

Ensure the server cron runs Laravel's scheduler:

```cron
* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1
```

This drives the Co-op STK reconciler and the nightly backup (`backup:run`).

## Legal

Terms, Privacy, Refund & Dispute, and Acceptable Use policies are published as CMS pages
(`/terms-and-conditions`, `/privacy-policy`, `/refund-and-dispute-policy`, `/acceptable-use-policy`).
Source drafts live in [`docs/legal/`](docs/legal/).

## Security

See [SECURITY.md](SECURITY.md) for how to report a vulnerability.
