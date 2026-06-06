# iGig — Revenue Model Notes (P3)

How the platform actually makes money today, what's already in place, and the
revenue opportunities that remain. Written from the code (not assumptions).

## What's already monetised (verified in code)
1. **Per-order platform fee** — on a service order the buyer pays `price + addons + fee`, where `fee = basic_settings.tax%` (currently **7%**). The **seller receives their full listed price**; the platform keeps the fee (`total_profit = order.tax`). The fee is shown to buyers at checkout.
   - ⚠️ It is labelled **"tax"** in the schema/UI. For a Kenyan audience this is misleading (users read "tax" as government VAT). See recommendation 1.
2. **Seller memberships / packages** — paid seller subscriptions (`memberships`, `packages`) gate seller capabilities.
3. **Featured listings** — already gated by membership package limits (`limit_check:service-featured`), i.e. monetised via the plan tier. ✅ (the audit's "ungated featured" concern does not apply.)
4. **Advertisements** — ad slots exist (`showAd()`).

## Shipped in this pass (safe, no payment-math change)
- **Seller earnings transparency** panel on the income page: clarifies that sellers receive their **full listed price** and the service fee is added **on top** for the buyer (with the current fee %). Reduces fee confusion/disputes and builds seller trust.

## Recommended next revenue moves (need product/founder decisions)
1. **Relabel "tax" → "Service fee" / "iGig fee"** in buyer-facing checkout, order details, and invoices. It is a platform commission, not government tax — relabelling is honest, improves trust, and avoids VAT confusion. *(Code change is a label sweep across order/checkout/invoice views + admin settings copy; keep any genuine VAT separate if you later add it.)*
2. **Make the commission explicit & configurable as a commission** (rename the `tax` setting to `commission_percentage`, or add a separate field) so it's clearly a marketplace take-rate, and consider **tiered commission** (lower % for higher membership tiers as an upsell).
3. **Managed / vetted-talent premium tier** — a higher-priced plan (or a "managed hiring" service) that leverages the new **verified badge** (P1-2): vetted-only shortlists, priority support, escrow assurance. This is the clearest differentiator vs global marketplaces and a margin lever. *(New feature — scope separately.)*
4. **Withdrawal fee / FX margin** on payouts (a small fixed/percentage charge already exists per withdraw method — confirm it's set and consider a standard floor).
5. **Reduce off-platform leakage** — already helped by the P1 trust messaging + fund-holding; reinforce with the "no off-platform payment" term (in the drafted ToS) and in-product nudges.

## Note
Don't change the earnings/fee math without careful testing — it touches every payment gateway's order-completion path. The transparency panel and any relabelling are display-only and safe; commission-structure changes are not.
