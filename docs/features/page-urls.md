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
> WordPress. Open a page after you save. See
> [.php pages are not found](../help/troubleshooting.md#php-pages-are-not-found).

## Folders

Write the folder before `%pagename%`, as in `/pages/%pagename%`.

## What a structure may contain

- `%pagename%`, exactly once. Without it the structure is not saved and you
  see a message.
- Letters of any language, digits and `-` `_` `.` `~` `/`. Other characters
  are removed, and spaces become `-`.

## Old URLs

WordPress often finds the new address of an old URL by itself, but it does not
promise it. If other sites or search engines link to your pages, add **301
redirects** from the old URLs to the new ones with a redirect plugin.

Your homepage keeps its address: `/`.

---

**Related:** [Trailing slashes](trailing-slashes.md) ·
[Troubleshooting](../help/troubleshooting.md) · [Hooks](../developers/hooks.md)
