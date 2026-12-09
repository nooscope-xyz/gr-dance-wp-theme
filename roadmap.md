# Roadmap

Rough order of work for the Dora Stratou website. Updated 2026-12-09.
Details per feature in [features.md](features.md). No dates yet: timeline is still open with the client.

## Phase 1: Design and theme foundation (done)
Design system, dark/light, seasonal landing with CTAs, Theatre / Association cards, map, Polylang EL/EN, Programme and Stories, admin season switch, booking placeholder, Stratou font.

## Phase 2: Content model (mostly done, PR #15 and #16)
1. Done: SEO meta handling, theme-side (plugin only if needed).
2. Done: Lessons type for regular weekly lessons, static timetable, cancellations as special Programme entries.
3. Done: Programme kinds for occasional activities (summer lessons, workshops, seminars, lectures …), sessions, fee and registration fields.
4. Done: People (Association), season dates with overlap, block patterns, Location and Audience, Publications catalogue.
5. Open: Documents CPT for the Association (statute, reports, transparency); CID placement; Pandect teaser / Archive hub on the landing; tourism as type or pages.

## Phase 3: Seasonal backoffice calendar
Done for v1 (PR for v0.11.0): season dates, summer show nights, programme runs with "to be announced" gaps, one-night changes, public shows table, opening hours, `/ds/v1/shows` feed. Later: month calendar view on the same data, iCal and CSV exports for agencies.

## Phase 4: AI secretariat assistant
1. Agree roles (one admin, moderators) and the approval flow.
2. Reusable Nooscope WordPress module: plain-language news, changes and cancellations in Greek and English, written through the REST fields.
3. Audit log and undo for every change it makes.

## Phase 5: Content and launch
1. Stratou font placement (headings or wordmark).
2. Content entry from the current site (grdance.org) and from the theatre.
3. QA on devices and both colour themes, performance and accessibility pass.
4. Deploy to the existing hosting, redirects from old URLs.

## Later (separate scope and estimate)
- Archive: photos, video, song and dance excerpts with filters.
- French, then Chinese and other non-Latin languages.
- Tourism section for agencies and individuals.
- Booking / ticketing integration (replaces the 501 placeholder).
- Automated calling machine.
- Pandektis of Greek dances.
