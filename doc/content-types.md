# Content types

There are four kinds of content. Programme and Stories are the theme's own; News and Pages are WordPress's.

## Programme (`ds_event`)

Every dated thing the theatre offers apart from the regular weekly lessons (those are **Lessons**, see [lessons.md](lessons.md)). That means performances, summer lessons, seminars, workshops, lectures, festivals, the congress, auditions, and special events such as the cancellation of one lesson. One entry is one performance run (for example 10/6–20/6, dances from Crete, Pontos and Epirus), one seminar or one workshop. Public URL: `/programme/`. Supports title, body, excerpt, featured image and revisions.

The **Programme details** box under the editor holds these fields:

| Field | Key | Type | What it does on the site |
| --- | --- | --- | --- |
| Start date | `ds_start` | date | Required in practice. Lists are sorted by it; entries without it never appear in lists |
| End date | `ds_end` | date | Optional. A run or course stays "upcoming" until this date |
| Time | `ds_time` | free text | Shown as typed, e.g. `21:30` or `Tue & Thu 18:00` |
| Venue | `ds_venue` | text | Shown on cards and the entry page |
| Main action | `ds_action` | Book / Register / More info / None | The entry's button (default More info). Book and Register show only when an Action link is set or online booking is on; otherwise the button shows More info. Performances need no booking, so leave them on More info |
| Action link | `ds_action_url` | URL | External ticketing or form. Empty = the site's booking placeholder |
| Status | `ds_status` | Scheduled / Changed / Cancelled / Sold out | Anything but Scheduled shows a status tag; Cancelled also strikes the row |
| Status note | `ds_status_note` | text | Added after the tag, e.g. "Changed: Moved to 22:00" |
| Fee | `ds_fee` | text | Free text, e.g. "€200 (€160 for CID members)" |
| How to take part | `ds_registration` | text | e.g. "Registration at the office" |
| Availability | `ds_availability` | Running / On request / Past activity | Past activity keeps the entry as a record of past work, without dates |
| Feature on the home page | `ds_featured` | tick box | Puts the entry first in line for "Don't miss" |

The **Sessions and related lesson** box adds:

- **Sessions** (`ds_sessions`): one line per meeting (date, start, end) for a seminar or course on set dates.
- **Related lesson** (`ds_course_ref`) and **Schedule line** (`ds_slot_index`): to cancel one meeting of a regular lesson, add an entry of kind *Special event or cancellation* with status Cancelled and the date, then pick the lesson. The timetable shows "Cancelled on …" for the next 14 days. |

The Programme list in the dashboard has extra **Date** (sortable) and **Status** columns, and a Kinds column.

What counts as upcoming: start date today or later, or end date today or later. The public programme and kind pages show those, soonest first, 20 per page; `?past=1` on the URL shows past entries, newest first.

## Kinds (`ds_kind`)

The category of a Programme entry. The theme creates these, and their slugs are fixed keys it depends on: `show` (Performance), `workshop`, `seminar`, `summer-lessons`, `lecture`, `festival`, `congress`, `audition` and `special` (special event or cancellation). Rename the display names freely, but don't change the slugs. The old `class` kind is no longer created, because regular lessons are now Lessons. Any existing class entries keep working. In summer the home page leads with `show` and `summer-lessons`, and the rest of the year with `workshop`, `seminar`, `lecture` (and `class`). The filter tabs are All, Performances, Workshops, Seminars and Lectures. Give each entry exactly one kind; the theme reads the first one.

## Locations and Audiences (`ds_location`, `ds_audience`)

Tick boxes on Lessons and Programme entries. **Location**: Filopappou Hill, Plaka, Online. **Audience**: Adults, Children, Teens, Schools, Agencies, Researchers. Add more freely; keep the slugs of the ones the theme created. The programme filters by them on the URL: `/programme/?location=plaka`, `/programme/?audience=children`. In the timetable a lesson that is not at Filopappou shows its location under the time.

## Publications (`ds_publication`)

Catalogue of books, CDs, DVDs and journals, no shop. Public URL: `/publications/`, filter with `?pubtype=book`. Title = name, **Cover** = featured image, excerpt = one-line summary, content = description. The **Publication details** box has Author or editor, Year, Language, Details (one per line: pages, ISBN, tracks …), Where to get it, and an optional Link. Types (`ds_pubtype`): Books, CDs, DVDs, Journals, Research. Order with the **Order** field (lowest first), then newest.

## Stories (`ds_story`)

"Life at the theatre": articles, video, audio, photo essays. Public URL: `/stories/`. The **Story details** box in the sidebar has:

- **Label** (`ds_label`): short tag above the title, e.g. "Video · 6′".
- **Lead story on the home page** (`ds_featured`): the lead slot. Without one, the newest story leads. Three more stories follow it.

## News (Posts)

Normal WordPress posts. The home shows the latest three. Mark a post **sticky** (post sidebar → "Stick to the top of the blog") and it appears in the announcement bar under the hero for 14 days from its publish date; only the newest sticky post shows.

## Pages

Normal pages. Three matter to the home: the **Theatre**, **School** (Η Σχολή) and **Association** (Το Σωματείο) pages, which the three chapter cards link to. Each page has a **Map** box in the sidebar: pick Theatre, School or Association to end the page with a one-pin map and directions (see [Theme settings](customizer.md)).

All Programme and Story fields are exposed in the REST API, ready for the planned secretariat assistant.
