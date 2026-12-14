# tydalworks.com

The TydalWorks company website, and the master copy of the TydalWorks brand kit. The repo's root is the web root: what's here is served at `https://tydalworks.com/`.

## What's where
| Path | What it is | Served at |
|---|---|---|
| `index.php` | Home page | `/` |
| `products/index.php` | All products | `/products/` |
| `products/product.php` | One product's page (data in `inc/site.php`) | `/products/<product>/` |
| `404.php` | Not-found page | |
| `inc/site.php` | Shared code: the product list, header, footer, company details | not served |
| `assets/site.css` | Site styles (uses the brand colour variables) | `/assets/` |
| `assets/fonts/` | Space Grotesk and Inter (OFL licences beside them) | `/assets/fonts/` |
| `logos/` | Every product's logos; index in [`logos/README.md`](logos/README.md) | `/logos/<product>/...` |
| `brand/` | Colours (`brand/colors/`), brand guide, product family sheet | `/brand/...` |
| `.htaccess` | HTTPS, clean product URLs, security headers; keeps `.git`, `inc/`, `tools/` and `*.md` off the web | |
| `tools/dev-router.php` | Local preview server | not served |

## How the pages are built
- **Header:** the master mark from `logos/master/` with the TydalWorks wordmark.
- **Product pages:** each product's mark, app icon and lockup from `logos/<product>/`.
- **Colours:** `brand/colors/tydalworks-colors.css` is loaded on every page; `assets/site.css` only uses its variables.
- **Company details** (name, address, phone, contact emails): read from `https://desk.tydalworks.com/company.json`, which is edited in the TydalWorks admin console. They are never typed into this repo.
- **Footer:** the master logo on Deep Navy, the company details, links to every product.

## Preview locally
```sh
php -S 127.0.0.1:8080 tools/dev-router.php
```
Then open http://127.0.0.1:8080. Without network access, point the company details at a local file: `TW_COMPANY_SOURCE=file:/path/to/company.json php -S …` (keep that file outside the repo).

## Rules
- This repo is public. Never commit configuration, keys, passwords or copies of the company details.
- Use the logo files as they are; change them in `logos/` (the source for every product repo).
- Work on a branch and open a pull request; the owner reviews a preview before anything goes live.

Notes for Claude sessions: `CLAUDE.md` and `HANDOFF.md`.
