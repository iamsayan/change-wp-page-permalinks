# Writing guide for the WP Page Permalink Extension docs

Read this before you write or edit a page in `docs/`. The docs describe
WP Page Permalink Extension **2.0.1**. They are plain GitHub Markdown; there
is no build step.

## Accuracy

1. **Every statement must come from the code.** Labels and help texts are in
   `templates/admin.php`, options in `inc/Settings.php`, URLs in
   `inc/Rewrite/`. If you cannot confirm something, leave it out.
2. **Use the exact UI wording**, in **bold**: "Turn on **Remove Trailing
   Slash**."
3. Never write secrets, real e-mail addresses or customer data. Use
   `example.com`.
4. Requirements: WordPress 6.0+, PHP 7.4+.

## Style

- Write for a site owner who may be new to WordPress. The `developers/` pages
  may stay technical.
- Start each page with a `> [!TIP]` box that says **In short:** what the page
  helps you do.
- Tasks first, details later. Short sentences, one idea each.
- US English, second person, present tense. No marketing words.
- Use `[!CAUTION]` before anything that can break links to a site.

## Format

- One `#` heading per page, in sentence case. Body headings start at `##`.
- Links are relative and end in `.md`: `[FAQ](../help/faq.md)`.
- FAQ answers go in `<details><summary>…</summary>` blocks, with a blank line
  after the summary.
- End every page with a `---` line and a **Related:** line.
- Add new pages to `docs/README.md` and `docs/_sidebar.md`, then run
  `python3 .github/scripts/check-docs-links.py`.
