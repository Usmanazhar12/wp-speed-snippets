# Step-by-step guide

This guide takes you from "my site is slow" to "speed fixes are live and nothing broke". Follow the steps in order. Don't skip step 1 or step 2.

Time needed: about 30 to 60 minutes the first time.

---

## Step 1: Take a backup

Before any code change, make a full backup (files + database).

- Most hosts have a one-click backup in their panel (Hostinger, SiteGround, Cloudways and others).
- Or use a free plugin such as UpdraftPlus.

If something goes wrong later, you can restore this backup.

## Step 2: Work on a staging copy

A staging site is a private copy of your live site. You test there, so visitors never see a broken page.

- Many hosts have a "Create staging" button.
- If yours doesn't, use the free WP Staging plugin or a local copy (LocalWP).

When everything works on staging, you repeat the same steps on the live site (step 8).

## Step 3: Measure the "before" speed

You need a baseline, or you won't know what helped.

1. Open [PageSpeed Insights](https://pagespeed.web.dev/).
2. Test 3 pages: the home page, one blog post, and (for stores) one product page.
3. Write down for each page: Performance score (mobile), LCP, TBT and the number of requests.

Tip: run each test twice and use the second result. The first run can be slower because of cold caches.

## Step 4: Pick the snippets you need

Read [SNIPPETS.md](SNIPPETS.md). Each snippet has a section called **"Do you need it?"** with a quick check. Only pick snippets whose check says yes.

Also check what your caching or speed plugin already does. If WP Rocket, LiteSpeed Cache, Perfmatters or FlyingPress already removes emojis or defers JavaScript, **skip that snippet here**. Doing the same job twice can cause bugs.

## Step 5: Install

Choose **one** of these two ways.

### Way A: one snippet at a time (easiest)

1. Install the free [Code Snippets](https://wordpress.org/plugins/code-snippets/) plugin.
2. Go to **Snippets → Add New**.
3. Open the snippet file from the `snippets/` folder on GitHub and copy the code **without** the first line (`<?php`).
4. Paste it, give it a name, choose "Run everywhere", and click **Save Changes and Activate**.

Code Snippets checks the code when you save it and refuses to activate a snippet that would cause a fatal error. That makes it the safer choice if you are not a developer.

### Way B: all snippets as a must-use plugin (for developers)

1. Download this repo (green **Code** button → **Download ZIP**) and unzip it.
2. Using FTP or your host's File Manager, open `wp-content/`. Create a folder called `mu-plugins` if it doesn't exist.
3. Upload `ua-speed-snippets.php` and the whole `snippets` folder into `wp-content/mu-plugins/`.
4. Open `wp-content/mu-plugins/ua-speed-snippets.php`. Every snippet is set to `false` (off). Change the ones you picked in step 4 to `true`.

Must-use plugins run automatically. There is nothing to activate in the Plugins screen. You will see "UA Speed Snippets" under **Plugins → Must-Use**.

## Step 6: Turn on one snippet at a time and test

Don't turn on everything at once. If something breaks, you want to know which snippet did it.

For each snippet you turn on, clear your caches (caching plugin, host cache, Cloudflare) and check:

- [ ] Home page looks the same, menu and slider work
- [ ] A blog post loads, images show
- [ ] Contact form sends
- [ ] (Store) Product page: "Add to cart" works
- [ ] (Store) Cart and checkout work, a test order goes through
- [ ] You can log in, and the editor (Gutenberg or Elementor) opens
- [ ] Browser console (F12 → Console) shows no new red errors

The **"How to check it worked"** part of each snippet in [SNIPPETS.md](SNIPPETS.md) tells you what to look for in the page source.

## Step 7: Measure the "after" speed

Run PageSpeed Insights again on the same 3 pages and compare with step 3. Keep the snippets that helped or did no harm. Turn off any that made things worse.

## Step 8: Repeat on the live site

Do steps 5 and 6 on the live site with the same snippets, then clear all caches.

## Step 9: How to undo

- **Way A:** in **Snippets**, click **Deactivate** next to the snippet.
- **Way B:** set the snippet to `false` in `ua-speed-snippets.php`, or delete the file from `mu-plugins/`.
- **Site won't load at all?** Rename `wp-content/mu-plugins/ua-speed-snippets.php` to `ua-speed-snippets.off` with FTP or File Manager. The site comes back right away. Then check which snippet caused it.

All snippets only change what WordPress loads on a page. None of them deletes data, so turning one off fully undoes it. (The one exception is limit-post-revisions: revisions trimmed after a save do not come back. See its notes.)

---

Still slow after all this? The causes are usually hosting, a heavy theme or plugin, or images. These guides go deeper:

- [Why is your WordPress website so slow? 12 fixes](https://usmanazhar.dev/insights/slow-wordpress-website/)
- [WordPress staging to live checklist](https://usmanazhar.dev/insights/wordpress-staging-to-live/)
