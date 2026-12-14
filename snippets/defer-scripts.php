<?php
/**
 * Defer chosen scripts with the WordPress 6.3+ loading strategy
 *
 * Instead of rewriting <script> tags by hand, this uses the script
 * "strategy" that WordPress 6.3 added. WordPress then checks dependencies
 * for you: if another script needs a deferred one to run first, it falls
 * back safely instead of breaking the page.
 *
 * Add the handles you want to defer to the list. Find handles in the page
 * source: <script id="HANDLE-js" ...>.
 *
 * Safe for: WordPress 6.3 and newer.
 * Skip if: you use a caching plugin that already delays or defers JS
 *          (WP Rocket, LiteSpeed Cache, Perfmatters). Do it in one place.
 *
 * Related: https://usmanazhar.dev/insights/wordpress-core-web-vitals/
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( is_admin() ) {
		return;
	}

	/**
	 * Script handles to defer. Example handles only: test each one.
	 * add_filter( 'ua_defer_script_handles', function ( $h ) { return array_merge( $h, array( 'contact-form-7' ) ); } );
	 */
	$handles = (array) apply_filters( 'ua_defer_script_handles', array() );

	foreach ( $handles as $handle ) {
		if ( wp_script_is( $handle, 'registered' ) ) {
			wp_script_add_data( $handle, 'strategy', 'defer' );
		}
	}
}, 999 );
