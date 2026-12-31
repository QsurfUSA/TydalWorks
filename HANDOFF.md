# tydalworks.com: Session Handoff

> Start here in any new session (see `CLAUDE.md`). This file lives in the repo so work can continue from any computer.
>
> **Last updated:** 2026-12-31 (Pulse, Flow, Atlas and Shield marked "Coming soon")

## 1. What this is
The public company site for **TydalWorks**, Aubre's SaaS company (IT service management for MSPs and IT teams). It introduces the product family and sends people to the products themselves (Desk today at desk.tydalworks.com).

The same repo is the **master brand kit**: `logos/<product>/` for every product (index in `logos/README.md`) and `brand/` for colors, the brand guide and the product family sheet. Product repos copy their logo folder from here.

## 2. Decisions made
- **Logos stay at `logos/`** so they are served at `tydalworks.com/logos/...`. The web directory is therefore the repo root, and `.htaccess` blocks `inc/`, `tools/`, `.git` and `*.md`.
- **Header:** master mark (`logos/master/`) with the "Tydal" (Deep Navy, bold) "Works" (Tide Teal, medium) wordmark in Space Grotesk. Footer: master mark, dark version, on Deep Navy.
- **Product names** in text use `pname()` in `inc/site.php`: "Tydal" ink bold, "Works" Tide Teal (Crest on navy), product name ink (white on navy), never teal. Footer product links are white.
- **Product pages** (`/products/<slug>/`): the product's ocean lockup in the hero, app icon in the navy band, product favicon.
- **Colors** come from `brand/colors/tydalworks-colors.css`; fonts are Space Grotesk and Inter from Google Fonts.
- **Plain PHP**, no framework, database, config file or build step. All product content is in `inc/products.php`.
- **Tagline:** "IT software that keeps you ahead of the swell." (from the product family sheet).
- **Pages:** home, Products, Solutions, Pricing, Security, About, Contact, twelve product pages, 404, `/sitemap.xml`. Product cards show "Explore <Product>" and products are grouped by category (Service management, Monitoring & management, Identity & security, Platform) instead of an "Available now" label.
- **Pricing page shows no prices.** Prices live in the platform admin; the page explains per-technician billing and links to `desk.tydalworks.com/pricing`. The plan lists on the page (what is included or an add-on per plan) are a draft for Aubre to check.
- **Terms, privacy and the contact form** link to Desk (`/terms`, `/privacy`, `/contact`); no copies here.
- **Product status (Aubre, 2026-12-13):** build with every product available; he decides before go-live which ones to switch to `soon` in `inc/products.php`. Available products link to their own site (`url`, default `https://<slug>.tydalworks.com/`); Desk also has trial and sign-in links to desk.tydalworks.com. `soon` shows "Coming soon" plus an email to sales@.
- **Company details** (legal name, phone, mailing address, sales and support emails) are never typed into this repo. They come from admin.tydalworks.com > Settings > Company details, which Desk publishes at `https://desk.tydalworks.com/company.json` (admin.tydalworks.com sends other paths to desk). `inc/company.php` fetches it server-side, keeps the last good copy in `cache/` (gitignored and blocked) for an hour, and keeps showing that copy if Desk is down. Phone and address are left off when blank; emails fall back to sales@ and support@. No city or address is hardcoded.
- **Sign in** in the header goes to `https://desk.tydalworks.com/find`.
- No hosting provider is named anywhere in the site or repo; no server details in this public repo.
- Every change gets a preview for Aubre before it goes live.

## 3. Files
See `README.md` for the file map and how to run locally.

## 4. Going live (done 2026-12-14)
**Live since 2026-12-14.** The old Desk copy was renamed to `~/tydalworks.com-old-desk`, this repo cloned into `~/tydalworks.com`, the web directory set to `tydalworks.com` (repo root), and the Cloudflare cache purged for tydalworks.com and www. Checked: every page 200; `/README.md`, `/inc/`, `/.git/HEAD`, `/cache/`, `/tools/`, `/products/nope/`, `/pricing.php` 404; company details load from the admin. **Rollback:** set the web directory back to `tydalworks.com-old-desk/public`.

