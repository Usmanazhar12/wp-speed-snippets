<?php
/**
 * Plugin Name: UA Speed Snippets
 * Description: Small, commented speed fixes for WordPress and WooCommerce. Turn each one on or off in the list below.
 * Version:     1.0.0
 * Author:      Usman Azhar
 * Author URI:  https://usmanazhar.dev/
 * License:     MIT
 * Requires at least: 6.3
 * Requires PHP: 7.2
 *
 * How to use as a must-use plugin:
 * 1. Copy this file and the "snippets" folder into wp-content/mu-plugins/.
 * 2. Set each snippet below to true or false.
 * 3. Test the site (front end, cart, checkout, editor) before going live.
 */

defined( 'ABSPATH' ) || exit;

$ua_speed_snippets = array(
	'disable-emojis'                  => true,
	'clean-wp-head'                   => true,
	'dashicons-logged-in-only'        => true,
	'limit-post-revisions'            => true,
	'heartbeat-control'               => true,
	'remove-jquery-migrate'           => false, // Test first.
	'defer-scripts'                   => false, // Add handles via the ua_defer_script_handles filter.
	'preload-featured-image'          => false, // Only if the featured image shows above the fold.
	'woocommerce-cart-fragments'      => false, // WooCommerce stores only.
	'woocommerce-assets-only-on-shop' => false, // WooCommerce stores only. Read the file first.
);

foreach ( $ua_speed_snippets as $ua_snippet => $ua_enabled ) {
	$ua_file = __DIR__ . '/snippets/' . $ua_snippet . '.php';
	if ( $ua_enabled && is_readable( $ua_file ) ) {
		require_once $ua_file;
	}
}

unset( $ua_speed_snippets, $ua_snippet, $ua_enabled, $ua_file );
