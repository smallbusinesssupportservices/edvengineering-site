#!/usr/bin/env python3
"""Generate the web logo assets for both EDV Engineering marks.

Two sources, two different problems:

  brand/edv-logo-source.png  the firm's existing wordmark. FULLY OPAQUE — the
                             mark is composited onto solid white, so real
                             transparency has to be recovered per pixel.
  brand/edv-logo-offer.png   the proposed blueprint mark. Already RGBA with
                             correct alpha, so it only needs trim + resize.

Each produces a pair: the original ink for light surfaces, and a flat white
knockout for the navy footer.

Run from the repo root:  python3 tools/make-logo-assets.py
Outputs are committed, so this never has to run on the deploy host.
"""

from __future__ import annotations

from dataclasses import dataclass
from pathlib import Path
from typing import Callable

from PIL import Image

REPO_ROOT = Path(__file__).resolve().parent.parent
BRAND_DIR = REPO_ROOT / "brand"
OUT_DIR = REPO_ROOT / "public_html" / "assets" / "img" / "logo"

WHITE = (255.0, 255.0, 255.0)

# The only three colors the wordmark is drawn with: glyph keyline, glyph fill,
# and a small highlight. Every non-white pixel of that source is one of these
# blended with the white background.
WORDMARK_INKS = ((0x00, 0x00, 0x00), (0x3D, 0x85, 0xC6), (0xCF, 0xE2, 0xF3))

# Coverage below this is encoder noise in the white field, not real ink.
ALPHA_NOISE_FLOOR = 3
# Coverage at or above this counts as ink when computing the trim box.
ALPHA_TRIM_FLOOR = 8

VariantBuilder = Callable[[Image.Image], "tuple[Image.Image, Image.Image]"]


@dataclass(frozen=True)
class LogoSpec:
    """One source mark and everything needed to turn it into web assets."""

    name: str
    source: Path
    build: VariantBuilder
    # Guards against a swapped or re-exported source silently shipping a
    # miscropped logo. Both values were measured from the actual file.
    expected_size: tuple[int, int]
    expected_box: tuple[int, int, int, int]
    output_width: int
    ink_name: str
    white_name: str


def unblend_from_white(pixel: tuple[int, int, int]) -> tuple[tuple[int, int, int], int]:
    """Recover (pure_ink_rgb, alpha) from a pixel composited over white.

    Each source pixel is ``P = a*C + (1-a)*W`` for some ink ``C``. Project P
    onto every candidate segment W->C and keep the ink with the smallest
    residual; the projection parameter is the ink's coverage.

    Returning the *pure* ink rather than the source pixel is what keeps edges
    clean on dark backgrounds. Storing the source RGB would bake white
    contamination into every anti-aliased pixel, which is exactly the pale halo
    that shows up when a keyed-out logo is composited over navy.
    """
    best_error = None
    best_ink = WORDMARK_INKS[0]
    best_coverage = 0.0

    for ink in WORDMARK_INKS:
        delta = [ink[i] - WHITE[i] for i in range(3)]
        length_sq = sum(d * d for d in delta)
        projection = sum((pixel[i] - WHITE[i]) * delta[i] for i in range(3)) / length_sq
        coverage = min(1.0, max(0.0, projection))
        error = sum((pixel[i] - (WHITE[i] + coverage * delta[i])) ** 2 for i in range(3))
        if best_error is None or error < best_error:
            best_error, best_ink, best_coverage = error, ink, coverage

    alpha = int(best_coverage * 255 + 0.5)
    return best_ink, (0 if alpha < ALPHA_NOISE_FLOOR else alpha)


def knockout(image: Image.Image) -> Image.Image:
    """Same silhouette, every ink forced to white. For dark surfaces."""
    white = Image.new("RGBA", image.size, (255, 255, 255, 0))
    white.putalpha(image.getchannel("A"))
    return white


