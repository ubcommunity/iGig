# iGig — Launch Readiness Audit

**Scope:** Pre-launch / investor-scrutiny audit of `igig.co.ke` — a Kenya/Africa-focused marketplace connecting clients with freelancers/service providers.
**Date:** 2026-06-06
**Basis:** Sections 1, 5, 6 use live data (homepage HTML, response headers, TTFB). Sections 2, 3, 7 are grounded in the codebase (Laravel 9.52 in production / Laravel 10 on `feature/coop-stk-gateway`, CodeCanyon iGig base + custom localization, profile-modes and Co-op STK work). No active penetration test or load test was run — security findings are code-observed and flagged as such. Scores are reasoned expert judgement.

---

## Section 1 — First Impression — 6.5/10

10-second read:
- **What:** ✅ Clear (H1 *"Build faster with trusted African talent"*, category browse, featured services, testimonials).
- **Who:** ⚠️ Client-first; the seller/"find work" side is nearly invisible above the fold.
- **Why different:** ⚠️ Only "African talent"; no proof points.
- **Trust:** ⚠️ Testimonials yes; **no payment-trust signals**.

| Element | Finding |
|---|---|
| Hero | Strong, specific H1 + good meta description ✅ |
| Messaging | Good for clients, weak for sellers ⚠️ |
| CTA | Only "Signup" (×2); no Hire / Post a brief / Find work / Become a seller ❌ |
| Visual hierarchy | Sound structure ✅ |
| Trust signals | Only the word "trusted" (×3); no escrow/secure-payment/verified ❌ |
| Mobile | viewport present; not device-QA'd ⚠️ |

**Why 6.5:** clearer narrative than most clones, but single-sided and carries no money-trust cue.

---

## Section 2 — User Journey

**Freelancer/seller:** seller value prop absent on homepage (drop-off); signup now mode-aware ✅ but `email:dns` validation too strict; **email-only verification, no KYC**; service/package creation strong ✅; **no proposal/bid flow** (gig-catalog model, not Upwork-style) — messaging mismatch if "proposals" are marketed; order messaging + revisions ✅; withdrawal flow exists.

**Client/buyer:** "Post a job" is not a primary path (catalog-first); search/wishlist ✅; **no escrow/buyer-protection messaging at checkout** (top conversion blocker); reviews exist but no "verified purchase" emphasis.

**Biggest gaps:** seller acquisition story; catalog-vs-proposal model unstated; no trust reassurance at payment.

---

## Section 3 — Marketplace Trust

| Signal | State | Rank |
|---|---|---|
| Escrow | Implicit (order holds funds) but never communicated | **Critical** |
| Identity / KYC | Email only; no ID/business verification | **Critical** |
| CV/document privacy | CVs upload to `public/assets/file/job-seeker-cvs/` + linked via `asset()` → publicly downloadable PII | **Critical** |
| Dispute handling | Revisions + tickets; no formal arbitration | High |
| Refund policy | Not surfaced | High |
| Verified badges | "Featured" only; no ID-verified badge | High |
| Fraud prevention | reCAPTCHA available; no payout velocity checks | High |
| T&C / Privacy | CMS pages seeded — verify complete + linked | Medium |
| Ratings/reviews | Present ✅ | — |
| Support | Tickets + WhatsApp ✅ | Medium |

**Headline:** escrow-like mechanics but sells none of it, no identity verification, currently leaks CVs to the public web root.

---

## Section 4 — Business Model

Exists: seller memberships/packages (subscription), order commission (admin-configurable), featured listings/ads, 10 gateways + Co-op STK local rails.

Revenue leaks: (1) no escrow story → off-platform leakage (fee evasion); (2) no withdrawal-fee/FX capture; (3) ungated featured placement.

Recommend: gate featured; publish commission transparently; add a managed/vetted premium tier (the real differentiator).

---

## Section 5 — SEO

| Item | State |
|---|---|
| Title | ⚠️ `" Home \| iGig"` — generic + leading space |
| Meta description | ✅ Good, specific |
| H1 | ✅ Clear |
| URL structure | ✅ Clean; good 301s (`/sellers`→`/talents`) |
| Sitemap | ❌ `/sitemap.xml` → 404 |
| robots.txt | ⚠️ Empty allow-all via Laravel; no sitemap ref |
| Schema (JSON-LD) | ❌ None |
| Open Graph / Twitter | ❌ Missing (no WhatsApp/social previews) |
| Canonical | ❌ Missing |

