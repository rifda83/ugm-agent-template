---
description: Audit the current UGM project against the brand guideline and report violations
---

Audit this project against the UGM visual identity. Scope: $ARGUMENTS (default: the whole project).

1. Run `python scripts/check_brand.py` and record the result.
2. Search the project code for hard-coded colours outside `brand/tokens.css` (`#RRGGBB`, `rgb(`), font families other than the `--ugm-font-*` stacks, and any logo or lambang image not taken from `assets/`. Compare suspicious images with the files in `assets/logo/` (size ratio, colour).
3. For web output: open the pages, take screenshots at 1280 px and 390 px, and check them against `brand/logo-usage.md` and `observasi/ugm-ac-id/`. Run axe-core (tags wcag2a, wcag2aa, wcag21a, wcag21aa) on each page; report every violation.
4. Go through `validation/brand-checklist.md` item by item.

Report as a table: item, status (OK / FAIL / NOT CHECKED), evidence (file:line or screenshot), fix. Put FAIL items first. Do not fix anything unless the user asks.