def build_from_opaque_white(source: Image.Image) -> tuple[Image.Image, Image.Image]:
    """Key out the white background of a flattened source."""
    rgb = source.convert("RGB")
    width, height = rgb.size
    ink_pixels = bytearray(width * height * 4)

    for index, pixel in enumerate(rgb.getdata()):
        ink, alpha = unblend_from_white(pixel)
        offset = index * 4
        ink_pixels[offset:offset + 4] = bytes((*ink, alpha))

    ink_variant = Image.frombytes("RGBA", (width, height), bytes(ink_pixels))
    return ink_variant, knockout(ink_variant)


def build_from_transparent(source: Image.Image) -> tuple[Image.Image, Image.Image]:
    """Source already carries correct alpha — nothing to recover.

    Pixels hidden behind alpha=0 still hold stale RGB from the export, but the
    premultiplied downscale multiplies them by zero, so they never reach the
    output.
    """
    ink_variant = source.convert("RGBA")
    return ink_variant, knockout(ink_variant)


def ink_bounding_box(image: Image.Image) -> tuple[int, int, int, int]:
    """Tight box around pixels whose coverage clears the trim floor."""
    mask = image.getchannel("A").point(lambda a: 255 if a >= ALPHA_TRIM_FLOOR else 0)
    box = mask.getbbox()
    if box is None:
        raise ValueError("source contains no ink — is it blank?")
    return box


def downscale(image: Image.Image, target_width: int) -> Image.Image:
    """Resize in premultiplied-alpha space.

    Straight-alpha averaging pulls the RGB of fully transparent pixels into the
    edges, which reintroduces the halo the keying just removed.
    """
    target_height = round(image.height * target_width / image.width)
    premultiplied = image.convert("RGBa").resize(
        (target_width, target_height), Image.LANCZOS
    )
    return premultiplied.convert("RGBA")


def save(image: Image.Image, path: Path) -> int:
    """Write IHDR/IDAT/IEND only — no inherited gAMA, EXIF, or background chunk.

    A non-1.0 gamma carried over from the source would make the rendered logo
    blue disagree with the CSS --brand token.
    """
    clean = Image.new("RGBA", image.size)
    clean.putdata(list(image.getdata()))
    clean.save(path, "PNG", optimize=True, compress_level=9)
    return path.stat().st_size


LOGOS: tuple[LogoSpec, ...] = (
    LogoSpec(
        name="original",
        source=BRAND_DIR / "edv-logo-source.png",
        build=build_from_opaque_white,
        expected_size=(729, 285),
        expected_box=(16, 16, 704, 272),
        output_width=344,          # 2x the 56px header / 64px footer sizes
        ink_name="edv-wordmark.png",
        white_name="edv-wordmark-white.png",
    ),
    LogoSpec(
        name="offer",
        source=BRAND_DIR / "edv-logo-offer.png",
        build=build_from_transparent,
        expected_size=(1536, 1024),
        expected_box=(246, 84, 1288, 694),
        output_width=304,          # 2x the 76px header / 88px footer sizes
        ink_name="edv-offer.png",
        white_name="edv-offer-white.png",
    ),
)


def generate(spec: LogoSpec) -> None:
    source = Image.open(spec.source)
    if source.size != spec.expected_size:
        raise SystemExit(f"{spec.name}: expected source {spec.expected_size}, got {source.size}")

    ink_variant, white_variant = spec.build(source)

    box = ink_bounding_box(ink_variant)
    if box != spec.expected_box:
        raise SystemExit(f"{spec.name}: expected ink box {spec.expected_box}, got {box} — source changed?")

    for variant, name in ((ink_variant, spec.ink_name), (white_variant, spec.white_name)):
        final = downscale(variant.crop(box), spec.output_width)
        size = save(final, OUT_DIR / name)
        print(f"  {name:26} {final.width}x{final.height}  {size:,} bytes")


def main() -> None:
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    for spec in LOGOS:
        print(f"{spec.name} ({spec.source.name})")
        generate(spec)


if __name__ == "__main__":
    main()
