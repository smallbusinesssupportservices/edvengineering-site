# EDV Engineering — Website Redesign Plan

A research-backed plan to take **edvengineering.com** from a flat, unfinished Squarespace
shell to a modern, trust-provoking site for a Lowcountry South Carolina civil engineering
firm specializing in water & wastewater infrastructure.

## The site (PHP / HTML)

A working PHP site lives in [`public_html/`](public_html/) — built from the spec below.

```bash
php -S 127.0.0.1:8799 -t public_html   # then open http://127.0.0.1:8799
```

- All swappable content (phone, address, PE license, services, projects, owner bio) lives in
  one file: [`public_html/inc/config.php`](public_html/inc/config.php). Edit the `[…]` placeholders.
- Shared layout in `inc/header.php` / `inc/footer.php`; styles in `assets/css/style.css`.
- Real photos go in `assets/img/` — see [that folder's README](public_html/assets/img/README.md).
- Pages: Home, Services, Projects, About, Contact (with a working, validated PHP form + honeypot).
  The form uses PHP `mail()`; swap for SMTP/PHPMailer on the production host.

## Docs (the plan behind the build)
1. [01-audit.md](01-audit.md) — production-readiness review of the current live site.
2. [02-research.md](02-research.md) — civil-engineering industry trust markers & web conventions.
3. [03-redesign-spec.md](03-redesign-spec.md) — page-by-page blueprint (hero, CTAs, sections, bio).
4. [04-owner-bio-placeholder.md](04-owner-bio-placeholder.md) — drop-in placeholder bio + headshot brief.

## The one-line diagnosis
The site doesn't feel flat because the template is *dated* — it feels flat because it's
**empty**: placeholder images in production, an anonymous owner, zero credentials, no proof
of work, and no phone number. The fix is content + credibility, structured the way buyers in
this industry expect.

## What you'll need to supply to build it
- Owner's real name, PE license #, and the states the firm is licensed in
- A professional headshot (and ideally a consistent set for any team members)
- 3–6 real project photos with names/locations (water tank, treatment plant, pump station, etc.)
- A business phone number and physical/mailing address
- Founding year and any named municipal/institutional clients you can list
- Society memberships (ASCE / NSPE / ACEC) and any awards/certs
