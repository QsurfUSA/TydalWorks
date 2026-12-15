# TydalWorks Token · lock and unlock animations

Built from the final key + keyhole mark. 2.4 s each.

## Files
| File | Use |
|---|---|
| `TydalWorks-Token-lock-dark.svg` / `-ocean.svg` | Ship in the app. Lock plays on the launch splash, before the Token screen. Plays once, holds locked. |
| `TydalWorks-Token-unlock-dark.svg` / `-ocean.svg` | Ship in the app. Unlock plays after the passkey unlocks the app, before the codes screen. Plays once, ends faded out. |
| `TydalWorks-Token-lock-dark-sky.svg` / `unlock-dark-sky.svg` | Same as the dark files, with the key in Vault's sky blue #7DD2FC so the two apps match. |
| `Sequence/*-sequence.gif` / `.mp4` | Full phone flows modelled on the Vault GIFs: Lock = key locks on the splash, the name fades in, then the locked screen (3.6 s). Unlock = passkey "Unlocking…" sheet, fade to the splash, key unlocks, fade into the codes (4.1 s). 390 x 844 GIF; 780 x 1688 MP4. |
| `...-loop.svg` | Looping previews for reviews and docs only; don't ship these. |
| `Video/*.mp4` | 1080 x 1080, 30 fps, H.264, mark centered. For decks, store previews and handoff. Lock runs 3.0 s (2.4 s plus a hold), unlock 2.6 s. |
| `Video/*.gif` | 480 px loops for docs, tickets and chat. |

Dark = Deep Navy background; ocean = light backgrounds (White or Foam).

## Lock (2.4 s)
1. 0 to 0.9 s: the five bars rise left to right with a small overshoot.
2. 0.3 to 0.8 s: the key fades in from the left and slides to its logo spot, tip just in front of the keyhole.
3. 0.8 to 0.92 s: anticipation: the key eases back 1.2 units.
4. 0.92 to 1.38 s: the key slides 18 units across the keyhole bar and into the keyhole, overshoots 0.7 and settles. From 1.2 to 1.3 s the whole keyhole, round part and slot, fills in the key's colour (white on dark, navy on light), so the key fits it top to bottom.
5. 1.38 to 1.83 s: the key makes a half turn: the round end eases to an oval (53% tall) and comes back round.
6. **1.83 s: the click.** The keyhole bar dips 4.5%, two rings ripple out from the keyhole, and the whole mark pulses 2.5%.
7. Holds locked. Show the locked screen ("Unlock with passkey") at about 2.2 s.

## Unlock (2.4 s)
1. Starts where Lock ends: key in the keyhole, round end facing you.
2. 0.1 to 0.55 s: the key turns back (round, oval, round).
3. **0.55 s: the click**, the same as Lock: bar dip, double ring, mark pulse.
4. 0.6 to 1.15 s: the keyhole empties back to navy (0.6 to 0.68 s) and the key slides back out of the keyhole, overshoots 1 unit past its logo spot and settles there. The resting logo is the unlocked state.
5. 1.05 to 1.65 s: the bars ripple up left to right.
6. 1.75 to 2.4 s: the mark grows 10% and fades out. Show the codes screen as it fades.

## Haptics and sound
- Fire one light haptic tap on each click: **1.83 s into Lock** and **0.55 s into Unlock** (iOS `UIImpactFeedbackGenerator(.light)`, Android `HapticFeedbackConstants.CONFIRM`).
- If you add sound, a short soft click at the same moments.

## Geometry (64 x 64 grid)
- Gap cut around the key: 2 units (the static logo uses 2.5), only up to the keyhole bar, so the keyhole is never cut away.
- Key and keyhole are the Token logo's own: key stroke 4.5, keyhole round part r 2.4 with a slot 2.8 wide down to y 46.5. The keyhole is filled Deep Navy #0B2540 on light and dark, and it rises with its bar.
- When the key goes in, the keyhole fills with the key's color top to bottom.

## Notes for the app
- Reduced motion: the SVGs jump straight to their end state when the device asks for reduced motion. Skip the haptic too.
- iOS / Android: play the SVG in a web view, or rebuild the same timings natively. All motion is translate, scale and opacity, with ease-in-out cubic-bezier(.65,0,.35,1).
- Colors follow the brand kit: ocean bars and Deep Navy key on light; dark-mode bars and white key on navy.

## Screen flow (matches Vault)
- **Lock, 3.6 s:** 0 to 2.4 s the key locks on the navy splash; 1.95 to 2.35 s "TydalWorks Token" fades in under the mark; 2.75 to 3.15 s cross-fade to the locked screen ("Unlock with passkey").
- **Unlock, 4.1 s:** 0 to 0.95 s locked screen with the passkey sheet ("Unlocking…"); 0.95 to 1.3 s cross-fade to the splash with the locked mark; 1.35 to 3.75 s the unlock animation (click at 1.9 s); 3.3 to 3.75 s cross-fade into the codes list.
