# iGig — Launch Remediation Plan

Companion to `LAUNCH_AUDIT.md`. Every surfaced issue → concrete fix, files/approach, effort, acceptance criteria, dependencies. Priorities: **P0 launch-blockers (security/privacy)** → P1 trust → P2 SEO/perf → P3 revenue → P4 product/UX.

Conventions: effort in dev-days (rough); each workstream ships as its **own feature commit/PR** (per project rule). "Done" = acceptance criteria met + tests green + verified on staging/scratch DB.

---

## P0 — Security & Privacy (must close before any public traffic)

### P0-1 — Move CV/invoice uploads out of the public web root  ·  **Critical**  ·  ~1.5d
- **Problem:** `updateJobSeekerProfile` stores CVs via `UploadFile::store('./assets/file/job-seeker-cvs/', ...)` and the admin/user views link them with `asset(...)`. Invoices live in `public/assets/file/invoices/`. Anything under `/assets/*` is served statically → CVs (PII) and invoices (financial) are publicly downloadable by URL. Violates the "private resume" promise and Kenya DPA 2019.
- **Fix:** store under `storage/app/private/{job-seeker-cvs,invoices}`; serve through an authorized controller (`/user/cv/{profile}`, `/admin/...`) that checks ownership/role and streams via `Storage::download()` or a temporary signed URL. Migrate existing files; update the `asset()` links in `frontend/user/job-seeker-profile.blade.php`, `backend/job-seeker-profiles/show.blade.php`, and invoice generation.
- **Acceptance:** unauthenticated GET of a CV/invoice URL → 403/404; owner + admin can download; feature test asserting a guest cannot fetch another user's CV.
- **Depends on:** none. **Do first.**

### P0-2 — Deploy the Laravel 10 + PHP 8.3 upgrade to production  ·  High  ·  ~0.5d
- **Problem:** prod still runs Laravel 9.52 (CVE-2026-48019 + PHP deprecations); the patched L10 branch is unmerged/undeployed.
- **Fix:** merge PR #1, then run the documented one-time migration rollout (mark baseline migrations as already-applied, run only the 5 feature migrations) on `/opt/alt/php83`; `composer install`, `config/route/view:cache`. See `REVIEW.md` → "Prod rollout".
- **Acceptance:** `php artisan --version` = 10.x on prod; site boots; smoke routes 200; caches active.
- **Depends on:** PR #1 review + your go-ahead (production action).

