# TydalWorks brand: logos for every product

The master copy of the TydalWorks brand kit (v4.5, Dec 30, 2026: adds Insights). Every product has its own folder under `logos/`, which the website serves as-is at `https://tydalworks.com/logos/<product>/...` (don't move or rename these files: links depend on them). Product repos copy their own folder from here; this repo stays the source. Colors, the brand guide and the product family sheet are in `../brand/`.

| Product | Folder | What it is |
|---|---|---|
| TydalWorks (company) | `logos/master/` | Master mark: five bars, no symbol. Footers and "Powered by TydalWorks" |
| Hub | `logos/hub/` | |
| Desk | `logos/desk/` | Help desk |
| Sign | `logos/sign/` | Document signing & e-signatures (added in v4.2); also has `animation/` |
| Insights | `logos/insights/` | Web analytics (added in v4.5); also has `animation/` |
| Nodes | `logos/nodes/` | RMM |
| Token | `logos/token/` | Authenticator app (formerly "Authenticator"); also has `animation/` |
| ID | `logos/id/` | |
| Vault | `logos/vault/` | |
| Shield | `logos/shield/` | |
| Atlas | `logos/atlas/` | |
| Flow | `logos/flow/` | |
| Pulse | `logos/pulse/` | |

## Inside each product folder
- `TydalWorks-<Product>-ocean.svg`: for light backgrounds
- `TydalWorks-<Product>-dark.svg`: for navy or dark backgrounds
- `TydalWorks-<Product>-app-icon.svg`: navy rounded tile (home screen, app stores)
- `TydalWorks-<Product>-favicon.ico`
- `PNG/`: ocean, dark and app-icon at 64, 128, 256, 512, 1024 px
- `lockups/`: the mark with "TydalWorks <Product>" beside it (Option B: "Tydal" in ink, "Works" in teal, product name in ink), `-ocean.svg` for light backgrounds, `-dark.svg` for dark, plus `lockups/PNG/` at 128 and 512 px tall. In `master/` the lockup is the company lockup: the master mark with "TydalWorks" only (website header, email signatures, invoices).

## Sign animation (`logos/sign/animation/`)
- `TydalWorks-Sign-sign-{ocean,dark}.svg`: the pen writes the signature and settles into the logo (3.0 s, plays once); `-loop.svg` for previews
- `Video/` (MP4, GIF); details in `animation/README.md`

## Token animation (`logos/token/animation/`)
- `TydalWorks-Token-lock-{ocean,dark}.svg`: plays once on the launch splash, before the Token screen opens
- `TydalWorks-Token-unlock-{ocean,dark}.svg`: plays once after the passkey is accepted
- `-loop.svg`: looping previews; `-dark-sky.svg`: dark version with a sky-blue key
- `Video/` (MP4, GIF) and `Sequence/` (full phone flows); details in `animation/README.md`

## Rules
- Use the files as they are: don't redraw, recolor or stretch a mark. Ocean on light, dark on navy.
- Product name next to the mark: "TydalWorks <Product>", with "Works" in Tide Teal #0F766E on light and Crest #2DD4BF on dark.
- Colors: `brand/colors/tydalworks-colors.css` and `.json`. Full guide: `brand/TydalWorks-Brand-Guide.pdf`. Product family sheet: `brand/overview/`.
- Don't hotlink from GitHub: copy the folder into the product's own repo.

## Insights animation (`logos/insights/animation/`)
- `TydalWorks-Insights-trend-{ocean,dark}.svg`: the bars rise, the trend line draws up through them and the arrow pops out (2.6 s, plays once, holds on the logo)
- `-loop.svg`: looping preview; `Video/` has MP4 and GIF; details in `animation/README.md`
