# tydalworks.com: instructions for Claude sessions

Start every session by reading **`HANDOFF.md`**: what this site is, decisions already made, how it goes live and the current next steps. Then check the latest commits (`git log`) for anything newer than the handoff's "Last updated" line.

## Rules
- **Keep the handoff in the repo.** Aubre works from several computers, so nothing needed to continue may live only in a chat or a local file. Any PR that changes what's built, what's live or what's next also updates `HANDOFF.md` (next steps, session log and the "Last updated" line).
- **Show Aubre a preview before any change goes live.** Work on a branch, open a PR, share a preview (screenshots or a published preview page), and merge only after he approves.
- **This repo is public.** Never commit config files, keys, passwords, tokens or anything from a server.
- **Don't name the hosting company** anywhere on the site or in this repo; say "the web host" if you must.
- **Brand:** header uses `logos/master/`; product pages use the product's own mark and lockup from `logos/<product>/`; colors only from `brand/colors/tydalworks-colors.css`. Don't redraw, recolor or move the logo files: `logos/` stays where it is so logos keep their `tydalworks.com/logos/...` addresses. The logo index is `logos/README.md`.
- **Company details** come from Desk's `company.json` through `company()`; never type the company name, address, phone or emails into a page. Fallbacks are in `inc/bootstrap.php`.
- No Qsurf USA references. Client workspaces (`{slug}.tydalworks.com`) are white-label and are not part of this site.
- Test locally with `php -S localhost:8080 dev/router.php` before opening a PR.
- Aubre prefers concise answers and seeing working output over long explanations.
