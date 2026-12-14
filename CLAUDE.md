# tydalworks.com: instructions for Claude sessions

Start every session by reading **`HANDOFF.md`**: what the site is, decisions already made, how it's built and deployed, and the next steps (§6). Then check the latest commits (`git log`) for anything newer than the handoff's "Last updated" line.

## Rules
- **Keep the handoff in the repo.** Aubre works from several computers, so nothing needed to continue may live only in a chat or a local file. Any PR that changes what's built, what's live or what's next also updates `HANDOFF.md` (§6 next steps, §7 session log, and the "Last updated" line).
- **Show a preview before anything goes live.** Work on a branch, open a PR, publish a preview of the changed pages, and merge only when Aubre approves.
- **The repo is public.** Never commit config files, keys, passwords, or copies of the company details (name, address, phone, emails come from `https://desk.tydalworks.com/company.json`).
- **No mention of the web host** anywhere on the site or in this repo.
- **Logos:** `logos/` stays where it is (served at `tydalworks.com/logos/...`); its index is `logos/README.md`. Header uses `logos/master/`; product pages use `logos/<product>/`. Never redraw or recolour a mark.
- **Colours** come from `brand/colors/tydalworks-colors.css`; don't hard-code hex values in the site styles.
- Don't relitigate the decisions in HANDOFF §3 unless Aubre asks.
- Test locally with `php -S 127.0.0.1:8080 tools/dev-router.php` before opening a PR.
- Aubre prefers concise answers and seeing working output over long explanations.
