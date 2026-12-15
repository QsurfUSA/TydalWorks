# TydalWorks Sign: signing animation

The Sign logo writes itself: the bars rise, the fountain pen lands at the left edge and writes the signature from left to right, its tip following the line, and stops at its place in the logo. While writing, the pen handle rocks around the tip like a hand holding it. The last frame is the static Sign logo.

## Files
- `TydalWorks-Sign-sign-ocean.svg`, `-dark.svg`: plays once (3.0 s) and holds on the logo. Use for a splash, a "document signed" confirmation, or the first load of the app.
- `-loop.svg`: looping preview (3.6 s: plays, holds, fades, repeats). For decks and showcases, not for UI.
- `Video/`: MP4 and GIF of each, 512 px, 30 fps, 3.4 s.

## Timing (one-shot, 3.0 s)
| Time | What happens |
|---|---|
| 0 to 0.75 s | Bars rise left to right |
| 0.65 to 0.95 s | Pen fades in and comes down onto the start of the line at the left edge |
| 0.95 to 2.55 s | Pen writes the signature; the line is drawn behind the tip and the bars trim to sit on it as it goes |
| 0.95 to 2.75 s | Handle wobble: about 4 degrees at 5 per second, plus a small faster tremor, easing in and out |
| 2.55 to 3.0 s | Pen settles in place; holds on the logo |

Ocean on light backgrounds, dark on navy. Respects reduced motion: with it on, the animation jumps to the final logo.