20 keywords + blog clusters: see Remediation Plan §SEO.

---

## Section 6 — Technical

| Item | Finding |
|---|---|
| Page speed | ❌ TTFB ~1.95s, total ~2.5s; global view-composer hits ~12 tables/request; file cache + sync queue |
| Mobile | viewport present; not device-QA'd |
| Accessibility | Not audited (clone themes typically weak) |
| Caching | ❌ file cache, sync queue (Redis configured, unused) |
| Image opt | Sizes unverified; no WebP/CDN confirmed |
| Error handling | ✅ APP_DEBUG=false on prod |

---

## Section 7 — Security (code-observed, not an active pentest)

| Issue | Severity | Impact | Recommendation |
|---|---|---|---|
| Public CV/invoice storage (`public/assets/...` via `asset()`) | **Critical** | PII/financial docs publicly downloadable; Kenya DPA 2019 liability; breaks "private profile" | Move to `storage/app/private`; serve via authorized controller + signed URLs |
| Prod on Laravel 9.52 (upgrade undeployed) | High | CVE-2026-48019 + PHP deprecations | Deploy L10 branch (documented rollout) |
| Co-op callback `{secret}` in URL, CSRF-exempt | High | Secret leaks via logs/referrer; replay | Verify HMAC on callback body |
| IDOR on numeric `{id}` routes (orders/messages/profiles) | High *(verify)* | Cross-account access if unscoped | Audit every `findOrFail($id)` for ownership scoping |
| No 2FA; login rate-limit unverified | Medium | Account takeover | Throttle auth routes + 2FA for payouts |
| File-upload MIME enforcement | Medium | mime-spoof / stored XSS | Real-MIME validation, randomized names, no-exec dirs |
| Payout fraud controls | Medium | Payout abuse at scale | Velocity limits + manual-review threshold |

Good: `mews/purifier` (XSS), no `eval/exec/shell_exec`, CSRF default-on, secrets gitignored, APP_DEBUG=false live.

---

## Section 8 — Launch Readiness

| Dimension | Score |
|---|---|
| Product | 70/100 |
| Trust | 42/100 |
| Revenue | 58/100 |
| Security | 48/100 |
| SEO | 45/100 |
| **Overall** | **52/100 — Launch with Significant Risk** |

---

## Section 9 — Competitor Benchmark

Advantage: Africa-native payments (M-Pesa-style STK / Paystack / Flutterwave) + KES + regional positioning.
Weakness: Fiverr-pattern clone, no moat, immature trust layer, no mobile app, cold-start liquidity, no proposal model (vs Upwork).
Missing differentiator: vetted/managed talent — own "trusted" literally (verification + escrow guarantee).

---

## Section 10 — 30-Day Plan (summary)

- **Week 1 — Critical/security:** CV/invoice out of web root; deploy L10; callback HMAC; IDOR audit; auth throttling.
- **Week 2 — Trust:** escrow/refund/dispute copy + Trust & Safety page; seller KYC + verified badge; confirm T&C/Privacy.
- **Week 3 — SEO/perf:** sitemap + robots route + OG + JSON-LD + title fix; TTFB (Redis, cache composer, OPcache); dual-sided CTAs.
- **Week 4 — Revenue/polish:** gate featured; commission transparency; managed tier; mobile/a11y QA; launch content + blog cluster.

(Full task-level breakdown: `REMEDIATION_PLAN.md`.)

---

## Section 11 — Founder Report

**Invest today?** As a bet on team execution velocity — maybe a small check. As a product right now — not yet: localized Fiverr clone with a fixable PII leak and no moat; want trust infra + 90 days of liquidity/GMV first.

**Top risks:** public PII exposure/DPA; cold-start liquidity; off-platform leakage; no moat; L9 in prod; no KYC/fraud; catalog-vs-proposal mismatch; slow TTFB; payout fraud; ops/dispute single-point dependency.

**Top opportunities:** Africa-native payments wedge; "vetted African talent" premium; SME hiring pain; programmatic local SEO; WhatsApp-first growth; diaspora/remote demand; managed-hiring margin; verified-badge flywheel; job-seeker/employer adjacency to recruitment; low take-rate as acquisition lever.

**Fix before any marketing spend:** (1) stop CV/invoice public exposure; (2) deploy L10 security upgrade; (3) surface escrow + Trust & Safety + seller verification; (4) fix TTFB + sitemap/OG/schema.
