<?php
/**
 * Remove jQuery Migrate on the front end
 *
 * jQuery Migrate only exists so very old jQuery code keeps working. Most
 * current themes and plugins do not need it, but it still loads on every
 * page. This removes it from the front end and leaves wp-admin alone.
 *
 * Safe for: sites on a theme and plugins updated in the last few years.
 * Skip if: something breaks after adding it. Open the browser console and
 *          look for "JQMIGRATE" or "is not a function" errors.
 *
 * Related: https://usmanazhar.dev/insights/elementor-speed-optimization/
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_default_scripts', function ( $scripts ) {
	if ( is_admin() || ! isset( $scripts->registered['jquery'] ) ) {
		return;
	}
	$jquery = $scripts->registered['jquery'];
	if ( $jquery->deps ) {
		$jquery->deps = array_values( array_diff( $jquery->deps, array( 'jquery-migrate' ) ) );
	}
} );
