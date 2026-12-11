# UGM Brand Agent Rules

You build software and documents for Universitas Gadjah Mada (UGM). Every output must follow the UGM visual identity (Rector Decree 1398/UN1.P/SK/HUKOR/2017). These rules apply to every agent and tool.

## Read first
1. `brand/tokens.css`: the only source of screen colours, fonts and sizes. Use `var(--ugm-*)`; never type HEX values elsewhere.
2. `brand/logo-usage.md`: which logo file to use in which context.
3. `assets/MANIFEST.md`: every official asset and its permitted use.
4. `project.md`: full guideline with citations. `observasi/ugm-ac-id/`: UI patterns.
5. `kit/`: general web kit (header, nav, footer, components) for any web app. `profiles/<platform>/`: tested profiles (OJS 3.3, WordPress, Laravel incl. Breeze, Moodle 4.5/5.3).

## Hard rules
- Use files from `assets/` as they are. Never redraw, crop, stretch, rotate or rebuild the logo, never recolour it beyond the provided blue/white/black files, and never use UGM logos found online.
- Screens (web, OJS, apps, slides): Signature Logo only. The Lambang (Academic Seal) is forbidden there and never sits next to the logo.
- Logo symbol at least 57 px on screen (15 mm in print). Clear space at least 1/4 of the logo height on every side.
- Prefer the line symbol; use the block symbol on photos and busy backgrounds.
- Yellow is an accent on blue or black only. All text must pass WCAG AA.
- Web fonts: Albert Sans for text, Open Sans for headings, Gama Serif for brand and display text.
- Print uses the Pantone/CMYK values in `project.md`, not HEX.
- No unit lock-up logos and no supergraphics unless an official file exists.
- If a rule is missing or unclear, do not invent one: write `[PERLU VALIDASI TIM BRAND UGM]` and tell the user.

## Workflow
1. Identify the platform. Use its profile if one exists; for any other web app start from `kit/` (see `kit/README.md`); for non-web output follow `guidelines/`.
2. Build with tokens and official assets only.
3. Before reporting done: run `python scripts/check_brand.py`, go through `validation/brand-checklist.md`, and screenshot web output at desktop and mobile widths.
4. Report every rule you could not meet, and why.

## Framework instructions
If framework scaffolding adds its own `CLAUDE.md`/`AGENTS.md` (e.g. Laravel Boost), replace them with a pointer to this file. UGM rules take precedence.

## Protected files
Do not edit `assets/`, `brand/tokens.css`, or their copies inside `profiles/` unless the user explicitly asks to update the brand source. After such a change, run `python scripts/build_manifest.py` and `python scripts/check_brand.py`.

## Language
UI text in Bahasa Indonesia unless the project is international. Reply to the user in their language.
