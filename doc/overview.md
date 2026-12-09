# Overview

The Dora Stratou theme is one package: it carries the design and also registers two content types, a Kind taxonomy, a Season switch and a Customizer panel. Everything else is standard WordPress.

| Where in the dashboard | What it is | Added by |
| --- | --- | --- |
| Posts | News. A sticky post shows in the home announcement bar | WordPress, used by the theme |
| Programme | Performances, classes, workshops (`ds_event`) | Theme |
| Programme → Kinds | Performance / Class / Workshop (`ds_kind`) | Theme |
| Stories | "Life at the theatre" pieces (`ds_story`) | Theme |
| Pages | Theatre, Association and all other static pages | WordPress |
| Admin bar → Season | Quick switch: Automatic / School season / Summer season | Theme |
| Appearance → Customize → Dora Stratou | Colour theme, season, hero texts and photos, buttons, chapter cards, map, contact texts | Theme |
| Appearance → Menus | Four menu locations | Theme |
| Languages (Polylang) | Greek default, English second; translation of entries and Customizer texts | Polylang plugin, wired by the theme |

If the theme is ever replaced, move `inc/content/` into a small plugin first, otherwise Programme and Stories disappear from the dashboard (the entries stay in the database).
