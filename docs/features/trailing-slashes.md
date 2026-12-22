# Trailing slashes

> [!TIP]
> **In short:** If your page URLs look like `/about.html/`, turn on **Remove
> Trailing Slash** to get `/about.html`.

The trailing slash is the `/` at the end of a URL. WordPress adds it to pages
when your structure under **Settings → Permalinks** ends with one, as in
`/%postname%/`.

The settings screen shows only the options that make sense for your site.

## Your permalinks end with a slash

| Setting | What it does | Default |
| --- | --- | --- |
| **Remove Trailing Slash** (Page URLs) | Ends page URLs without `/`. | Off |
| **Remove Trailing Slash** (Posts Page URL) | Ends the posts page URL without `/`. | Off |

## Your permalinks have no slash

Page URLs have none either, so there is nothing to remove. For the posts page
you can turn on **Add Trailing Slash** when it uses a
[custom URL](posts-page.md).

## Visitors who use the other form

WordPress redirects them. With **Remove Trailing Slash** on, `/about.html/`
goes to `/about.html`.

---

**Related:** [Page URLs](page-urls.md) · [Posts page URL](posts-page.md)
