# Image drop-in guide

## Logo (`logo/`) — already in place

Two marks ship. The site serves the firm's **existing** wordmark by default so it reads as
familiar; the proposed mark is available on demand.

| File | Variant | Notes |
|------|---------|-------|
| `logo/edv-wordmark.png` | `original` — light surfaces | 344×128, 2.69:1. Displayed 56px tall (42px mobile). |
| `logo/edv-wordmark-white.png` | `original` — navy footer | 344×128, flat white knockout. 64px tall. |
| `logo/edv-offer.png` | `offer` — light surfaces | 304×178, 1.71:1. Displayed 76px tall (58px mobile) — it is squarer and carries fine blueprint linework, so it needs the extra height to stay legible. |
| `logo/edv-offer-white.png` | `offer` — navy footer | 304×178, flat white knockout. 88px tall. |

### Switching between them

`inc/config.php` sets the default via `'logo' => 'original'`. To switch a single visitor without
touching the file, append `?logo=offer` to any URL — it applies site-wide and sticks in a cookie
as you click through. `?logo=original` switches back. Unknown values fall back to the default.

The cookie lasts 30 days, so if you preview the proposed mark on the machine you later demo on,
load `?logo=original` once before the meeting.

Per-variant sizing lives in `assets/css/style.css` under `:root.logo-offer`, driven by the
`--header-h` / `--brand-h` / `--brand-footer-h` tokens. Adding a third mark means one entry in the
`logos` registry, one spec in the generator, and one `:root.logo-<key>` block.

### Regenerating

All four are built by `tools/make-logo-assets.py` from `brand/edv-logo-source.png` (the firm's
original, which has an **opaque white background**) and `brand/edv-logo-offer.png` (already
transparent). To regenerate after replacing a source:

```bash
python3 tools/make-logo-assets.py     # requires Pillow
```

For the opaque source the script recovers true transparency by inverting the white compositing per
pixel rather than keying on brightness, so the glyphs stay fully opaque and the edges carry no pale
halo over dark backgrounds. Both sources are then trimmed and downscaled in premultiplied-alpha
space, which is what keeps the knockouts free of fringing on navy. Each spec asserts its source
dimensions and ink bounding box and fails loudly if either changed.

Bump `asset_ver` in `inc/config.php` after regenerating, or browsers will serve the cached copies.

## Photos — still needed

The site renders gradient/labeled placeholders wherever a real photo belongs. Drop real images
here with these names and the placeholders are replaced by editing the noted CSS/markup.

| File | Used for | How to wire it |
|------|----------|----------------|
| `hero.jpg` | Homepage hero background (1920×1080, real project / drone shot) | In `assets/css/style.css`, `.hero` — uncomment the `url('/assets/img/hero.jpg')` background line. |
| `owner.jpg` | Owner headshot (square, ≥1000px) | In `style.css` `.headshot`, set `background: url('/assets/img/owner.jpg') center/cover;` and remove the `.ph` span in `about.php` / `index.php`. |
| `projects/*.jpg` | Project card thumbnails (4:3) | In `style.css` `.project .thumb`, set the per-project background image; remove the `.ph` span. |
| `services/*.jpg` | Service-section photos (4:3) | Replace the `.headshot` placeholder blocks in `services.php`. |

**Photography rules (from the research):** real, named project photos + candid field/team shots +
drone/aerial site footage. **No generic stock** — it's the #1 tell of a low-trust site. Shoot all
team headshots in one consistent style. Add descriptive `alt` text to every image.
