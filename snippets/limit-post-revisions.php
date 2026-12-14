<?php
/**
 * Keep only the last 5 revisions of each post
 *
 * WordPress keeps every revision forever by default. On a site with years
 * of edits, the wp_posts table fills with thousands of old copies, which
 * slows the database and backups. This keeps the latest 5.
 *
 * Old revisions already in the database are trimmed the next time each
 * post is saved.
 *
 * Safe for: almost every site.
 * Skip if: you already set WP_POST_REVISIONS in wp-config.php.
 *
 * Related: https://usmanazhar.dev/insights/wordpress-maintenance-checklist/
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'wp_revisions_to_keep', function ( $num, $post ) {
	return 5;
}, 10, 2 );