**Updating the live site (automatic since 2026-12-14):** qsvr1's `twdeploy` deploys it as site `www`, like the product sites: every push to `main` is picked up within about a minute and deployed through a forced-command SSH key that only runs `cd ~/tydalworks.com && git checkout -- . && git pull --ff-only && sh deploy/post-deploy.sh` (`deploy/post-deploy.sh` creates `cache/` and fails if a PHP file has a syntax error), then a smoke test (`/`, `/products/`, `/pricing/`, `/contact/` 200; `/README.md`, `/inc/site.php`, `/.git/HEAD`, `/deploy/post-deploy.sh` not 200). Check with `twdeploy status` on qsvr1 (log `~/twdeploy/logs/www.log`); redeploy with `twdeploy run www`; manual fallback only if qsvr1 is down: run the same command on the server. Repo read access is a read-only deploy key titled "twdeploy qsvr1 (www, read-only)". Each deploy posts a `deploy/www` commit status and a GitHub deployment (qsvr1's "qsvr1 deploy checks" token covers this repo since 2026-12-14). Every image and stylesheet link on the site carries `?v=<file time>` (`u()` in `inc/site.php`), so a changed logo or stylesheet reaches browsers and Cloudflare right after a deploy. Purge the Cloudflare cache for tydalworks.com only when logos change, for other sites and emails that link to `/logos/...` without a version.

Original plan, kept for reference:
Production updates are done on the server with `git checkout -- . && git pull` in the site's folder, never by uploading files.

The apex tydalworks.com currently still serves the **old copy of the Desk app**, kept as a rollback. That folder is a clone of the Desk repo under its old name `QsurfUSA/tydalworks`, a name this repo now uses, so a `git pull` there must not be run: it would try to merge this repo into the old app. First switch-over:
1. Keep the old copy: rename its folder (for example to `tydalworks.com-old-desk`) rather than deleting it.
2. Clone this repo (`main`) into the site folder.
3. In the hosting panel, set the site's web directory to the repo root (the folder itself, not `/public`).
4. Make sure the site folder can write `cache/` (it creates it), then check: `/`, `/cache/company.json` returns 404, `/products/desk/`, `/logos/master/TydalWorks-Master-ocean.svg` return 200; `/README.md`, `/inc/site.php`, `/.git/HEAD`, `/products/nope/` return 404.
5. Purge the Cloudflare cache for tydalworks.com.

After that, each approved change is merged to `main` and pulled on the server (or wired into the qsvr1 deploy runner like the product sites).

