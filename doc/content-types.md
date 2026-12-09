# Content types

There are four kinds of content. Programme and Stories are the theme's own; News and Pages are WordPress's.

## Programme (`ds_event`)

Every dated thing the theatre offers: a performance, a class or a workshop. One entry = one show run, one course or one workshop. Public URL: `/programme/`. Supports title, body, excerpt, featured image and revisions.

The **Programme details** box under the editor holds these fields:

| Field | Key | Type | What it does on the site |
| --- | --- | --- | --- |
| Start date | `ds_start` | date | Required in practice. Lists are sorted by it; entries without it never appear in lists |
| End date | `ds_end` | date | Optional. A run or course stays "upcoming" until this date |
| Time | `ds_time` | free text | Shown as typed, e.g. `21:30` or `Tue & Thu 18:00` |
| Venue | `ds_venue` | text | Shown on cards and the entry page |
| Main action | `ds_action` | Book / Register / More info / None | Label of the entry's button (default Book) |
| Action link | `ds_action_url` | URL | External ticketing or form. Empty = the site's booking placeholder |
| Status | `ds_status` | Scheduled / Changed / Cancelled / Sold out | Anything but Scheduled shows a status tag; Cancelled also strikes the row |
| Status note | `ds_status_note` | text | Added after the tag, e.g. "Changed: Moved to 22:00" |
| Feature on the home page | `ds_featured` | tick box | Puts the entry first in line for "Don't miss" |

The Programme list in the dashboard has extra **Date** (sortable) and **Status** columns, and a Kinds column.

What counts as upcoming: start date today or later, or end date today or later. The public programme and kind pages show those, soonest first, 20 per page; `?past=1` on the URL shows past entries, newest first.

## Kinds (`ds_kind`)

The category of a Programme entry. Three are created on theme activation and their slugs are fixed keys the theme depends on: `show` (Performance), `class` (Class), `workshop` (Workshop). Rename the display names freely; do not change these three slugs. New kinds (e.g. seminar) can be added without code, but the home filter tabs and the season logic only know the three defaults. Give each entry exactly one kind; the theme reads the first one.

## Stories (`ds_story`)

"Life at the theatre": articles, video, audio, photo essays. Public URL: `/stories/`. The **Story details** box in the sidebar has:

- **Label** (`ds_label`): short tag above the title, e.g. "Video · 6′".
- **Lead story on the home page** (`ds_featured`): the lead slot. Without one, the newest story leads. Three more stories follow it.

## News (Posts)

Normal WordPress posts. The home shows the latest three. Mark a post **sticky** (post sidebar → "Stick to the top of the blog") and it appears in the announcement bar under the hero for 14 days from its publish date; only the newest sticky post shows.

## Pages

Normal pages. Two matter to the home: the **Theatre** page and the **Association** (Το Σωματείο) page, which the two chapter cards link to (see [Theme settings](customizer.md)).

All Programme and Story fields are exposed in the REST API, ready for the planned secretariat assistant.
