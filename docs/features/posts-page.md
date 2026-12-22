# Posts page URL

> [!TIP]
> **In short:** Give the page that lists your posts a URL of its own, such as
> `/news.html`, without renaming the page.

## What you need first

A separate posts page. Go to **Settings → Reading**, choose **A static page**
and select a **Posts page**. Without one, this section only shows a button to
that screen.

## Set a custom URL

1. Go to **Settings → WP Page Extension** and find **Posts Page URL**.
2. Turn on **Use a Custom URL**.
3. Enter a **Custom Slug**, such as `blog` or `news.html`. Folders are not
   supported.
4. Turn on **Redirect the Original URL** if the posts page had another URL
   before.
5. Click **Save Changes**.

Menus and sitemaps use the new URL, because they read it from WordPress.

## Settings

| Setting | What it does | Default |
| --- | --- | --- |
| **Use a Custom URL** | Off: the posts page follows the **Page URL Structure**, like any other page. | Off |
| **Custom Slug** | The last part of the URL. | Empty |
| **Redirect the Original URL** | Sends the original URL, and its `/page/2/` pages, to the custom one with a 301 redirect. Parameters such as `?utm_source=` are kept. | Off |
| **Remove Trailing Slash** or **Add Trailing Slash** | See [Trailing slashes](trailing-slashes.md). | Off |

## The slug is already used

If a page or post has the same URL, the plugin saves your settings and warns
you: visitors would see your posts page in place of that content. Choose
another slug.

---

**Related:** [Page URLs](page-urls.md) ·
[Settings screen](../settings/settings-screen.md)
