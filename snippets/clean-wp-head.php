<?php
/**
 * Remove unused tags from <head>
 *
 * Removes three tags that most sites never use:
 * - the WordPress version number (also shows attackers your version),
 * - the RSD link for old desktop blogging clients,
 * - the ?p=123 shortlink.
 *
 * The REST API link and feed links are left alone because plugins and
 * search engines use them.
 *
 * Safe for: almost every site.
 *
 * Related: https://usmanazhar.dev/insights/wordpress-security-problems/
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
} );

// Also drop the version from RSS feeds.
add_filter( 'the_generator', '__return_empty_string' );
