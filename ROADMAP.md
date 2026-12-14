# Roadmap

What is done, what comes next, and the rules every new snippet must follow.

## Done: v1.0.0

- 10 snippets: emojis, `<head>` cleanup, Dashicons, revisions, Heartbeat, jQuery Migrate, defer, featured image preload, cart fragments, WooCommerce assets.
- Must-use plugin loader with every snippet **off by default**.
- [Step-by-step guide](docs/GUIDE.md) and [an explanation of every snippet](docs/SNIPPETS.md).

## Next: v1.1.0

- [ ] `disable-xmlrpc`: turn off XML-RPC (attack target, rarely used), with a note on Jetpack and the mobile app.
- [ ] `self-host-google-fonts-check`: a notice showing which Google Fonts are still loaded from Google's servers.
- [ ] `lazy-load-iframes`: `loading="lazy"` on YouTube and Maps embeds below the fold.
- [ ] `woocommerce-disable-marketing-hub`: hide WooCommerce Marketing and remote inbox requests in the admin.
- [ ] `elementor-unused-assets`: stop Elementor's Google Fonts and Font Awesome loading when the site uses its own.

## Later: v1.2.0

- [ ] A "Snippets" status screen under **Tools** that lists which snippets are on (read only, no settings to break).
- [ ] Automated checks on every change: PHP lint for PHP 7.2 to 8.4, and WordPress Coding Standards.
- [ ] Test each snippet on a fresh WordPress + WooCommerce install with `wp-env` before each release.

## Ideas (open an issue to vote)

- WP-CLI command: `wp ua-speed status`.
- A Code Snippets import file (`.json`) so non-developers can import all snippets in one click.

## Rules for every snippet

1. **One file, one job.** A snippet does one thing and can be turned off on its own.
2. **Off by default** in the loader if it can break anything visible.
3. **No data is deleted** when a snippet is turned on. If it trims data later (like revisions), the docs say so clearly.
4. **Explained in [SNIPPETS.md](docs/SNIPPETS.md)** with: the problem, how it works, "do you need it?", how to check it worked, when to skip, how to undo.
5. **Tested** on the latest WordPress and WooCommerce, and linted for PHP 7.2+.
6. Uses WordPress APIs (hooks, `wp_dequeue_*`, script strategy), never search-and-replace on HTML.
