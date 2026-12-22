# Media files

> [!TIP]
> **In short:** You do not need to do anything. Attachment pages of images and
> other files keep working when you change the page structure.

An attachment page is a page WordPress makes for a file in the media library.
The file itself, for example `/wp-content/uploads/photo.jpg`, never changes
its URL.

| The file is attached to | Attachment page with `/%pagename%.html` |
| --- | --- |
| The page "About" | `/about/photo.html` |
| Nothing | `/photo/` |
| A post | Below the post's URL, as without the plugin |

> [!NOTE]
> Sites created with WordPress 6.4 or later have attachment pages turned off:
> WordPress sends visitors to the file instead.

---

**Related:** [Page URLs](page-urls.md) · [FAQ](../help/faq.md)
