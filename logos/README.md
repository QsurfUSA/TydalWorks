# TydalWorks logos: one folder per product

The master copy of the TydalWorks logos (brand kit v3, Dec 13, 2026). Every product has its own folder here, and the website serves them at `https://tydalworks.com/logos/<product>/...`. Product repos copy their own folder from here; this repo stays the source. Colors, the brand guide and the product family sheet are in [`../brand/`](../brand/).

| Product | Folder | What it is |
|---|---|---|
| TydalWorks (company) | `master/` | Master mark: five bars, no symbol. Footers and "Powered by TydalWorks" |
| Hub | `hub/` | |
| Desk | `desk/` | Help desk |
| Nodes | `nodes/` | RMM |
| Token | `token/` | Authenticator app (formerly "Authenticator"); also has `animation/` |
| ID | `id/` | |
| Vault | `vault/` | |
| Shield | `shield/` | |
| Atlas | `atlas/` | |
| Flow | `flow/` | |
| Pulse | `pulse/` | |

## Inside each product folder
- `TydalWorks-<Product>-ocean.svg`: for light backgrounds
- `TydalWorks-<Product>-dark.svg`: for navy or dark backgrounds
- `TydalWorks-<Product>-app-icon.svg`: navy rounded tile (home screen, app stores)
- `TydalWorks-<Product>-favicon.ico`
- `PNG/`: ocean, dark and app-icon at 64, 128, 256, 512, 1024 px
- `lockups/`: the mark with "TydalWorks <Product>" beside it (Option B: "Tydal" in ink, "Works" in teal, product name in ink), `-ocean.svg` for light backgrounds, `-dark.svg` for dark, plus `lockups/PNG/` at 128 and 512 px tall. Not in `master/`.

## Token animation (`token/animation/`)
- `TydalWorks-Token-lock-{ocean,dark}.svg`: plays once on the launch splash, before the Token screen opens
- `TydalWorks-Token-unlock-{ocean,dark}.svg`: plays once after the passkey is accepted
- `-loop.svg`: looping previews; `-dark-sky.svg`: dark version with a sky-blue key
- `Video/` (MP4, GIF) and `Sequence/` (full phone flows); details in `animation/README.md`

## Rules
- Use the files as they are: don't redraw, recolor or stretch a mark. Ocean on light, dark on navy.
- Product name next to the mark: "TydalWorks <Product>", with "Works" in Tide Teal #0F766E on light and Crest #2DD4BF on dark.
- Colors: `../brand/colors/tydalworks-colors.css` and `.json`. Full guide: `../brand/TydalWorks-Brand-Guide.pdf`. Product family sheet: `../brand/overview/`.
- Don't hotlink from GitHub or from tydalworks.com: copy the folder into the product's own repo.
- Keep this folder where it is: the paths are public URLs (`tydalworks.com/logos/...`).
