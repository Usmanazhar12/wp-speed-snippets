# WordPress & WooCommerce Speed Snippets

Small, commented PHP snippets I use when speeding up WordPress, Elementor and WooCommerce sites. Each file does one thing, says when it is safe to use, and says when you should skip it.

No settings page, no tracking, no upsell. Copy the ones you need.

## Start here

New to this? Read these two pages first. They explain everything in plain words.

1. **[Step-by-step guide](docs/GUIDE.md):** backup, staging, measure, install, test, go live, undo.
2. **[What each snippet does, and why](docs/SNIPPETS.md):** the problem it fixes, how it works, how to check if you need it, how to check it worked, and when to skip it.

Plans for new snippets are in the [roadmap](ROADMAP.md).

Prefer one long read? The article [10 small PHP snippets that make WordPress lighter (and when NOT to use them)](https://dev.to/usmanazhar_dev/10-small-php-snippets-that-make-wordpress-lighter-and-when-not-to-use-them-37be) on dev.to walks through all ten.

## The snippets

| Snippet | What it does | Safe for |
|---|---|---|
| [disable-emojis](snippets/disable-emojis.php) | Removes the emoji script, styles and DNS prefetch | Almost every site |
| [clean-wp-head](snippets/clean-wp-head.php) | Removes the WP version, RSD link and shortlink from `<head>` | Almost every site |
| [dashicons-logged-in-only](snippets/dashicons-logged-in-only.php) | Loads the admin icon font only for logged-in users | Most sites |
| [limit-post-revisions](snippets/limit-post-revisions.php) | Keeps the last 5 revisions per post | Almost every site |
| [heartbeat-control](snippets/heartbeat-control.php) | Heartbeat every 60s, off on the front end | Most sites, busy WooCommerce admins |
| [remove-jquery-migrate](snippets/remove-jquery-migrate.php) | Drops jQuery Migrate on the front end | Up-to-date themes and plugins (test first) |
| [defer-scripts](snippets/defer-scripts.php) | Defers chosen scripts with the WordPress 6.3+ `strategy` API | WordPress 6.3+, no JS-delay plugin |
| [preload-featured-image](snippets/preload-featured-image.php) | Preloads the featured image (often the LCP element) with its srcset | Templates that show it above the fold |
| [woocommerce-cart-fragments](snippets/woocommerce-cart-fragments.php) | Stops the cart fragments AJAX call when the cart is empty | WooCommerce stores |
| [woocommerce-assets-only-on-shop](snippets/woocommerce-assets-only-on-shop.php) | Loads WooCommerce CSS/JS only on shop pages | Stores with products only on shop pages |

Each name links to the code. The full explanation of each one is in [docs/SNIPPETS.md](docs/SNIPPETS.md).

## How to install (short version)

The [step-by-step guide](docs/GUIDE.md) explains every step in detail. In short:

**Option 1: one snippet at a time (easiest).** Install the free [Code Snippets](https://wordpress.org/plugins/code-snippets/) plugin, then paste the code of one snippet without the opening `<?php` line. You can also use your child theme's `functions.php`.

**Option 2: all of them as a must-use plugin (developers).**
1. Copy `ua-speed-snippets.php` and the `snippets` folder into `wp-content/mu-plugins/`.
2. Every snippet starts **off**. Open `ua-speed-snippets.php` and set the ones you want to `true`, one at a time.
3. Must-use plugins load automatically. There is nothing to activate.

**To undo:** turn the snippet off, or rename `ua-speed-snippets.php` to `ua-speed-snippets.off`. No snippet deletes data when you turn it on.

## Before you add anything

- **Test on staging first.** Check the home page, a product, the cart, checkout and the editor. My [staging to live checklist](https://usmanazhar.dev/insights/wordpress-staging-to-live/) covers what to look at.
- **Measure before and after** with PageSpeed Insights, so you know which change helped.
- **Do each job in one place.** If WP Rocket, LiteSpeed Cache or Perfmatters already removes emojis or defers JS, skip that snippet here.
- Requires WordPress 6.3+ and PHP 7.2+.

## Read more

These snippets come from fixes I explain in more detail here:

- [Why is your WordPress website so slow? 12 fixes](https://usmanazhar.dev/insights/slow-wordpress-website/)
- [WooCommerce speed optimization: 12 fixes](https://usmanazhar.dev/insights/woocommerce-speed-optimization/)
- [Elementor speed optimization: 12 fixes](https://usmanazhar.dev/insights/elementor-speed-optimization/)
- [WordPress Core Web Vitals: 12 fixes](https://usmanazhar.dev/insights/wordpress-core-web-vitals/)
- [Why is WooCommerce admin slow? A checklist](https://usmanazhar.dev/insights/why-is-woocommerce-admin-slow-a-diagnostic-checklist/)

## Need a hand?

I'm Usman Azhar, a WordPress and WooCommerce developer. If your site is still slow after these, I do speed and technical SEO work at [usmanazhar.dev](https://usmanazhar.dev/).

Found a bug or have a better way? Open an issue.

## License

MIT. Use it on client sites, change it, ship it.
