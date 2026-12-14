# tydalworks.com: instructions for Claude sessions

Start every session by reading **`HANDOFF.md`**: what this site is, decisions already made, how it's built and published, and the current next steps (§6). Then check the latest commits (`git log`) for anything newer than the handoff's "Last updated" line.

## Rules
- **Keep the handoff in the repo.** Aubre works from several computers, so nothing needed to continue may live only in a chat or a local file. Any PR that changes what's built, what's live or what's next also updates `HANDOFF.md` (§6 next steps, §8 session log, and the "Last updated" line).
- **Preview before anything goes live.** Work on a branch, build, and show Aubre a preview (screenshots or a published preview page) before merging. Merge only after he approves.
- **This repository is public.** Never commit config files, keys, tokens, passwords, server names, account names or internal addresses.
- **Never name the web host** anywhere: not on the site, in the docs, in commit messages or in PR text.
- **Keep `logos/` where it is.** Its paths are public URLs (`tydalworks.com/logos/...`) that other TydalWorks sites and emails use. The logo index lives in `logos/README.md`.
- **Brand:** header uses `logos/master/`; product pages use the product's own mark and lockup from `logos/<product>/`; colors only from `brand/colors/tydalworks-colors.css`. Use the logo files as they are.
- **Company details** (name, address, phone, emails) come only from https://desk.tydalworks.com/company.json via `assets/company.js`. Never type them into a page.
- **TydalWorks only:** no other company or IT-services business names anywhere on the site.
- Pages are generated: edit `tools/build.py` and `assets/site.css`, run `python3 tools/build.py`, commit source and HTML together.
- Aubre prefers concise answers and seeing working output over long explanations.
