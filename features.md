# Features

Status of the Dora Stratou website (theme + content types). Updated 2026-12-07.
See [roadmap.md](roadmap.md) for order and phases.

## Done (PRs #1–#10, theme v0.4.x)

### Package
- One plug-and-play theme: repository root is the theme, cloned into `wp-content/themes/`. Content types live in `inc/content/`, no separate plugin.
- Classic PHP theme, `theme.json` for editor settings only.
- Single text domain `dora-stratou`; interface in English, Greek in `languages/el.po` (`tools/make-mo.py`).

### Design and front end
- Design system around the seal: seal brown / linen, indigo (lessons), ochre (summer), olive (archive).
- Dark and light themes: follow the device, fall back to dark; switch in the mobile menu, choice kept in `localStorage`, applied before first paint.
- Self-hosted fonts (Noto Serif Display, Commissioner; Latin, Latin Ext, Greek). No Google requests.
- Seal as CSS mask, takes the theme colour.
- Mobile first, desktop layout from 1000px. Scroll reveal that degrades without JS and with reduced motion.
- Greek caps without tonos; CJK font stacks ready (`:lang(zh|ja|ko)`).

### Home page
- Seasonal hero: winter (Oct–Apr, school leads) and summer (May–Sep, performances lead); texts and photo per season.
- Hero CTAs: Dance lessons / Dance performances, ordered by season, lead button in dark red.
- Announcement bar from sticky news (14 days).
- Chapter cards: **Theatre** and **Σωματείο / Association**.
- Now at the theatre, Don't miss (kinds ordered by season), Life at the theatre, groups, news, newsletter form (no provider yet).
- "Find us" map: Leaflet 1.9.4, custom theatre and office pins, themed popups, Google directions links; CARTO tiles with a key, tinted OSM tiles without.

### Content and admin
- **Programme** (`ds_event`) with **Kind** taxonomy (show, class, workshop): dates, time, venue, main action (book/register/info/none), action link, status (scheduled/changed/cancelled/full) + note, featured. All fields in the REST API.
- **Stories** (`ds_story`): label, lead story flag.
- News on built-in posts.
- Customizer section "Dora Stratou": colour theme, season (auto/forced), hero texts and photos, contact details, chapter card pages, map coordinates and CARTO key.
- Admin-bar **Season** switch (Automatic / School season / Summer season), `?ds_season=` preview.

### Languages
- Polylang wiring: Greek default, English second; ΕΛ / EN switcher on desktop and mobile.
- Customizer placeholders in Greek and English that follow the language until edited, so pages never mix languages.

### SEO (PR #16, v0.6.0)
- Theme-handled meta: description field per entry with fallbacks, Open Graph and Twitter cards, og:locale and its alternates, noindex option, JSON-LD (organisation, Event with its status, Person, NewsArticle), core sitemap without hidden entries or user pages. Turns itself off when Yoast, Rank Math, SEOPress or The SEO Framework is active. Guide: doc/seo.md.

### Lessons and timetable (PR #16, v0.7.0)
- `ds_course` (Lessons) for the regular weekly lessons only: level, availability (running / on request / past), status note, teacher (People), weekly slots with optional from/until dates so that a moved class switches over on its date. Academic-year label in the Customizer. `[ds_timetable]` gives a static table on desktop and a list per day on mobile. Guide: doc/lessons.md.

### Programme for occasional activities (PR #16, v0.7.0)
- Kinds: performance, workshop, seminar, summer lessons, lecture, festival, congress, audition, special event or cancellation (the `class` kind is retired). Fields: fee, how to take part, availability, sessions (dates) and a related lesson plus schedule line, for cancelling one meeting. The timetable shows cancellations for the next 14 days. Book and Register only appear with an action link or online booking; the default is More info.

### Block patterns (PR #16, v0.8.0)
- Patterns under Patterns → Dora Stratou: section intro, in-page menu, fact strip, image with text, downloads, lessons timetable, contact card, quotation. Styled for light and dark. Guide: doc/patterns.md.

### Season dates (PR #16, v0.8.0)
- The admin sets the school and performance season dates each year (Customizer). They may overlap, and during the overlap the home page shows both (`season-both`, merged kinds, the most recently started season leads). Force modes: Automatic, School, Summer, Both. Weekly performance nights as a text setting. `GET /wp-json/ds/v1/season`. Month rule only as fallback.

### Locations, audiences and publications (PR #16, v0.9.0)
- Shared taxonomies on Lessons and Programme: Location (Filopappou Hill, Plaka, Online) and Audience (adults, children, teens, schools, agencies, researchers); programme filters `?location=` and `?audience=`; timetable shows a lesson's location when it isn't Filopappou.
- `ds_publication` catalogue (books, CDs, DVDs, journals, research): cover grid with type tabs, detail page, schema.org Book / MusicAlbum / Movie / Periodical. Guide: doc/content-types.md.

### Summer shows and opening hours (v0.11.0)
- Show nights per weekday (Customizer → Summer shows), programme runs as Performance entries with start/end dates, gaps shown as "Programme to be announced", one-night changes or cancellations (Programme entry with "Applies to the show night"). `[ds_shows]` / pattern: season, nights, prices, tonight or next show, changes notice, programme table; print-friendly. Opening hours for theatre and offices per season (Customizer → Opening hours), in the footer and `[ds_opening_hours]`. `GET /wp-json/ds/v1/shows`. Guide: doc/shows.md.

### Booking
- Placeholder only: every Book/Register button goes through `ds_core_booking_url()`; `/wp-json/ds/v1/booking/<id>` answers 501 until a ticketing integration replaces it.

### Brand
- Stratou display font, Regular and Bold (TTF, WOFF2), Greek/Latin caps and numerals. Built, not yet used in the theme.

## Planned (v1)

- **Documents** CPT: statute, annual reports, transparency and minutes; file, year, category; list page in the Association chapter.
- **Seasonal backoffice calendar**: one admin view of the season's lessons, workshops and performances (scope in progress).
- **AI secretariat assistant**: staff post news, changes and cancellations in plain language, in Greek and English (later French); one admin plus moderators, roles and approvals to confirm. Built as a reusable Nooscope WordPress module over the REST fields above.
- **Stratou font in the theme**: headings or wordmark, once the user picks where.
- **Content entry and launch**: pages and first programme from the current site, QA on devices, deploy to the existing hosting.

## Later (not in v1)

- **Archive**: photos, video, song and dance excerpts, with filters (region, dance, year).
- **More languages**: French, then Chinese and other non-Latin layouts via Polylang.
- **Tourism** section for agencies and individuals.
- **Booking / ticketing** integration replacing the 501 placeholder.
- **Automated calling machine** (separate project phase).
- **Pandektis of Greek dances** (separate project phase).

## Open questions
- Classes: kind of Programme (current draft) or their own course type.
- Tourism packages: content type or plain pages.
- Assistant: roles, approval flow, who pays the AI usage.