### P0-3 — Verify Co-op STK callback authenticity  ·  High  ·  ~0.5d
- **Problem:** callback route is identified by a `{secret}` in the URL path and is CSRF-exempt; URL secrets leak via logs/referrer and are replayable.
- **Fix:** verify an HMAC signature over the callback body (or Co-op's documented signature) inside `CoopController@callback`; reject on mismatch; make settlement idempotent by `provider_reference`.
- **Acceptance:** forged/replayed callback rejected; unit test for signature check; legit settlement still works (poller already covers missed callbacks).
- **Depends on:** Co-op signing details (confirm with bank docs).

### P0-4 — IDOR ownership-scoping audit  ·  High (verify)  ·  ~1d
- **Problem:** numeric `{id}` routes (orders, order messages, withdrawals, profiles) may not all scope to the authenticated owner.
- **Fix:** audit every `findOrFail($id)` / `find($id)` in `FrontEnd`, `Seller`, `BackEnd` controllers; add `->where('user_id', auth()->id())` (or guard-scoped) or policy checks. Add Laravel Policies for Order/Profile/Withdraw.
- **Acceptance:** feature tests proving user A cannot read/mutate user B's order/message/withdrawal/profile.
- **Depends on:** none.

### P0-5 — Auth rate-limiting + payout 2FA  ·  Medium  ·  ~0.5d
- **Fix:** apply `throttle:` to login/signup/password-reset/callback routes; add optional TOTP 2FA gating withdrawals.
- **Acceptance:** repeated failed logins throttled (429); withdrawal requires 2FA when enabled.

### P0-6 — File-upload hardening  ·  Medium  ·  ~0.5d
- **Fix:** validate real MIME (not just extension), randomize stored filenames, ensure upload dirs can't execute PHP, cap sizes (already 5MB for CV).
- **Acceptance:** uploading a `.php` renamed as `.pdf` is rejected; stored names are non-guessable.

---

## P1 — Trust

### P1-1 — Surface escrow/buyer-protection + Trust & Safety page  ·  Critical-for-conversion  ·  ~1.5d
- **Fix:** add buyer-protection/escrow + refund copy at checkout (`payment-form`/`form` blades); build a "How it works" + "Trust & Safety" CMS page; add homepage trust strip (secure payments, verified talent, support).
- **Acceptance:** checkout shows protection messaging; pages live + footer-linked.

### P1-2 — Seller KYC / ID verification + verified badge  ·  High  ·  ~3d
- **Fix:** seller verification submission (ID/business doc upload — stored privately per P0-1), admin review → sets a `verified` flag; show a verified badge on profiles/cards; add a "verified only" filter.
- **Acceptance:** seller can submit; admin can approve/reject; badge + filter work; tests.

### P1-3 — Refund & dispute flow  ·  High  ·  ~2d
- **Fix:** documented refund policy page; a dispute action on orders (beyond revision) → admin queue → resolve (refund/release); statuses + notifications.
- **Acceptance:** buyer can open a dispute; admin can resolve; funds path correct.

### P1-4 — T&C / Privacy / DPA alignment  ·  Medium  ·  ~0.5d
- **Fix:** confirm seeded policy pages are complete, Kenya-DPA-aligned (data rights, retention, processor list), and linked in footer + signup.
- **Acceptance:** pages reviewed, dated, linked; consent checkbox at signup references them.

### P1-5 — Payout fraud controls  ·  Medium  ·  ~1d
- **Fix:** withdrawal velocity limits + first-payout manual-review threshold + audit log.

---

## P2 — SEO & Performance

### P2-1 — Sitemap + robots route  ·  High  ·  ~0.5d
- **Fix:** `Route::get('/robots.txt', …)` returning real content + `Sitemap:` line; generate `/sitemap.xml` (spatie/laravel-sitemap or a route) covering home, categories, services, talents, blog.
- **Acceptance:** `/sitemap.xml` 200 with URLs; robots references it; submitted to Search Console.

### P2-2 — OG/Twitter tags + JSON-LD + canonical + title  ·  High  ·  ~1d
- **Fix:** add OG/Twitter meta to the layout head (per-page title/desc/image); JSON-LD `Organization`, `Service`, `Review`, `BreadcrumbList`; canonical tags; fix `<title>` to keyword-rich (e.g. "Hire Trusted African Freelancers & Talent | iGig").
- **Acceptance:** WhatsApp/social preview renders; Rich Results test passes; titles unique per page.

### P2-3 — TTFB / caching  ·  High  ·  ~1.5d
- **Problem:** TTFB ~1.95s; global view-composer (`AppServiceProvider`) hits ~12 tables every request; file cache + sync queue.
- **Fix:** switch `CACHE_DRIVER`/`SESSION` to Redis (configured, unused); cache the composer's reference data with tags + invalidation on admin save; `config/route/view:cache` + OPcache on prod; move mail/notifications to a queue.
- **Acceptance:** TTFB < 600ms on a warm cache; composer queries cached.

### P2-4 — Image optimization  ·  Medium  ·  ~1d
- **Fix:** WebP + responsive sizes + lazy-load; consider CDN for `/assets`.
- **Acceptance:** Lighthouse perf ≥ 80 mobile.

### P2-5 — Content / keywords  ·  ongoing
- **Fix:** publish the 20 target keywords (see audit §5) across category pages + a hiring-guide blog cluster, freelancer-earning cluster, trust/how-it-works cluster, programmatic city×service local SEO.

---

## P3 — Revenue

### P3-1 — Monetization tightening  ·  Medium  ·  ~1.5d
- **Fix:** gate featured listings (paid only); surface commission % transparently; add a managed/vetted premium tier; consider a withdrawal fee. Verify commission is actually enforced per order in code.
- **Acceptance:** featured requires payment; commission visible + enforced; premium tier purchasable.

---

## P4 — Product / UX

### P4-1 — Dual-sided homepage + seller acquisition  ·  Medium  ·  ~1d
- **Fix:** add "Hire talent" + "Start earning" CTAs above the fold; a seller-value section.

### P4-2 — Resolve catalog-vs-proposal positioning  ·  Decision + (opt) build
- **Fix:** decide whether iGig is gig-catalog (current) or adds an Upwork-style job-post + proposal flow. Align all marketing copy to the real model; if proposals are required, scope as a separate epic.

### P4-3 — Mobile + accessibility QA  ·  Medium  ·  ~1d
- **Fix:** device-test on low-end Android; run axe/Lighthouse a11y; fix alt text/contrast/labels.

### P4-4 — Relax `email:dns` validation  ·  Low  ·  ~0.1d
- **Fix:** `SignupRequest` `email:rfc,dns` → `email:rfc` to stop rejecting valid addresses on flaky DNS.

---

## Phased timeline (maps to the 30-day plan)

| Week | Focus | Items |
|---|---|---|
| 1 | Security/privacy blockers | P0-1, P0-2, P0-3, P0-4, P0-5, P0-6, P4-4 |
| 2 | Trust | P1-1, P1-2, P1-3, P1-4, P1-5 |
| 3 | SEO + performance | P2-1, P2-2, P2-3, P2-4, P4-1 |
| 4 | Revenue + polish + content | P3-1, P4-3, P2-5, P4-2 (decision) |

## Launch gate (must all be true to flip to "Launch Ready")
- [ ] No PII/financial document is publicly fetchable (P0-1)
- [ ] Production on Laravel 10, caches active (P0-2)
- [ ] Payment callback authenticity verified + idempotent (P0-3)
- [ ] IDOR audit complete with regression tests (P0-4)
- [ ] Escrow/refund/dispute communicated + functional (P1-1, P1-3)
- [ ] Seller verification + verified badge live (P1-2)
- [ ] T&C/Privacy DPA-aligned + linked (P1-4)
- [ ] Sitemap + OG + schema + sub-600ms TTFB (P2-1, P2-2, P2-3)
- [ ] Target re-score ≥ 75/100 overall
