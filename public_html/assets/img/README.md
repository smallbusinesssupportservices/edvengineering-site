# Image drop-in guide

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
