# Troubleshooting

> [!TIP]
> **In short:** Most problems are solved by clearing the cache and clicking
> **Save Changes** again on the settings screen.

## All pages are not found

1. Clear the cache of your caching plugin, your host and your CDN.
2. Go to **Settings → WP Page Extension** and click **Save Changes**, even if
   you changed nothing. This rebuilds the rewrite rules.
3. Open a **post**. If posts are not found either, the problem is not in this
   plugin: your server does not send requests to WordPress. Check
   **Settings → Permalinks** or ask your host.

## .php pages are not found

**Test URLs** says that your server answered "not found" without asking
WordPress. Or you see "File not found", "No input file specified" or a plain 404 page that
does not look like your site. The server looked for a real `.php` file and
never asked WordPress.

Ask your host to send requests for `.php` files that do not exist to
WordPress' `index.php`. On nginx that is a `try_files` line in the PHP
location:

```nginx
location ~ \.php$ {
	try_files $uri /index.php?$args;
	# … your existing fastcgi settings …
}
```

If that is not possible, use `.html` instead. The same can happen with `.asp`,
`.aspx` and `.shtml` on servers that handle those files themselves.

## An old URL does not redirect

1. Check that **Redirect Old URLs** is on and that the old structure is in the
   list below it. Structures you replaced before version 2.0.1 are not known.
2. Check that the page is published and its slug is the same as before.
3. Clear all caches: some also store "not found" pages.

## The settings have no effect

The screen says "Your site uses plain permalinks". Choose any other structure
under **Settings → Permalinks**.

## URLs end with a slash after the extension

Turn on **Remove Trailing Slash**. See
[Trailing slashes](../features/trailing-slashes.md).

## A page shows my posts instead of its content

Its URL is the same as the **Custom Slug** of your posts page. Change one of
them.

## Too many redirects

1. Clear all caches, and the cookies and cache of your browser.
2. Check your redirect plugin and your server for a rule that sends the new
   URL back to the old one, or adds a `/` this plugin removes.

## Report a problem

Write in the
[support forum](https://wordpress.org/support/plugin/change-wp-page-permalinks/)
or open an
[issue on GitHub](https://github.com/iamsayan/change-wp-page-permalinks/issues).
Include your structure from **Settings → Permalinks** and your **Page URL
Structure**. For a security problem, do not post details in public: use the
[contact form](https://www.sayandatta.co.in/contact/) of the author.

---

**Related:** [FAQ](faq.md) · [Page URLs](../features/page-urls.md)
