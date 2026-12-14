# What each snippet does, and why

Every snippet below has the same parts:

- **The problem:** what WordPress does by default and why it slows you down.
- **How the fix works:** what the code changes, in plain words.
- **Do you need it?** A quick check before you install it.
- **How to check it worked:** what to look for after you turn it on.
- **Skip it if:** when it can cause trouble.
- **Undo:** how to reverse it.

To read a page's source: open the page, press **Ctrl+U** (Windows) or **Cmd+Option+U** (Mac), then **Ctrl+F** to search. Log out first, or use a private window, because many snippets only change what visitors see.

Not sure how to install? Start with [GUIDE.md](GUIDE.md).

## Contents

1. [disable-emojis](#1-disable-emojis)
2. [clean-wp-head](#2-clean-wp-head)
3. [dashicons-logged-in-only](#3-dashicons-logged-in-only)
4. [limit-post-revisions](#4-limit-post-revisions)
5. [heartbeat-control](#5-heartbeat-control)
6. [remove-jquery-migrate](#6-remove-jquery-migrate)
7. [defer-scripts](#7-defer-scripts)
8. [preload-featured-image](#8-preload-featured-image)
9. [woocommerce-cart-fragments](#9-woocommerce-cart-fragments)
10. [woocommerce-assets-only-on-shop](#10-woocommerce-assets-only-on-shop)

---

## 1. disable-emojis

File: [snippets/disable-emojis.php](../snippets/disable-emojis.php) · Risk: very low

**The problem.** WordPress adds a small JavaScript file and some CSS to every page so that emojis show as images in very old browsers. It also adds a DNS prefetch to `s.w.org`. Every modern browser and phone shows emojis on its own, so for nearly all visitors this is code that runs for nothing.

**How the fix works.** It removes the emoji script and styles from the front end and the admin, removes the emoji plugin from the classic editor, stops WordPress turning emojis into images in RSS feeds and emails, and removes the `s.w.org` DNS prefetch. Emojis still show, just as normal text drawn by the browser.

**Do you need it?** Search your page source for `wp-emoji-release.min.js` or `s.w.org/images/core/emoji`. If you find them, yes.

**How to check it worked.** After turning it on and clearing cache, both searches find nothing.

**Skip it if** your caching plugin already has a "Disable emojis" option turned on, or you must support Internet Explorer.

**Undo:** turn the snippet off.

## 2. clean-wp-head

File: [snippets/clean-wp-head.php](../snippets/clean-wp-head.php) · Risk: very low

**The problem.** WordPress prints three tags in `<head>` that almost no site uses:
- `<meta name="generator" content="WordPress 6.x">` shows everyone (including bots looking for old versions) which version you run.
- The RSD link, for desktop blogging apps from the 2000s.
- The shortlink (`?p=123`).

They are small, but they are noise, and the version tag gives attackers free information.

**How the fix works.** It removes those three tags, and removes the version from RSS feeds. It leaves the REST API link and feed links alone, because plugins, apps and search engines use them.

**Do you need it?** Search your page source for `name="generator" content="WordPress`. If it is there, yes.

**How to check it worked.** That search, plus `EditURI` (RSD) and `rel='shortlink'`, find nothing.

**Skip it if** you still post from an old desktop blogging client that needs RSD (very rare).

**Undo:** turn the snippet off.

## 3. dashicons-logged-in-only

File: [snippets/dashicons-logged-in-only.php](../snippets/dashicons-logged-in-only.php) · Risk: low

**The problem.** Dashicons is the icon font WordPress uses for the admin bar. Many themes load it on every page, so every visitor downloads a stylesheet with a whole icon font inside it, for icons they never see.

**How the fix works.** For visitors who are not logged in, it stops the Dashicons stylesheet from loading. Logged-in users (who see the admin bar) still get it.

**Do you need it?** Log out and search the page source for `dashicons.min.css`. If you find it, yes.

**How to check it worked.** Logged out, the search finds nothing. Then look through your main pages for icons that became empty squares or disappeared.

**Skip it if** your theme or a plugin shows Dashicons to visitors (some star ratings, social icons and menus do). Empty squares after turning it on mean you need to skip it.

**Undo:** turn the snippet off.

## 4. limit-post-revisions

File: [snippets/limit-post-revisions.php](../snippets/limit-post-revisions.php) · Risk: low

**The problem.** Every time you click Update, WordPress saves a full copy of the post as a revision, and by default it keeps them all forever. A page edited 300 times in Elementor has 300 copies in the `wp_posts` table. That makes the database bigger, backups slower, and some queries slower.

**How the fix works.** It tells WordPress to keep only the 5 newest revisions per post. Older revisions of a post are removed the next time that post is saved. Nothing is deleted the moment you turn it on.

**Do you need it?** Open a post you edit often. If the editor shows "Revisions: 20" or more, yes.

**How to check it worked.** Edit and update that post. The revision count drops to 5.

**Skip it if** you already set `WP_POST_REVISIONS` in `wp-config.php`, or your team needs to go back further than 5 versions.

**Undo:** turn the snippet off. Note: revisions that were already trimmed don't come back. Restore them only from a backup.

## 5. heartbeat-control

File: [snippets/heartbeat-control.php](../snippets/heartbeat-control.php) · Risk: low

**The problem.** The Heartbeat API sends a request to `admin-ajax.php` every 15 to 60 seconds while a WordPress tab is open. These requests can't be cached, so each one runs PHP and hits the database. Three people with five admin tabs open each is a lot of work for cheap hosting, and it is a common reason a WooCommerce admin feels slow.

**How the fix works.** It sets Heartbeat to every 60 seconds and turns it off on the front end (pages visitors see). It stays on in the editor, so autosave and "someone else is editing this post" warnings still work.

**Do you need it?** Open an admin page, press F12, go to the **Network** tab and filter for `admin-ajax`. If you see a request every 15 seconds, or your host warns about CPU use, yes.

**How to check it worked.** In the same Network view, requests come about once a minute. On the front end there are none.

**Skip it if** a plugin needs live updates on the front end (some live chat, auction or membership plugins). Test those features after turning it on.

**Undo:** turn the snippet off.

## 6. remove-jquery-migrate

File: [snippets/remove-jquery-migrate.php](../snippets/remove-jquery-migrate.php) · Risk: medium, test first

**The problem.** jQuery Migrate is a helper that makes very old jQuery code work with new jQuery. Current themes and plugins don't need it, but WordPress loads it on every page by default.

**How the fix works.** It removes jQuery Migrate from jQuery's dependencies on the front end only. The admin is untouched.

**Do you need it?** Search your page source for `jquery-migrate`. If you find it and your theme and plugins are updated, it is worth testing.

**How to check it worked.** The search finds nothing. Then open the browser console (F12 → Console) on your main pages and look for red errors containing `JQMIGRATE` or `is not a function`. Click sliders, menus, tabs, popups and forms.

**Skip it if** you see those errors, or the site uses an old theme or plugin that isn't updated anymore. This is why it is off by default.

**Undo:** turn the snippet off.

## 7. defer-scripts

File: [snippets/defer-scripts.php](../snippets/defer-scripts.php) · Risk: medium, test first

**The problem.** A normal `<script>` tag stops the browser from drawing the page until the script downloads and runs. Many scripts (forms, sliders, analytics) aren't needed for the first paint, but they still block it. This hurts LCP and Total Blocking Time.

**How the fix works.** It uses the loading strategy built into WordPress 6.3 and newer. You give it a list of script handles, and WordPress adds `defer` to them. WordPress also checks dependencies: if a script that isn't deferred needs one you deferred, WordPress falls back safely instead of breaking the page. That makes it safer than tools that rewrite `<script>` tags with search-and-replace.

**It does nothing until you give it handles.** Add a filter like this in a separate snippet or your child theme:

```php
add_filter( 'ua_defer_script_handles', function ( $handles ) {
	return array_merge( $handles, array( 'contact-form-7', 'swiper' ) );
} );
```

To find a handle, search your page source for `<script` and look at the `id`: `id="contact-form-7-js"` means the handle is `contact-form-7`.

**Do you need it?** In PageSpeed Insights, look at "Eliminate render-blocking resources". If plugin scripts are listed there, yes.

**How to check it worked.** In the page source, those `<script>` tags now have `defer`. Test whatever each script does (sending the form, moving the slider).

**Skip it if** WP Rocket, LiteSpeed Cache, Perfmatters or FlyingPress already defers or delays JavaScript. Do this job in one place only. Also never defer `jquery` itself unless you know everything that depends on it.

**Undo:** remove the handle from the list, or turn the snippet off.

## 8. preload-featured-image

File: [snippets/preload-featured-image.php](../snippets/preload-featured-image.php) · Risk: low if used where it fits

**The problem.** On many blogs the biggest thing at the top of a post is the featured image. Google measures how fast that loads as **LCP (Largest Contentful Paint)**, a Core Web Vital. The browser normally finds that image late, only after it has read the HTML and CSS.

**How the fix works.** On single posts that have a featured image, it adds `<link rel="preload" as="image" fetchpriority="high">` at the top of `<head>`. This tells the browser to start downloading the image right away. It includes the image's `srcset` and `sizes`, so a phone preloads the small version, not the full-size file.

You can change where and how it runs:

```php
// Also preload on pages and products.
add_filter( 'ua_preload_post_types', function () { return array( 'post', 'page', 'product' ); } );

// Your template shows a different image size.
add_filter( 'ua_preload_image_size', function () { return 'full'; } );
```

**Do you need it?** In PageSpeed Insights for a blog post, open "Largest Contentful Paint element". If it is the featured image, yes.

**How to check it worked.** The page source has a `rel="preload" as="image"` line near the top. Run PageSpeed again: LCP should drop.

**Skip it if** your post template doesn't show the featured image at the top. Preloading an image that isn't seen first takes bandwidth from what is, and makes LCP worse.

**Undo:** turn the snippet off.

## 9. woocommerce-cart-fragments

File: [snippets/woocommerce-cart-fragments.php](../snippets/woocommerce-cart-fragments.php) · Risk: low to medium (stores only)

**The problem.** WooCommerce's cart fragments script sends a request (`?wc-ajax=get_refreshed_fragments`) on page load to update the mini cart in the header. That request skips your page cache and runs PHP every time. On a cached store it is often the slowest request on the page, even for visitors whose cart is empty.

**How the fix works.** If the visitor's cart is empty, it stops the script from loading. As soon as there is something in the cart, the script loads again. It always runs on the cart and checkout pages.

**Do you need it?** Open the shop in a private window, press F12 → Network, and reload. If you see `get_refreshed_fragments`, yes. Since WooCommerce 7.8 the script only loads when a mini cart widget uses it, so on newer stores you may not see it at all. Then you don't need this snippet.

**How to check it worked.** With an empty cart, that request is gone. Add a product: the header cart count updates and the cart works as normal.

**Skip it if** your theme's header cart must update without a page reload on a visitor's very first add to cart. Test adding a product from a category page.

**Undo:** turn the snippet off.

## 10. woocommerce-assets-only-on-shop

File: [snippets/woocommerce-assets-only-on-shop.php](../snippets/woocommerce-assets-only-on-shop.php) · Risk: medium (stores only), read before using

**The problem.** WooCommerce loads its stylesheets and scripts on every page of the site, including blog posts, the About page and the Contact page, where there are no products. That is extra CSS and JS on pages that don't use it.

**How the fix works.** On pages that are not shop, product, category, cart, checkout or account pages, it removes WooCommerce's main CSS files and its add-to-cart and cart fragments scripts. If some normal pages show products (for example a home page with a product grid), you list their IDs and it keeps the files there:

```php
add_filter( 'ua_wc_asset_pages', function () { return array( 12, 48 ); } );
```

To find a page ID: **Pages → All Pages**, hover over the page, and look for `post=12` in the link.

**Do you need it?** Open a blog post logged out and search the page source for `woocommerce-general` or `woocommerce.min.js`. If they are there, yes.

**How to check it worked.** On a blog post, those searches find nothing. On the shop, a product, the cart and checkout, they are still there and everything works. Check every page that shows products, prices or "Add to cart" buttons.

**Skip it if** products, prices, "Add to cart" buttons or WooCommerce blocks appear on many normal pages, or Elementor product widgets are used across the site, and you can't list all those pages. This is why it is off by default.

**Undo:** turn the snippet off.
