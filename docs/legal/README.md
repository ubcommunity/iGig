# iGig — Legal & Policy Drafts

**STATUS: DRAFT — FOR LEGAL REVIEW. NOT YET IN FORCE.**

These documents were drafted to be production-shaped and aligned with the **Kenya Data Protection Act, 2019 (DPA)** and common marketplace practice, written specifically around how iGig operates (an online intermediary connecting clients with freelancers/service providers; platform-held funds released on order completion; private storage of CVs and ID documents; profile modes; ratings; disputes; M-Pesa / Co-op STK / card payouts in KES).

> ⚠️ **Not legal advice.** These are starting drafts. A qualified Kenyan advocate must review, adapt, and approve them before publication — especially the tax, consumer-protection, employment-classification, liability-cap, indemnity, and data-transfer clauses.

## Documents
| File | Publish as (CMS Custom Page) | Footer link |
|---|---|---|
| `terms-of-service.md` | Terms of Service | yes |
| `privacy-policy.md` | Privacy Policy | yes |
| `refund-and-dispute-policy.md` | Refund & Dispute Policy | yes |
| `acceptable-use-policy.md` | Acceptable Use Policy | yes |

(A short **Cookie** notice is included as a section of the Privacy Policy; split it out if your cookie banner links to a standalone page.)

## Placeholders to fill before publishing
Search all files for `[PLACEHOLDER: …]` and replace. The recurring ones:
- **Legal entity** name + registration number (e.g. "iGig Ltd", company no.)
- **Registered/physical address** in Kenya
- **General contact email** (e.g. support@igig.co.ke) and **support hours**
- **Data Protection Officer / privacy contact** email
- **ODPC registration** status/number (data controllers/processors register with the Office of the Data Protection Commissioner)
- **Commission %** and any **withdrawal/processing fees**
- **Governing law / courts** (drafted as Republic of Kenya / Kenyan courts)
- **Effective date** and **"last updated" date**
- **Refund windows** and **dispute timelines** (drafted with suggested defaults — confirm operationally)

## DPA 2019 compliance checklist (for counsel + ops)
- [ ] Registered with the ODPC as a data controller (and processor where applicable)
- [ ] Privacy Policy states data collected, purposes, and **lawful basis** per purpose
- [ ] **Sensitive/PII handling** documented: CVs, ID/verification documents (stored on the private disk, access-controlled — see security work), payment identifiers
- [ ] **Data subject rights** honoured: access, rectification, erasure, objection, portability, restriction; a working request channel
- [ ] **Consent** is specific, informed, and withdrawable — esp. the job-seeker "partner review" consent and marketing email
- [ ] **Retention schedule** defined and enforced
- [ ] **Cross-border transfer** basis documented (payment processors, email, hosting, push)
- [ ] **Breach notification** process (notify ODPC/affected subjects within statutory time)
- [ ] **Processor agreements** in place (Hostinger, payment gateways, Pusher, mail, reCAPTCHA)
- [ ] Cookie/consent banner reflects the Cookie section

## Deployment (after legal sign-off)
1. Create/overwrite each as a **Custom Page** in Admin → (Pages/CMS) so each has a public URL (`/{slug}`).
2. **Footer-link** all four (the footer quick-links are CMS-managed).
3. Add a **consent reference at signup**: the user/seller signup forms should carry a checkbox like _"I agree to the [Terms of Service] and [Privacy Policy]"_ linking these pages (the user signup already has `terms_accepted` / `privacy_accepted` fields for employer mode — extend to all modes).
4. Wire the **cookie-consent banner** (spatie cookie-consent is installed) to the Cookie section.
5. Record the **effective date**; keep a changelog of material changes and re-prompt consent when required.
