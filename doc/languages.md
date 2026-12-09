# Languages

Languages run on the free **Polylang** plugin: Greek is the default, English the second. The ΕΛ / EN switcher appears in the header (and next to the menu button on mobile) once both languages exist under Languages.

| What | How it is translated |
| --- | --- |
| Programme entries, Stories, News, Pages | Polylang's language box on each entry: create the English translation from the Greek one |
| Kinds | Translate each kind under Programme → Kinds. The English term gets its own slug; the theme still recognises it through the Greek original |
| Customizer texts | Under Languages → Translations, group "Dora Stratou theme". A text appears there only after you change it from the placeholder |
| Interface words ("Now at the theatre", "Full calendar", button labels) | Built into the theme (`languages/el.po`); changed by the developer, not in the dashboard |
| Menus | One menu per language per location |

**Fields copied between translations.** On a Programme entry, start date, end date, main action, action link, status and featured are kept the same in Greek and English when a translation is created, so a date change is not stale in one language. Time, venue and status note are text and must be edited per language. On a Story, the lead flag is copied and the label is per language. Check both languages after changing a date or status.

**Placeholders follow the language.** An untouched Customizer text shows the Greek placeholder on Greek pages and the English one on English pages, so pages never mix languages. Once a text is edited, enter its English version under Languages → Translations, or English pages will show the Greek text.

French and Chinese are planned later; the layout already handles non-Latin scripts.
