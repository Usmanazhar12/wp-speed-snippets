<?php
/**
 * Load Dashicons only for logged-in users
 *
 * Dashicons is the icon font for the admin bar. Visitors who are not logged
 * in never see the admin bar, so they do not need the file.
 *
 * Safe for: most sites.
 * Skip if: your theme or a plugin uses Dashicons on the front end (look
 *          for icons that turn into empty squares after adding this).
 *
 * Related: https://usmanazhar.dev/insights/slow-wordpress-website/
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_user_logged_in() ) {
		wp_dequeue_style( 'dashicons' );
		wp_deregister_style( 'dashicons' );
	}
}, 100 );
