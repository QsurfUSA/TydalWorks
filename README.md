# tydalworks.com

The TydalWorks company website, plus the master TydalWorks brand kit it is built from.

## What's here
| Path | What |
|---|---|
| `index.php` | Home page: hero, product groups, how products work together, white-label, why, getting started, FAQ |
| `products.php`, `solutions.php`, `pricing.php`, `security.php`, `about.php`, `contact.php` | Pages served at `/products/`, `/solutions/`, `/pricing/`, `/security/`, `/about/`, `/contact/` (list in `TW_PAGES`, rewrites in `.htaccess`) |
| `product.php` | One page per product, served at `/products/<slug>/` |
| `404.php`, `sitemap.php`, `robots.txt` | Not-found page, `/sitemap.xml`, robots |
| `inc/products.php` | **The product list**: names, categories, taglines, features, FAQ, related products and status (`live` or `soon`). Edit this to change a product page. |
| `inc/company.php` | Company name, phone, address and emails, read from admin.tydalworks.com > Company details (via Desk's `/company.json`) and cached in `cache/` |
| `inc/site.php` | Shared header (products menu, phone menu), footer, helpers, logo paths and links to Desk (trial, sign-in, prices, terms, privacy, contact form) |
| `inc/consent.php`, `assets/consent.js` | Cookie notice and settings; the choice is the `tw_consent` cookie, 180 days, this host only |
| `tw_insights_on()` in `inc/site.php` | TydalWorks Insights (website 9, tag in `inc/site.php`, live site only) counts page views with no cookie until a choice; Accept sends `allowAll`, Reject or Global Privacy Control sends `stopAll` (`assets/insights-choice.js` applies a saved choice before Insights loads; `assets/consent.js` sends changes) |
| `assets/site.css` | Site styles (uses the brand color variables) |
| `logos/` | Brand kit: logos for every product. Served as-is at `https://tydalworks.com/logos/...`; index in `logos/README.md` |
| `brand/` | Brand colors (`brand/colors/tydalworks-colors.css` is loaded by every page), brand guide and product family sheet |
| `tools/build_preview.php` | Renders the site to static HTML for previews |

Plain PHP 8 with no framework, database or build step. The web directory is the repo root (so `/logos/` and `/brand/` are public); `.htaccess` hides `inc/`, `tools/`, `.git` and Markdown files.

## Logo rules on the site
- Header: master mark (`logos/master/`) with the "Tydal**Works**" wordmark.
- Product pages: that product's lockup (`logos/<slug>/lockups/`), mark, app icon and favicon.
- Footer: master mark, dark version on navy.

## Run it locally
```sh
php -S 127.0.0.1:8090            # then open http://127.0.0.1:8090/
php tools/build_preview.php /tmp/tw-preview   # static copy with relative links
```
The PHP dev server ignores `.htaccess`, so open pages as `/pricing.php` and product pages as `/product.php?p=desk` locally.

## Public repo
Never commit config files, keys, passwords or server details. See `CLAUDE.md`.
