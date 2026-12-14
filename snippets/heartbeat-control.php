<?php
/**
 * Control the WordPress Heartbeat API
 *
 * Heartbeat sends a request to admin-ajax.php every 15 to 60 seconds while
 * an admin tab is open. On cheap hosting, a few open tabs can eat a lot of
 * CPU. This snippet slows it to every 60 seconds and turns it off on the
 * front end. It stays on in the post editor, where autosave and post locks
 * need it.
 *
 * Safe for: most sites, especially busy WooCommerce admins.
 * Skip if: a plugin relies on real-time Heartbeat updates on the front end
 *          (some live chat or membership plugins do).
 *
 * Related: https://usmanazhar.dev/insights/why-is-woocommerce-admin-slow-a-diagnostic-checklist/
 */

defined( 'ABSPATH' ) || exit;

// Every 60 seconds instead of every 15 to 60.
add_filter( 'heartbeat_settings', function ( $settings ) {
	$settings['interval'] = 60;
	return $settings;
} );

// Turn it off on the front end.
add_action( 'wp_enqueue_scripts', function () {
	wp_deregister_script( 'heartbeat' );
}, 100 );
