# tydalworks.com

The TydalWorks website: what TydalWorks is and every product in the family. It also holds the TydalWorks brand kit, so the logos are served from the site itself at `https://tydalworks.com/logos/…`.

| Path | What it is |
|---|---|
| `index.php` | Home page: hero, the product family, one account (ID), client branding (Desk), contact band |
| `product.php` | Product pages at `/products/<product>` (routed by `.htaccess`) |
| `404.php` | Page not found |
| `inc/` | Shared PHP: `bootstrap.php` (company details, helpers, security headers), `products.php` (the product list), `layout.php` (header and footer). Not served. |
| `assets/` | `site.css` and the self-hosted fonts (Space Grotesk, Inter; SIL Open Font License) |
| `logos/` | Brand kit: one folder per product. Index: [`logos/README.md`](logos/README.md) |
| `brand/` | Colors (`brand/colors/tydalworks-colors.css` is loaded by every page), brand guide, product family sheet |
| `dev/` | Local preview only: `router.php` and a sample company file |
| `.htaccess` | HTTPS, routing, redirects of old addresses to Desk, blocks `.git`, `inc/`, `dev/` and docs |

## How it's built
- Plain PHP 8.1+, no framework, no database, no build step, no JavaScript.
- **Header:** `logos/master/` mark with the "TydalWorks" wordmark. **Product pages:** each product's mark and lockup from `logos/<product>/`.
- **Colors:** only the variables in `brand/colors/tydalworks-colors.css`.
- **Company details** (name, address, phone, contact emails) are never typed into the site: `company()` in `inc/bootstrap.php` reads them from `https://desk.tydalworks.com/company.json` (edited at admin.tydalworks.com → Platform settings → Company details), caches them 5 minutes and keeps the last good copy if Desk can't be reached.
- **Products:** edit `inc/products.php` to change names, descriptions, features or "coming soon" status. Only describe what a product does today.
- Sign-up, sign-in, pricing, contact, terms and privacy live in Desk at `desk.tydalworks.com`; the site links there, and the old tydalworks.com addresses (`/signup`, `/find`, `/pricing`, …) redirect there.

## Preview locally
```sh
php -S localhost:8080 dev/router.php
```
Then open http://localhost:8080. The preview uses `dev/company.sample.json` instead of Desk.

## Rules
- This repo is **public**: never commit config files, keys, passwords or tokens.
- Use the logo files as they are (see `logos/README.md`).
- Changes go to a branch and a pull request, with a preview for the owner, before anything goes live.
