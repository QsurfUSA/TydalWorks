# tydalworks.com

The TydalWorks company website, plus the master TydalWorks brand kit it is built from.

## What's here
| Path | What |
|---|---|
| `index.php` | Home page: hero, product family, why TydalWorks, Desk call to action |
| `product.php` | One page per product, served at `/products/<slug>/` (rewrite in `.htaccess`) |
| `404.php` | Not-found page |
| `inc/products.php` | **The product list**: names, one-line descriptions, page copy, and status (`live` or `soon`). Edit this to change a product page. |
| `inc/company.php` | Company name, phone, address and emails, read from admin.tydalworks.com > Company details (via Desk's `/company.json`) and cached in `cache/` |
| `inc/site.php` | Shared header, footer, helpers and logo paths |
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
The PHP dev server ignores `.htaccess`, so open product pages as `/product.php?p=desk` locally.

## Public repo
Never commit config files, keys, passwords or server details. See `CLAUDE.md`.
