# Search and sharing (SEO)

The theme handles SEO itself. No SEO plugin is needed.

## What the theme outputs

On every page:

- `<title>` as "Page · Site name".
- Meta description, taken from the **Search and sharing** box. When that's empty it falls back to the excerpt, then the start of the text, then the site tagline (Settings → General).
- Open Graph and Twitter tags for link previews (title, description, page address, image, language). The image is the featured image, or the hero photo when there's none.
- Structured data (JSON-LD): the theatre as an organisation on the home page, plus an Event for each Programme entry (date, time, venue, and status, so a cancelled performance shows as cancelled), a Person for each person and a NewsArticle for each news post.
- Polylang adds the language alternates (hreflang). The theme adds the matching `og:locale` tags.

Sitemap: WordPress itself builds it at `/wp-sitemap.xml`. Entries marked **Hide from search engines** and user pages are left out.

## Search and sharing box

It's in the side column of pages, news, Programme entries, Stories and People.

| Field | Use |
| --- | --- |
| Description | About 150 characters, written for search results. One per language: write it in each translation. |
| Hide from search engines | Adds `noindex` and removes the page from the sitemap. Use it for thank-you pages, drafts made public, and old pages kept only for links. |

The organisation's address in the structured data comes from Customize → Dora Stratou → Texts (theatre address). It stays out until the placeholders such as `[ΑΡ.]` are replaced.

## Trying an SEO plugin

To compare the theme's output with a plugin (Yoast SEO, Rank Math, SEOPress or The SEO Framework), install the plugin on staging. When one of these is active, the theme stops printing its own tags, so nothing appears twice. The Search and sharing box stays but no longer has any effect. Deactivate the plugin and the theme takes over again.

To compare, view the page source of the home page, a Programme entry and a news post, once with the plugin and once without, and check the [Rich Results Test](https://search.google.com/test/rich-results).