## 5. Next steps
- Aubre to review all copy, especially features and FAQ for products not yet built, the plan lists on Pricing and the Security page claims.
- Aubre to pick which products stay available before go-live, and confirm each product's address (`url`); review the copy in `inc/products.php` and the "Why TydalWorks" claims.
- Delete `~/tydalworks.com-old-desk` once it is no longer needed as a rollback (owner's call).

## 6. Session log
- **2026-12-31:** Pulse, Flow, Atlas and Shield switched to `soon` in `inc/products.php` (Aubre's decision), because their own addresses have no page yet. TydalWorks Hub links these four to their pages here. When one launches, set it back to `live` here and remove `'live' => false` from `app/Data/products.php` in QsurfUSA/TydalWorksHub.
- **2026-12-31:** TydalWorks Insights now uses the standard tag with `data-mode="basic"` (website 9) in the shared `<head>` (`inc/site.php`), so every page is counted: before a cookie choice, page views only with no cookie; Accept sends `allowAll` (same visit continues, `_ti_id.9` cookie); Reject, Analytics turned off, or a Global Privacy Control signal sends `stopAll` (nothing counted, cookie removed). `assets/insights-choice.js` (loaded just before the tag) applies a saved choice before Insights starts, so a returning visitor who rejected is never counted; `assets/consent.js` sends later changes. `assets/insights-load.js` (consent-only loading) is gone. Tag only on tydalworks.com / www (`tw_insights_on()`), never on a preview, local copy or client workspace; `/sitemap.xml` is not a page and has none. Cookie notice wording explains basic counting. Goes live only after Desk's Privacy Policy update (QsurfUSA/TydalWorksDesk, branch `privacy/insights-basic-counting`). Checked in Chromium with the real `insights.js` and captured hits: no choice, Accept, Reject, GPC, and turning Analytics off later.
- **2026-12-31:** TydalWorks Insights (web analytics) added: `inc/products.php` (Monitoring & management, https://insights.tydalworks.com/, trend animation on its page), the home and Products copy, and a Pricing question, because Insights is priced by actions and not per technician. Go live after the Insights landing page is live, since the product links go there.
- **2026-12-30:** Brand kit v4.5: Insights logo (trend line through the bars), app icon, PNGs, favicon, lockups and trend animation in `logos/insights/`; the product family sheet shows 12 products.
- **2026-12-30:** Cookie notice, "Cookie settings" in the footer and TydalWorks Insights (website 9), which loads only after Accept and only on tydalworks.com. It must go live after Desk's Privacy Policy update. The notice lists only the cookies this site has (necessary and analytics). Never widen `tw_consent` to all of tydalworks.com: client workspaces live under that name.
- **2026-12-15:** Kit v4.3's new Sign and Token app icons were stuck in Cloudflare's cache (same file names); purged, and every image link now carries `?v=<file time>`.
- **2026-12-15:** Brand pass against the kit: product descriptors use the kit's "Covers" wording; marks shown below 32 px use the app icon (`app_icon()`); Sign's product page shows its signing animation (`anim` in `inc/products.php`).
- **2026-12-14:** Brand kit v4.2 added: official Sign mark, lockups and animation (`logos/sign/`), updated Token files, product family sheet with Sign, kit README in `brand/brand-kit-README.md`. Sign added to `inc/products.php` (Service management, live, linking to https://sign.tydalworks.com/); the home dial spaces icons by product count. `brand/TydalWorks-Brand-Guide.pdf` is still the v3 guide.
- **2026-12-14:** Added this repo to qsvr1's "qsvr1 deploy checks" token so deploys show on GitHub.
- **2026-12-14:** Animated the home page dial (#6). Stylesheets now versioned by file time.
- **2026-12-14:** Site added to qsvr1 `twdeploy` as `www`; first deploy 2abe1e6 OK.
- **2026-12-14:** Added `deploy/post-deploy.sh` and blocked `/deploy/` for the qsvr1 deploy runner.
- **2026-12-14:** Merged PR #4 (closed #1 to #3). Switched tydalworks.com to this repo (see §4).
- **2026-12-13 (late):** Full site: products menu and phone menu, Products/Solutions/Pricing/Security/About/Contact pages, richer product pages (tagline, six features, works-with, FAQ), category labels instead of "Available now", sitemap and robots, SEO tags. First preview saved on branch `site-v1b-preview-1`.
- **2026-12-13:** Removed the hardcoded location; footer name, phone, address and emails now come from the platform admin's Company details (`inc/company.php`). All ten products set to available (Aubre decides before go-live). Built the first version of the site on branch `site-v1b`: home page, twelve product pages, 404, `.htaccess`, preview builder. Moved the logo index from `README.md` to `logos/README.md`; new top README; added this file and `CLAUDE.md`.
- **2026-12-15:** Brand kit v4.3. Token and Sign app icons (SVG, PNG 64 to 1024) and favicons redrawn with the logo centered in the tile at 125%, because their logos are wide and short and looked small next to the other products. Logos and lockups unchanged. About page image description now lists Sign.
- **2026-12-15:** Company lockup added: `logos/master/lockups/` (master mark + "TydalWorks", light and dark, SVG and PNG 128 and 512 px tall). Files only; the site header is unchanged.
