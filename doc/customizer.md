# Theme settings (Customizer)

All theme settings are in **Appearance → Customize → Dora Stratou**, in seven sections. Texts left untouched show the theme's built-in placeholder in the language being viewed (Greek or English); bracketed placeholders like `[ΤΗΛΕΦΩΝΟ]` are still missing facts.

| Section | Settings | Notes |
| --- | --- | --- |
| Appearance and season | Default colour theme (follow device / dark / light); Home page season | Following the device falls back to dark. Visitors can switch dark/light from the mobile menu and the header icon; their choice is remembered in their browser |
| Home hero: summer | Background photo, small label, title, line under the title, secondary link text and link | Empty photo = the bundled archive photo. The secondary link shows only when both text and link are filled |
| Home hero: school season | Same fields as summer | Used October to April, or when School season is forced |
| Home: Theatre, School and Association cards | Per card: page, fallback link, photo, small label, title, text, link text | Link order: chosen page (its translation per language) → typed link → a published page with the same title as the card → for logged-in editors only, a link to this section. Photo: chosen image, else the page's featured image |
| Home: hero buttons | Lessons and Performances: button text and link | Empty link = the programme filtered by Class or by Performance. Order follows the [season](season.md) |
| Map | Show home map on/off; CARTO key; theatre/school and office coordinates | The home shows all places (Theatre and School share one split pin). A page shows one pin when a place is picked in its Map box. Without a CARTO key the map uses tinted OpenStreetMap tiles. Coordinates: right-click the spot in Google Maps and copy. Defaults are approximate |
| Name, groups, contact | Hero photo caption; header name (two lines); full name for the footer; groups band label, title, text, button, link; theatre and office names and addresses; map heading and directions text; newsletter text | Names and addresses feed both the footer and the map pins |

## Menus

**Appearance → Menus** has four locations: *Main menu*, *Top bar*, *Footer: the theatre*, *Footer: social links*. Add the Theatre and Association pages to the main menu too. With Polylang, each language gets its own menu per location.

## Front page and news page

Settings → Reading: a static front page (the theme's home layout) and a page called News as the posts page. Settings → Permalinks: "Post name".

## Home page, top to bottom

Hero → announcement (sticky news) → Theatre / School / Association cards → Now at the theatre (next 8 entries, with All / Performances / Classes / Workshops tabs) → Don't miss → Life at the theatre → groups band → news → Find us map → newsletter. Sections with no content (no stories, no news) hide themselves.

## Placeholders that are not live yet

- **Booking**: every Book / Register button goes to the entry's Action link, or to a "coming soon, contact the office" block on the entry page. The header Book button is hidden until booking is turned on in code.
- **Newsletter**: the form is shown but submits nowhere until a provider is connected in code.
