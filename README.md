# tydalworks.com

The TydalWorks company website, and the home of the TydalWorks brand kit. The repository root is the site's web root: what's here is what https://tydalworks.com serves.

This repository is **public**. Never commit config files, keys, tokens or passwords.

## What's here

| Path | What |
|---|---|
| `index.html` | Home page: the product family and what TydalWorks is for |
| `products/<product>/` | One page per product (Desk, Nodes, ID, Vault, Token, Hub, Pulse, Shield, Atlas, Flow) |
| `contact/` | Contact page |
| `404.html` | Page not found |
| `assets/site.css` | Site styles (colors and fonts come from `brand/colors/tydalworks-colors.css`) |
| `assets/company.js` | Fills in the company name, address, phone and emails from https://desk.tydalworks.com/company.json |
| `logos/` | Every product's logos; index in [`logos/README.md`](logos/README.md). Served at `tydalworks.com/logos/...`, so keep it where it is |
| `brand/` | Colors (CSS, JSON, swatches), brand guide and product family sheet |
| `tools/build.py` | Builds the pages above from one product list |
| `.htaccess` | Hides repository files from the web, 404 page, `www` to the bare domain |
| `CLAUDE.md`, `HANDOFF.md` | Notes for whoever works on the site next |

## Making changes

1. Edit the content in `tools/build.py` (products, headlines, features, status) or the styles in `assets/site.css`.
2. Build: `python3 tools/build.py` (Python 3, nothing to install).
3. Preview: `python3 -m http.server 8000`, then open http://localhost:8000.
4. Commit the source and the generated HTML together, on a branch, and open a pull request.

## Brand rules the site follows

- Header: the master mark (`logos/master/`) with the TydalWorks wordmark. Footer: the master mark, dark version.
- Product pages: that product's lockup (`logos/<product>/lockups/`) and mark.
- Ocean marks on light backgrounds, dark marks on navy. Files are used as they are: no redrawing, recoloring or stretching.
- Headings in Space Grotesk, body text in Inter; "Works" in Tide Teal on light and Crest on dark.
- Company details are never typed into the site: they come from TydalWorks Desk (Platform settings > Company details) through `company.json`.
