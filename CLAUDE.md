# tydalworks.com: instructions for Claude sessions

Start every session by reading **`HANDOFF.md`** (what this site is, decisions made, how it goes live, next steps), then check `git log` for anything newer than its "Last updated" line.

## Rules
- **This repo is public.** Never commit config, `.env`, keys, tokens, passwords, server names, usernames or paths. Keep hosting details out of every file.
- **Don't name the hosting provider** anywhere on the site or in this repo.
- **Show Aubre a preview before anything goes live.** Work on a branch, build a preview (`php tools/build_preview.php <dir>`), publish it for review, and merge to `main` only after he approves.
- **Keep `logos/` where it is.** Its files are served at `tydalworks.com/logos/...` and linked from other products and emails; don't move or rename them. The logo index is `logos/README.md`.
- Use the brand files as they are (no redrawing or recoloring). Header uses `logos/master/`; product pages use `logos/<slug>/` and its lockup. Colors come from `brand/colors/tydalworks-colors.css`.
- Product copy and status live in `inc/products.php`; don't hardcode product details in pages.
- Keep the handoff in the repo: any PR that changes what's built, what's live or what's next updates `HANDOFF.md` (§5 next steps, §6 session log, "Last updated").
- Check with `php -l` on changed PHP files and a look at the preview at desktop and phone widths.
- Aubre prefers concise answers, seeing working output, and no em dashes in copy.
