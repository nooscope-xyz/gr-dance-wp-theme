# Lessons and the timetable

**Lessons** (in the dashboard menu) holds the school's regular weekly dance lessons: one entry per row of the timetable, such as Level A, Pontic dances or the children's class. Anything occasional goes in **Programme** instead: summer lessons, seminars, workshops, lectures and one-off courses.

## A lesson

| Field | Use |
| --- | --- |
| Title | The name in the timetable |
| Excerpt | A short description (optional) |
| Level | A small tag next to the name: A, Beginners, 8–12 |
| Availability | **Running**: in the timetable. **On request**: in the timetable, marked "On request". **Past activity**: hidden from the timetable and kept as a record (embroidery, ancient orchesis) |
| Status note | Shown under the name, such as "Suspended" or "Starts 12 October" |
| Weekly schedule | One line per weekly meeting: day, start and end. From and Until are optional |
| Teacher | Picked from People (optional) |
| Order (Page attributes) | The row order in the timetable, lowest number first |

## Changes during the year

The weekly schedule stays the same all year, so you only edit it when something changes.

- **A class moves to another day or hour.** Don't edit the old line. Set its **Until** to the last date of the old time, then add a new line with the new day and time and **From** the first new date. The timetable switches over on that date by itself.
- **One meeting is cancelled.** Leave the lesson as it is and add a Programme entry for the cancellation (a special event).
- **A class pauses.** Write it in the Status note, such as "Suspended until 15 January".
- **New year.** Change Customize → Dora Stratou → Name, groups, contact → **School: academic year**, then adjust only the lessons that change.

## Showing the timetable

Put the shortcode `[ds_timetable]` on the School page, inside a Shortcode block. Wide screens show a table with one row per lesson and one column per weekday (Saturday and Sunday appear only when a class meets then); the table may run wider than the text, up to the page width. Phones, tablets and phones held sideways show a list per day instead (two columns of days on tablets), so the page never scrolls sideways.

The School page imported from the old site still holds the old timetable as a plain **Table** block. Delete that block and use `[ds_timetable]` (or the *Timetable* pattern): the plain table only scrolls sideways on phones, with the class names pinned on the left, and it does not follow lesson changes or cancellations. The timetable PDF and the school rules stay as attachments on the page.
