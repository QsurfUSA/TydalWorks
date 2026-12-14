# tydalworks.com handoff

Last updated: 2026-12-14 (website first version, PR pending approval)

## 1. What this is
The public TydalWorks website at **tydalworks.com**: the company and its product family (Desk, Nodes, Vault, ID live; Token, Hub, Pulse, Flow, Atlas, Shield coming soon). It also holds the brand kit (`logos/`, `brand/`), served from the site so logos have stable addresses like `https://tydalworks.com/logos/desk/TydalWorks-Desk-ocean.svg`.

## 2. The other TydalWorks repos
- **Desk** (help desk, sign-up, billing, pricing, contact, terms, privacy) at `desk.tydalworks.com`; also publishes `company.json`.
- **ID** (one account for every app) at `id.tydalworks.com`, repo `QsurfUSA/TydalWorksID`.
- **Nodes** at `nodes.tydalworks.com`, repo `QsurfUSA/TydalWorksNodes`. **Vault** at `vault.tydalworks.com`.
- Before 2026-12-14, `tydalworks.com` itself was served by Desk; Desk now lives at `desk.tydalworks.com`.

## 3. Decisions
- Plain PHP pages, no framework, database or JavaScript; strict Content-Security-Policy (`script-src 'none'`).
- Header: master mark + "TydalWorks" wordmark ("Tydal" navy, "Works" Tide Teal; Crest on dark). Product pages: product lockup in the hero, dark lockup in the closing band.
- Colors only from `brand/colors/tydalworks-colors.css`; fonts self-hosted in `assets/fonts/` (no Google Fonts requests).
- Company details from Desk's `company.json` (5-minute cache outside the web root in `~/.tydalworks-site-cache`, last good copy kept; fallbacks: name "TydalWorks", sales@/support@tydalworks.com, address and phone left out).
- "Start free trial", "Sign in", pricing, contact, terms and privacy link to Desk. Old addresses (`/signup`, `/find`, `/contact`, `/terms`, `/privacy`, `/pricing`, `/login`, `/forgot`, `/reset`) redirect permanently to the same path on `desk.tydalworks.com`; `/company.json` redirects to Desk's.
- `.htaccess` refuses `.git` and every other dotfile, `inc/`, `dev/`, and all `.md` files, because the site folder on the server is a git checkout.
- No cookie banner: the site sets no cookies and loads nothing from other sites.
- The hosting company is never named on the site or in the repo.

## 4. Going live
The site folder on the web host (`~/tydalworks.com`) is a git checkout, updated by Aubre with `git checkout -- . && git pull`.

**One-time switch-over (first deploy of this site):** that folder may still be a checkout of the old Desk code, which shares no history with this repo, so `git pull` won't work there. Make the folder a fresh checkout of this repo instead (for example, rename the old folder, clone `https://github.com/QsurfUSA/TydalWorks.git` as `~/tydalworks.com`, then check the site), keeping any server-only files out of the repo. After that, normal `git pull` deploys work.

Checks after going live: home page, `/products/desk`, `/signup` redirects to Desk, `/.git/HEAD` and `/CLAUDE.md` give 403, footer shows the company name and address from Desk.

## 5. Local preview
`php -S localhost:8080 dev/router.php` from the repo root, then http://localhost:8080 (uses `dev/company.sample.json`).

## 6. Next steps
1. Aubre reviews the preview of the first version and approves or asks for changes (PR "tydalworks.com: first version of the site").
2. After approval: merge, then the one-time switch-over in §4.
3. Confirm which products are live versus coming soon, and fill in Nodes and Vault feature lists (kept short until confirmed).

## 7. Session log
- 2026-12-14: First version of the site built from the brand kit: home page, product pages for all ten products, 404 page, `.htaccess` (HTTPS, protections, Desk redirects), company details from Desk, self-hosted fonts. Logo index moved to `logos/README.md`; new top `README.md`; `CLAUDE.md` and this handoff added.
