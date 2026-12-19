# Summer shows and opening hours

How the performance schedule on the site is built, and what the secretariat edits. Theme v0.11.0.

## The four layers

For any night the site reads these in order. Edit only the layer that changed.

1. **Season**: Customizer → Dora Stratou → Appearance and season → *Performance season: first day / last day*. Set each year by hand. It may overlap the school season.
2. **Show nights**: Customizer → Dora Stratou → **Summer shows**. A start time per weekday (e.g. Thursday 21:30), empty = no show that day. Set once per season. Prices and duration are on the same screen.
3. **Programme runs**: Programme → Add. Kind **Performance**, title = the programme ("Dances from Crete, Pontos and Epirus"), **Start date** and **End date** = the run (usually 10 to 15 days). Dates of the season with no run show as **"Programme to be announced"**, so you can add the next run when it is decided.
4. **Changes and cancellations for one night**: Programme → Add. Kind **Special event or cancellation**, **Start date** = the night, tick **"Applies to the show night"**, Status **Cancelled** or **Changed**, and a **Status note** for the public ("Cancelled due to weather"). For a different start time, put it in **Time** (e.g. 22:00). This overrides layers 1 to 3 for that date only.

## On the site

- Add the pattern **Summer shows schedule** (or the shortcode `[ds_shows]`) to a page, usually The Theatre. It shows the season, show nights, prices, tonight or the next show, a **Changes** notice for the coming dates, and the programme table (past runs greyed, the current one marked **Now**, gaps as "to be announced"). On phones the table becomes a list.
- The page prints cleanly (menus and the changes notice are left out), which serves as the agency handout for now.
- Lessons keep their own weekly table (`[ds_timetable]`, see [Lessons](lessons.md)). The two are separate on purpose.
- Data for the assistant and future calendar/iCal views: `GET /wp-json/ds/v1/shows`.

## Opening hours

Customizer → Dora Stratou → **Opening hours**: the theatre and the offices, each with hours for the performance season and for the rest of the year (one line per row). The site picks the set for the current season; an empty field is not shown. They appear in the footer under each address, and anywhere you add the pattern **Opening hours** (`[ds_opening_hours]`). One-off closures go in the Programme as special events.
