# Seasons

The site has two seasons, and the home page reorders itself around the one that's running. The administrator sets the dates of each season once a year. The two seasons may overlap (late May, September), and during the overlap the home page shows both.

| Season | Set in the Customizer | Leads on the home page |
| --- | --- | --- |
| School season (`winter`) | School season: first day / last day | Workshops, seminars, lectures |
| Performance season (`summer`) | Performance season: first day / last day | Performances, summer lessons |

Without dates, the month decides: school from October to April, performances from May to September.

## Setting the dates each year

**Appearance → Customize → Dora Stratou → Appearance and season**:

1. **School season: first day / last day**, for example 2026-10-02 to 2027-05-31. The day may shift a little each year (24 September or 1 October).
2. **Performance season: first day / last day**, for example 2027-05-28 to 2027-09-19.
3. Leave **Home page season** on **Automatic**.

In **Name, groups, contact** set the **Performances: weekly nights and times** line (Thu–Fri 21:30 · Sat–Sun 20:30) and the **School: academic year** (2026–2027).

The rotating performance programme ("10/6–20/6: dances from Crete, Pontos and Epirus") isn't a setting. Each run is a Programme entry of kind Performance with a start and an end date. A change or cancellation of one night is a Programme entry with that single date and the status Changed or Cancelled.

## What changes with the season

1. **Hero**: the texts and photo of the season that leads. During the overlap, the season that started most recently leads.
2. **Hero buttons**: "Dance lessons" and "Dance performances" in the order of the season. The first is the solid dark red button.
3. **Don't miss**: filled with the kinds of the running seasons (both during the overlap).
4. The body gets the classes `season-winter` or `season-summer`, plus `season-both` during the overlap.

## Forcing a season

**Admin bar → Season** or **Home page season** in the Customizer: Automatic, School season, Summer season or Both. Use this only for exceptions, and set it back to Automatic afterwards.

## Previewing without changing the site

Add `?ds_season=summer`, `?ds_season=winter` or `?ds_season=both` to any address while logged in as an administrator. Only you see the result.

## For the assistant and other tools

`GET /wp-json/ds/v1/season` returns the running seasons, the leading one, the mode, the four dates, the weekly performance nights and the academic year.

## Rules

- Dates are read in the site timezone. Settings → General → Timezone must be **Europe/Athens**.
- Priority, highest first: preview link, forced season, dates, month.
