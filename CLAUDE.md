# CLAUDE.md

@AGENTS.md
@SOUL.md

## Claude Code specifics
- Slash commands: `/init-project` (start a new UGM project from this template) and `/audit-brand` (check work against the guideline). Both live in `.claude/commands/`.
- `project.md` is long; read only the section you need.
- Web work: use the platform profile in `profiles/` if one exists, otherwise start from `kit/` (open `kit/index.html` to see the components). Verify visually. Take desktop (1280 px) and mobile (390 px) screenshots and compare them with `observasi/ugm-ac-id/`.
- OJS 3.3: follow `profiles/ojs-3.3/README.md`; test with `profiles/ojs-3.3/docker-compose.test.yml`.
