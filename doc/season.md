# Season switch

The site has two seasons, and the home page reorders itself around the one that is active. On Automatic, the switch happens by itself on 1 May and 1 October.

| Season | Months (Automatic) | Leads on the home page |
| --- | --- | --- |
| School season (`winter`) | October to April | Classes and workshops |
| Summer season (`summer`) | May to September | Performances (and tourism) |

## What changes with the season

1. **Hero**: texts and background photo come from "Home hero: school season" or "Home hero: summer" in the Customizer.
2. **Hero buttons**: "Dance lessons" and "Dance performances" swap order. The first one is the solid dark red button, the second is outlined.
3. **Don't miss** (three cards): filled first with featured entries of the season's kinds, then other featured entries, then the next entries of the season's kinds.
4. A `season-winter` or `season-summer` class on the page body, for styling.

"Now at the theatre", News and Stories do not change with the season.

## How to set it

There are two controls for the same setting; changing one changes the other.

- **Admin bar → Season: …** (visible when logged in, on the site and in the dashboard). It shows the current state, e.g. "Season: Automatic (school)". Pick Automatic, School season or Summer season; the page reloads with the new setting, applied to all visitors.
- **Appearance → Customize → Dora Stratou → Appearance and season → Home page season**: the same three choices, with live preview before Publish.

Forcing a season is for the weeks around a change, e.g. starting summer early when the programme is announced in April. Remember to set it back to Automatic, otherwise it stays forced.

## Previewing without changing the site

Add `?ds_season=summer` or `?ds_season=winter` to any URL while logged in as an administrator. Only you see it; visitors keep the real season.

## Rules

- The month is read in the site timezone. Settings → General → Timezone must be **Europe/Athens**.
- Only users who can edit theme options (administrators) see and use the switch.
- Priority, highest first: preview link, forced season, month.
