# Page URLs

> [!TIP]
> **In short:** The **Page URL Structure** is the pattern for all page URLs.
> `%pagename%` stands for the page name; everything around it is up to you.

## Set the structure

1. Go to **Settings → WP Page Extension**.
2. Click one of the buttons under **Page URL Structure**, or type your own.
3. Check the URLs in the **Your URLs** box and click **Save Changes**.

| Structure | The page "About" | Its child page "Team" |
| --- | --- | --- |
| empty (**No extension**) | `/about/` | `/about/team/` |
| `/%pagename%.html` | `/about.html` | `/about/team.html` |
| `/pages/%pagename%` | `/pages/about` | `/pages/about/team` |
| `/pages/%pagename%.html` | `/pages/about.html` | `/pages/about/team.html` |

Whether a URL ends with `/` depends on your permalinks. See
[Trailing slashes](trailing-slashes.md).

## Extensions

The buttons offer `.html`, `.htm`, `.php`, `.asp`, `.aspx` and `.shtml`. You
can type any other ending. As a shortcut, type only the ending, such as
`.xhtml`; the plugin saves it as `/%pagename%.xhtml`.

> [!WARNING]
> Many servers look for a real file when a URL ends in `.php`, and never ask
> WordPress. The URL test after you save tells you. See
> [.php pages are not found](../help/troubleshooting.md#php-pages-are-not-found).

## Folders

Write the folder before `%pagename%`, as in `/pages/%pagename%`.

## What a structure may contain

- `%pagename%`, exactly once. Without it the structure is not saved and you
  see a message.
- Letters of any language, digits and `-` `_` `.` `~` `/`. Other characters
  are removed, and spaces become `-`.

## Old URLs

With **Redirect Old URLs** on, which is the default, an old page URL sends the
visitor to the new one with a **301 redirect**. Parameters such as
`?utm_source=` are kept.

- It works for the WordPress default and for the last 10 structures you
  replaced since version 2.0.1. The settings screen lists them.
- It only acts when WordPress finds nothing at the old URL, so a new page or
  post there is never hidden.
- It does not remember an earlier **Custom Slug** of your posts page.
- It needs the plugin to be active, and your server must send the old URL to
  WordPress.
- It does not know URLs from a site you had before WordPress, unless they fit
  one of these structures. Use a redirect plugin for those.

Your homepage keeps its address: `/`.

---

**Related:** [Trailing slashes](trailing-slashes.md) ·
[Troubleshooting](../help/troubleshooting.md) · [Hooks](../developers/hooks.md)
