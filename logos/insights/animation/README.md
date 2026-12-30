# TydalWorks Insights: trend animation

The Insights logo draws itself: the bars rise, then the trend line climbs through them from the bottom left and the arrowhead pops out at the top. The last frame is the static Insights logo.

## Files
- `TydalWorks-Insights-trend-ocean.svg`, `-dark.svg`: plays once (2.6 s) and holds on the logo. Use for a splash, a report finishing, or the first load of the dashboard.
- `-loop.svg`: looping preview (3.4 s: plays, holds, fades, repeats). For decks and showcases, not for UI.
- `Video/`: MP4 and GIF of each, 512 px, 30 fps, 2.9 s.

## Timing (one-shot, 2.6 s)
| Time | What happens |
|---|---|
| 0 to 0.75 s | Bars rise left to right |
| 0.7 to 1.7 s | Trend line draws from the bottom left up through the bars; each bar opens around the line as it passes |
| 1.6 to 2.0 s | Arrowhead pops out at the top with a small overshoot |
| 2.0 to 2.6 s | Holds on the logo |

Ocean on light backgrounds, dark on navy. Respects reduced motion: with it on, the animation jumps to the final logo.
