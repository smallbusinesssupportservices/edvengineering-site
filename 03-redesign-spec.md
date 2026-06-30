# Redesign Spec — EDV Engineering

A buildable, page-by-page blueprint that applies the [research](02-research.md) to fix the
[audit](01-audit.md) issues. Follows the **Dunaway pattern** (owner-led regional firm).

> Bracketed `[…]` items are facts to confirm before launch (see README checklist). Where the
> current site is anonymous or empty, placeholder copy is provided to be swapped, not invented as fact.

---

## Brand & design system

- **Palette:** Navy `#0F2A43` (primary) · White `#FFFFFF` · Slate gray `#5A6B7B` (body) ·
  light gray `#F4F6F8` (section bands) · **accent for CTAs**: engineering orange `#E8732A`
  (or teal `#1B9C8E` — pick one, use only for buttons/links). Navy = competence/stability/trust.
- **Type:** bold geometric/grotesque sans for headlines (e.g. Inter, Archivo, or Sora);
  same family or a humanist sans for body. Strong H1>H2>H3 hierarchy.
- **Imagery:** real project photos (water tanks, treatment plants, pump stations, pipelines),
  candid field/team shots, and **drone/aerial site footage** where possible. **No generic stock.**
- **Global UI:** sticky header with persistent **"Request a Proposal"** button + **click-to-call**
  phone; repeated bottom CTA band; footer with address + phone + license info; HTTPS; mobile-first;
  <3s load; alt text on every image; one H1 per page.
- **Voice:** specific, confident, plain. Lead with the water/wastewater + Lowcountry niche.
  Kill the corporate bloat ("facilitate a comprehensive discussion…").

## Global nav
`Services · Projects · About · Contact` — with sticky **[Request a Proposal]** button and
**[(xxx) xxx-xxxx]** click-to-call. **Remove the Squarespace store/cart entirely.**

---

## HOME

**1. Hero**
- H1 (pick one direction, 6–10 words, niche-forward):
  - *"Water & wastewater engineering for the South Carolina Lowcountry."*
  - *"Licensed civil engineers moving Lowcountry water infrastructure forward."*
- Subhead: *"For over a decade, EDV Engineering has designed, permitted, and delivered water and
  wastewater systems for Lowcountry communities, utilities, and developers — from pipelines and
  pump stations to treatment plants."*
- Visual: full-bleed real project / drone shot of a SC water facility (not stock landscape).
- Primary CTA: **[Request a Proposal]** (conversion). Secondary: **[Call (xxx) xxx-xxxx]**.
- **Trust strip directly under hero:** `PE-licensed in [SC / states]` · `Since [20XX]` ·
  `ASCE · NSPE` · `[N] projects delivered`.

**2. Services grid** (3 cards, each links to a service section/page)
- **Permitting** — local, state & federal agency approvals (SCDHEC, etc.).
- **Design** — water pipelines, tanks & treatment plants; wastewater pipelines, pump stations & treatment plants.
- **Construction Administration** — bidding, construction administration, and on-site observation.
- One line each + an icon/photo; service-specific CTA on each.

**3. Featured Projects** (the conversion engine — 3–6 cards)
- Each: real photo + project name + location + one-line **challenge → solution → result**.
- Placeholder example: *"[Town] Wastewater Pump Station — replaced an aging lift station serving
  [N] homes; designed and permitted in [N] months, delivered under budget."*
- Filter/tag by type (water / wastewater / permitting) if enough projects exist.

**4. "By the numbers" band** (navy section, big figures)
- `[10]+ years` · `[N] projects delivered` · `[N] communities served` · `Licensed in [SC]`.

**5. Social proof**
- Named municipal/utility/developer clients (logos or text) + 1–2 short testimonials placed
  *next to* a CTA. Society/award badges (ASCE, NSPE, ACEC) if applicable.

**6. About / owner teaser**
- Short firm story + **owner headshot** + name/credential, linking to full About.
- *"EDV Engineering was founded by [Owner Name], PE, to bring senior-level water and wastewater
  engineering directly to Lowcountry communities."* → **[Meet the team]**.

**7. Bottom CTA band**
- Repeat **[Request a Proposal]** + phone + address + service-area line ("Serving the SC Lowcountry").

**Footer:** address · phone · email · PE license/firm registration # · ASCE/NSPE · nav · social · ©.

---

## SERVICES

Intro line, then a section per service with concrete scope, a representative project thumbnail,
and a service-specific CTA (**[Request a Water/Wastewater Proposal]**).

- **Permitting** — agencies handled (SCDHEC, USACE, local), typical approvals, how EDV de-risks the permit path.
- **Design** — water: pipelines, storage tanks, treatment plants. wastewater: pipelines, pump
  stations, treatment plants. Note modeling/QA approach in plain language.
- **Construction Administration** — bidding support, construction administration, field observation/inspection.

Each section: scope bullets + 1 real project example + CTA. Resolve the positioning conflict —
**water/wastewater is the focus**; only list transportation/commercial if it's genuinely offered.

---

## PROJECTS

Filterable grid of mini case studies (this is what buyers scan for their own project type).
Each project page/card: hero photo(s), location, client type, EDV's role, scope/scale, and the
**challenge → solution → result** narrative. Aim for 6+ at launch; even 3 real ones beats zero.

---

## ABOUT

1. **Firm story** — founding year, why started, the Lowcountry water/wastewater focus, what makes
   EDV different (senior-level attention, local agency relationships, niche depth).
2. **Owner/principal bio** — full bio + **professional headshot** + PE credential + states licensed.
   See [04-owner-bio-placeholder.md](04-owner-bio-placeholder.md).
3. **Team** (if any) — consistent headshots + 50–100-word bios on one template.
4. **Credentials & affiliations** — PE license/firm registration #, ASCE/NSPE/ACEC, certs, insurance/bonding.
5. CTA band.

---

## CONTACT

Fix the single biggest conversion gap. Provide **multiple** paths:
- **Phone (click-to-call)** + **email** + **physical/mailing address** + **business hours** + map.
- Short inquiry form: name, company, email, phone, project type (water/wastewater/permitting),
  message. Replace bloated CTA copy with a plain ask: *"Tell us about your project and we'll get back
  to you within one business day."*
- Service-area line +, ideally, a **Google Business Profile** link (also create one — currently none exists).

---

## Pre-launch technical checklist
- [ ] Real photos replace **all** placeholder images.
- [ ] Unique title tag + meta description per page (lead with "water & wastewater civil engineering, SC Lowcountry").
- [ ] Alt text on every image; one H1 + logical H2/H3 per page.
- [ ] Phone number + address present in header, contact, and footer.
- [ ] PE license / firm registration # displayed (footer + About).
- [ ] Remove Squarespace store/cart artifact.
- [ ] HTTPS, mobile-responsive, <3s load verified.
- [ ] Create & link Google Business Profile; submit to relevant directories for local SEO.
- [ ] Consistent positioning across all pages (water/wastewater focus).

## Build options (next pass, when you choose to build)
- **Fastest credible:** rebuild *within Squarespace* — the skeleton is fine; this plan is mostly a
  content + structure fix. Cheapest path to "not flat."
- **More control / SEO headroom:** static **Astro** or **Next.js** site in this folder, deployed to
  Netlify/Vercel/Hostinger. Recommended if you want the project portfolio and speed to scale.
- Either way, the section blueprint above is the build target.
