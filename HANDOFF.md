# tydalworks.com handoff

> Start here in any new session (see `CLAUDE.md`). This file lives in the repo so work can continue from any computer.

**Last updated:** 2026-12-13 (site v1 built on branch `site-v1`, not live yet)

## 1. What this is
- The TydalWorks company website at **https://tydalworks.com** (the apex domain), and the master copy of the brand kit (`logos/`, `brand/`).
- TydalWorks is a family of IT products: Hub, Desk, Nodes, Pulse, ID, Flow, Atlas, Shield, Vault, Token. Each product runs at its own subdomain (`desk.tydalworks.com`, `vault.tydalworks.com` …); client workspaces run at `{slug}.tydalworks.com` and are white-label.
- Repo: `QsurfUSA/TydalWorks` (public). Product repos (TydalWorksDesk, TydalWorksVault, TydalWorksID, TydalWorksHub …) copy their own logo folder from here.

## 2. Status
- v1 written: home, products, one page per product, 404, header/footer, `.htaccess`. Previewed for the owner on 2026-12-13; **not live**.
- `tydalworks.com` still serves an old copy of the Desk app (kept as a rollback by the Desk repo's handoff) until the owner switches the web root to this repo (§5).

## 3. Decisions (owner)
- The repo root is the web root, so logos stay at `tydalworks.com/logos/<product>/...`. Logo index: `logos/README.md`; the top `README.md` describes the site.
- Header: master mark from `logos/master/` with the wordmark ("Tydal" Deep Navy bold, "Works" Tide Teal medium). Footer: master logo on Deep Navy, always. Product pages: that product's mark, app icon and lockup from `logos/<product>/`.
- Colours: `brand/colors/tydalworks-colors.css`, loaded on every page; site styles use its variables only.
- Company details are never in the repo: read at request time from `https://desk.tydalworks.com/company.json` (cached 5 minutes in the system temp folder, last good copy kept). Same rule as every TydalWorks site.
- The repo is public: no config, keys or passwords. No mention of the web host anywhere on the site.
- Owner reviews a preview of every change before it goes live.
- Product links: each product page links to `https://{product}.tydalworks.com` (that site says whether it's available or coming soon), except Token, which has no site yet (the page offers "Talk to sales").

## 4. How it's built
- Plain PHP 8 pages, no framework, no database, no JavaScript. `inc/site.php` has the product list (name, what it covers, one-line description, URL), `logo()` paths, `company()` and the header/footer.
- `.htaccess`: HTTPS redirect; `/products/<key>/` → `products/product.php?p=<key>`; 404 for hidden files (`.git` …), `inc/`, `tools/`, `*.md`; security headers with a strict CSP (no scripts); `ErrorDocument 404 /404.php`.
- Fonts are self-hosted (`assets/fonts/`, OFL).
- Local preview: `php -S 127.0.0.1:8080 tools/dev-router.php` (mirrors `.htaccess`). `TW_COMPANY_SOURCE=file:/path/company.json` to work offline (keep that file outside the repo).

## 5. Going live (owner)
The web server's folder for the apex is `~/tydalworks.com`, updated with `git checkout -- . && git pull`. Today that folder is a clone of the Desk app (the old apex copy). To switch:
1. Move the old folder aside (keep it as the rollback): `mv ~/tydalworks.com ~/tydalworks.com.desk-old`.
2. `git clone https://github.com/QsurfUSA/TydalWorks ~/tydalworks.com` (needs PHP 8 with curl, and `.htaccess` allowed).
3. Check https://tydalworks.com, a product page, `/logos/vault/TydalWorks-Vault-ocean.svg`, and that `/.git/config` and `/HANDOFF.md` answer 404.
4. Later updates: `cd ~/tydalworks.com && git checkout -- . && git pull`.
Delete the old folder only when the owner says so (the Desk handoff lists its database too).

## 6. Next steps
1. Owner reviews the v1 preview; merge PR; switch the web root (§5).
2. Product copy: the one-line descriptions in `inc/site.php` are first drafts; replace with the owner's wording.
3. Possible pages: privacy policy and terms (company details via `company()`), pricing (only when the owner gives the numbers), a "Powered by TydalWorks" page.

## 7. Session log
### 2026-12-13: site v1 (branch `site-v1`)
- Owner: the main site lives in QsurfUSA/TydalWorks with the brand kit; keep `logos/` in place, move the logo index to `logos/README.md`, new top README, Desk-style CLAUDE.md and HANDOFF.md, header from `logos/master/`, product pages from `logos/<product>/`, colours from the brand CSS, no host mention, preview before live.
- Built home, products, product pages (10), 404, `.htaccess`, dev router; fonts copied from the Vault client's `@fontsource` packages.
