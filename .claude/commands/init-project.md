---
description: Start a new UGM project from this template (pick platform, copy the profile, set identity)
---

Set up a new UGM project from this template. Request: $ARGUMENTS

1. Ask (one question at a time, only what is missing): platform (OJS 3.3 / WordPress / Moodle / Laravel / other), the unit or journal name, and the interface language.
2. Create the application in a subfolder of this template (default `aplikasi/`); keep the template files at the root. If the framework scaffolding writes its own `CLAUDE.md`/`AGENTS.md`, replace them with a pointer to the root `AGENTS.md`. If a profile exists in `profiles/<platform>/`, follow its README exactly. Otherwise copy `kit/` into the project and follow `kit/README.md` (it lists where the header/footer go per framework).
3. Use `brand/tokens.css` and files from `assets/logo/` as they are. Unit/journal name appears as text next to the UGM logo; do not compose a lock-up logo.
4. Fill in what the platform needs from the user (journal title, footer address, contact) and leave clear TODO markers for anything unknown.
5. Finish with `python scripts/check_brand.py`, desktop and mobile screenshots, and `validation/brand-checklist.md`. Report what was done and what still needs input.
