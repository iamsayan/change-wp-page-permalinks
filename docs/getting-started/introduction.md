# Introduction

> [!TIP]
> **In short:** WordPress lets you choose the URLs of posts, but not of pages.
> This plugin adds that choice, for example `/about.html` instead of
> `/about/`.

## When it helps

- **You are moving an old site to WordPress.** If the old pages were
  `/about.html` or `/contact.aspx`, your new pages can keep those URLs. Links,
  bookmarks and search results keep working.
- **You want pages in a folder**, for example `/pages/about`.
- **Your posts page needs its own URL**, for example `/news.html`.

If you are starting a new site with no old URLs to keep, you do not need an
extension. It gives no advantage in search results by itself.

## What it does

- [Page URLs](../features/page-urls.md): add `.html`, `.htm`, `.php`, `.asp`,
  `.aspx`, `.shtml` or any other ending, and folders.
- [Trailing slashes](../features/trailing-slashes.md): end page URLs without
  the `/`.
- [Posts page URL](../features/posts-page.md): a custom URL for the page that
  lists your posts, with an optional redirect.
- [Media files](../features/media-files.md): attachment pages keep working.

## What it does not do

- It does not change the URLs of posts, categories or custom post types. Use
  **Settings → Permalinks** for posts.
- It has one structure for all pages. You cannot choose an extension per page.
- It does not create real files. WordPress still builds every page.

---

**Related:** [Installation](installation.md) · [Quick start](quick-start.md)
