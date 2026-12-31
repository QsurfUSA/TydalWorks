# TydalWorks brand kit · Ocean

Product marks: Direction D (Vault's wave on every product, the product glyph cut in with a clean gap).

## What's inside
- `Marks/<Product>/`: Master, Hub, Desk, Nodes, Pulse, ID, Flow, Atlas, Shield, Vault, Token, Sign, Insights
  - `*-ocean.svg`: for light backgrounds
  - `*-dark.svg`: for navy or dark backgrounds (white glyph, lighter bars)
  - `*-app-icon.svg`: rounded navy tile, for app stores, launchers and favicons
  - `PNG/`: each version at 1024, 512, 256, 128 and 64 px (transparent background)
  - `*-favicon.ico`: 16–256 px, from the app icon
- `Overview/`: one card with the master mark and every product mark, light and dark, as PNG (3200 px), PDF and SVG
- `Colors/`: swatch sheet (PNG, PDF, SVG), CSS variables, JSON tokens, Adobe swatch file (.ase)

## Products
| Product | Covers | Glyph |
|---|---|---|
| Hub | Dashboard of the suite | Gauge; tall centre bar is the needle |
| Desk | Service desk & ticketing | Chat bubble with three dots |
| Nodes | Remote monitoring & management (RMM) | Endpoint monitor with a `>_` remote prompt; stand drops onto the centre bar |
| Pulse | Network monitoring | Heartbeat line |
| ID | Single sign-on | Head and shoulders |
| Flow | Change management | Curved arrow |
| Atlas | Map of every asset & dependency | Three linked nodes |
| Shield | Protection & compliance | Shield with check |
| Vault | Password manager | Padlock shackle (no cut) |
| Token | Authenticator: two-step codes & sign-in approvals (app store name: TydalWorks Token: Authenticator) | Key lying across the wave, teeth down by the tip, stopping just in front of a keyhole cut in bar 4 |
| Sign | Document signing & e-signatures | Fountain pen finishing a low signature that runs in from the left edge; the bars sit on the signature |
| Insights | Web analytics | Trend line climbing up through the bars to an arrowhead |

### Nodes construction (64 x 64 grid, added 2026-12-12)
- Screen: rounded rect 34 x 19 at (15, 3.5), corner radius 4, stroke 5
- Stand: M32 22.5 V27, stroke 5 (meets the centre bar through the gap)
- Prompt: chevron M22.5 9 L26.5 13 L22.5 17 and cursor M30.5 17 H39, stroke 3.5
- Mask: screen and stand stroked 10 (5 wider) cut from Vault's bars

### Token animation
- `Marks/Token/Animation/`: lock (launch splash) and unlock (after passkey) as animated SVGs, light and dark, 2.4 s each; see its README for timings

### Token construction (64 x 64 grid, added 2026-12-13)
- The one product whose glyph sits inside the wave rather than above it
- Key centre line y = 40. Bow: ring centre (10.5, 40), r 6, stroke 4.5
- Blade: M16.5 40 H34.5; teeth M27.5 40 V44.5 and M32.5 40 V45.5, stroke 4.5 (tip stops 2.25 units before bar 4)
- Keyhole knocked out of bar 4: circle (43, 40) r 2.4 plus slot M43 40 V46.5, width 2.8
- Mask: bow and blade stroked 9.5 (5 wider) cut from Vault's bars

### Sign construction (64 x 64 grid, added 2026-12-14)
- Pen: solid fountain pen, 45 degrees, tip at (40, 55.5), drawn at 66% of a 42-unit pen; details cut out as negative space: nib hole, slit, three bands.
- Signature: 2.2-unit stroke, four low waves (2.2 high) from x 6 to the pen's tip, centred on y 55.5; nothing is written right of the tip.
- Gap: 1.5 units around the pen and the signature (finer than the 2.5 on other marks, to suit the thin pen and line).
- Bars: everything below the signature, left of the tip, is trimmed away so the bars sit on it; bars 4 and 5 keep their full height.
- Favicon: the ocean mark (the signature and nib details soften at 16 px; the pen still reads).
- Animation: `Marks/Sign/Animation/` has the signing animation (pen writes the signature, handle wobbles; 3.0 s, light and dark, SVG, MP4, GIF); see its README.

### Insights construction (64 x 64 grid, added 2026-12-30)
- Trend line `M5 53 L18 42 L29 47 L46 30` with arrowhead `M38.5 29.5 H46.5 V37.5`, stroke 4.5, round caps and joins.
- Gap: the line stroked 9.5 (2.5 each side) is cut from Vault's bars, like the other marks. Small pieces of bars 1 and 2 show under the line; that is intended.
- Animation: `Marks/Insights/Animation/` has the trend animation (bars rise, the line draws up through them, the arrow pops out; 2.6 s, light and dark, SVG, MP4, GIF); see its README.

## Lockups (mark + name), Option B
`Lockups/` holds a horizontal lockup for every product, with the text outlined (no font needed): `TydalWorks-<Product>-lockup-ocean.svg` for light backgrounds and `-dark.svg` for navy, plus transparent PNGs at 128 and 512 px tall.

| Part | On light | On dark | Type |
|---|---|---|---|
| Tydal | Deep Navy #0B2540 | White | Space Grotesk Bold |
| Works | Tide Teal #0F766E | Crest #2DD4BF | Space Grotesk Medium |
| Product name | Deep Navy #0B2540 | White | Space Grotesk Bold |

- One word space between "TydalWorks" and the product; letter spacing -3%.
- Text is 28 units tall on the 64-unit mark, baseline at 42.5, starting 14 units after the bars.
- Teal is only ever on "Works"; the product name is never teal.
- Products: Desk, Vault, Nodes, ID, Hub, Shield, Atlas, Flow, Pulse, Token, Sign, Insights.
- Company lockup: `TydalWorks-Master-lockup-{ocean,dark}.svg` (+ PNG 128 and 512 px tall): the master mark with "TydalWorks" only, same type and colors. Text is centred on the master bars (baseline 46.8 instead of 42.5), because the master bars sit lower than the product bars. Use it for the website header, email signatures, invoices and anything that speaks for the company rather than one product.

## Colors
| Group | Name | Hex | RGB | Use |
|---|---|---|---|---|
| Brand bars | Deep Navy | `#0B2540` | 11, 37, 64 | Bar 1 · primary text · glyphs on light |
| Brand bars | Harbor | `#123659` | 18, 54, 89 | Bar 2 |
| Brand bars | Tide Teal | `#0F766E` | 15, 118, 110 | Bar 3 · 'Works' · links |
| Brand bars | Lagoon | `#14B8A6` | 20, 184, 166 | Bar 4 |
| Brand bars | Crest | `#2DD4BF` | 45, 212, 191 | Bar 5 · 'Works' on dark |
| Dark mode bars | Dusk | `#334E73` | 51, 78, 115 | Bar 1 on dark |
| Dark mode bars | Current | `#3B82A6` | 59, 130, 166 | Bar 2 on dark |
| Dark mode bars | Lagoon | `#14B8A6` | 20, 184, 166 | Bar 3 on dark |
| Dark mode bars | Crest | `#2DD4BF` | 45, 212, 191 | Bar 4 on dark |
| Dark mode bars | Seafoam | `#99F6E4` | 153, 246, 228 | Bar 5 on dark |
| Neutrals | Slate | `#475569` | 71, 85, 105 | Secondary text |
| Neutrals | Foam | `#F4F7FA` | 244, 247, 250 | Light background |
| Neutrals | Mist | `#E2E8F0` | 226, 232, 240 | Borders, dividers |
| Neutrals | White | `#FFFFFF` | 255, 255, 255 | Glyphs on dark, cards |

## Type
- **Space Grotesk**: logo wordmark ("Tydal" Bold in Deep Navy, "Works" Medium in Tide Teal; on dark, white plus Crest) and headings
- **Inter**: body text, UI, product descriptors

## Usage
- Use the ocean version on white or Foam, and the dark version on Deep Navy.
- Keep clear space around a mark of at least one bar width (1/8 of the mark).
- Below 32 px, use the app icon (favicon), not the bare mark.
- **App icon exception (Token, Sign and Insights, Dec 15, 2026; Insights added Dec 30):** their symbols sit inside the bars, so the logo is wide and short and looked small in the tile. Their app icons (and the favicons made from them) center the logo and draw it at 125% of the other icons' scale (`scale(0.9)` instead of `0.72`). Logos, lockups and everything else keep the shared bars and baseline.
