# Dora Stratou: WordPress theme

Custom theme for the Dora Stratou Greek Dances Theatre, built by Nooscope LP.
The design follows mock-up page "Σκούρο (v4)" (dark and light themes, seasonal landing).

**One package.** The repository root is the theme: clone it straight into `wp-content/themes/` and activate.

```
cd wp-content/themes
git clone git@github.com:nooscope-xyz/gr-dance-wp-theme.git
```

The theme also registers the content types (`inc/content/`). If the theme is ever replaced, move `inc/content/` into a small plugin so the entries stay editable.

`tools/` holds `demo-content.php` (local review only) and `make-mo.py` (compile .po → .mo). It is left out of `git archive` exports.

Dashboard guide for staff and editors: [doc/](doc/README.md). The `doc/` folder is left out of `git archive` exports.

## Requirements
WordPress 6.4+, PHP 8.1+. Polylang (free) for languages: Greek default, English second; French and CJK ready.

## Setup
1. Clone or copy the repository into `wp-content/themes/` and activate **Dora Stratou**. Activation creates the default kinds and refreshes permalinks.
2. Settings → General: timezone **Europe/Athens** (the season switch reads the month in the site timezone).
3. Settings → Permalinks: "Post name".
4. Settings → Reading: a static front page, and a "News" page as the posts page.
5. Appearance → Menus: assign *Main menu*, *Top bar*, *Footer: the theatre*, *Footer: social links*.
6. Appearance → Customize → **Dora Stratou**: default colour theme, season (automatic or forced), hero texts and photo per season, contact details.
7. Settings → General → Site Language: **Ελληνικά**. This sets the interface language (and WordPress's own Greek dates) when Polylang is off; with Polylang, each language sets its own locale.
8. Polylang → Languages: add Ελληνικά (default) and English. The ΕΛ / EN switcher appears in the header (and next to the menu button on mobile) once two languages exist.
9. Polylang → Languages → Translations: translate Customizer texts you have changed (registered under "Dora Stratou theme"). Untouched texts use the theme's built-in Greek or English placeholder for the language being shown, so pages never mix languages.

## Content model (first draft, to be confirmed)
- **News**: built-in posts. Mark a post *sticky* to show it in the home announcement bar for 14 days.
- **Programme** (`ds_event`): performances, classes, workshops, told apart by the **Kind** taxonomy (`show`, `class`, `workshop`).
  Fields: start/end date, time, venue, main action (book/register/info/none), action link, status (scheduled/changed/cancelled/full) + note, featured.
  All fields are in the REST API (`show_in_rest`) for the secretariat assistant.
- **Stories** (`ds_story`): "Life at the theatre". Fields: label (e.g. "Βίντεο · 6′"), lead story flag.
- **People** (`ds_person`): the Association's people. Title = name, featured image = photo, excerpt = lead, content = bio. Fields: role (optional), featured (own large section), small label, key facts (`number = text` per line), photo caption, "Read more" link. Listed by the **Group** taxonomy (`board` Administration, `associates` Close associates; staff can add more, each with an order number). Order inside a group = the *Order* field.
  Shown by the page template **People (Association)**: featured people first (alternating sides), then each group as a grid. Photo frame (round / square) in Customize → Dora Stratou → appearance.
- **Pages** for the rest.

## Home page order
Hero (with **Dance lessons / Dance performances** buttons in season order) → announcement (sticky news) → **Theatre / School / Association** chapter cards → now at the theatre → don't miss → life at the theatre → groups → news → **find us** (map) → newsletter.

The chapter cards are links. Each goes to the page chosen in Customize → Dora Stratou → *Home: Theatre, School and Association cards*; if none is chosen, to the link typed there; if neither, to a published page with the same title as the card (e.g. "Το Θέατρο", "Η Σχολή", "Το Σωματείο"). If nothing matches, logged-in editors see the card link to that Customizer section. Photo = chosen image, else the page's featured image. Add the same three pages to the main menu.

## Map ("Find us")
The home map shows all three places. The Theatre and the School are at the same venue, so they share one split pin with both icons and one label; the Association has its own pin at the offices. Any page can end with a one-pin map: pick Theatre, School or Association in the page's **Map** box (sidebar). Code: `inc/places.php` (`ds_places()`, `ds_map_pins()` merges places with identical coordinates) and `template-parts/map.php`.

Leaflet 1.9.4 (bundled in `assets/vendor/leaflet`, BSD-2). Tiles: with a free CARTO key (Customize → *Map*; required by CARTO since 25 Sep 2026, request at carto.com/basemaps/apikey) the CARTO dark/light styles; without one, OpenStreetMap's standard tiles tinted in CSS to match the theme (fine for a low-traffic site under the OSM tile usage policy). No Google cookies; each place has a Google Maps directions link. Pins use `assets/img/icons/theatre.svg`, `school.svg` and `office.svg`. Names and addresses come from the footer fields; coordinates are in Customize → Dora Stratou → *Map*.

## Seasons
`ds_season()` returns `winter` (Oct–Apr, school leads) or `summer` (May–Sep, performances lead). It picks the hero texts/photo, the order of the hero buttons (lessons / performances), and the kinds that lead the "Don't miss" cards. Editors can preview with `?ds_season=summer`. To force a season: Customize → Dora Stratou → *Appearance and season*, or the **Season** menu in the admin bar (Automatic / School season / Summer season).

## Booking (placeholder only in v1)
- The header's Book button is hidden until booking is turned on (`add_filter( 'ds_core_booking_enabled', '__return_true' )`). The header shows ΕΛ / EN (Polylang) and a sun / moon dark-light icon instead.
- Every Book/Register button calls `ds_core_booking_url( $post_id )`: the entry's own action link, else the `ds_core_booking_url` filter, else the entry page `#booking` block ("coming soon, contact the office").
- `GET|POST /wp-json/ds/v1/booking/<id>` answers **501** `ds_booking_not_available` with the entry summary. A ticketing integration replaces it via the `ds_core_booking_handler` filter and turns on `ds_core_booking_enabled`.

## Front end
- Mobile first; desktop layout from 1000px.
- Self-hosted fonts (no Google requests): Noto Serif Display 300/400/300i and Commissioner variable, Latin, Latin Ext, Greek subsets.
- Dark/light: follows the visitor's device by default, falling back to dark when the device has no preference. The switch is only in the mobile menu; a visitor's choice is kept in `localStorage` and applied before first paint.
- Scroll reveal with IntersectionObserver; content stays visible without JS and with reduced motion.
- Slim square controls: 1px outline buttons, text links with a hairline dash, underlined text tabs.
- Greek caps: `text-transform: uppercase` with `lang="el"` drops the tonos.
- CJK: `:lang(zh|ja|ko)` switch font stacks and remove tracking.
- The seal is a CSS mask, so it takes the theme colour (seal brown on linen, warm white on dark).

## Translations
Interface strings are English in code, Greek in `languages/el.po` (text domain `dora-stratou`).
After editing a .po: `python3 tools/make-mo.py <file.po>`.

## Not in this scaffold
Stratou display font, archive section, ticketing, newsletter provider (form posts nowhere until `ds_newsletter_action` is set), the secretariat assistant module.
