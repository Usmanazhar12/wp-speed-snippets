<?php
/**
 * Disable WordPress emojis
 *
 * Removes the emoji detection script, emoji styles and the s.w.org DNS
 * prefetch that WordPress adds to every page. Modern browsers and phones
 * show emojis natively, so this script is dead weight on most sites.
 *
 * Safe for: almost every site.
 * Skip if: you need emoji images on very old browsers.
 *
 * Related: https://usmanazhar.dev/insights/slow-wordpress-website/
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );

	// WordPress 6.4+ enqueues emoji styles this way.
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );

	// Older WordPress versions.
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );

	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
} );

// Remove the emoji plugin from the classic editor.
add_filter( 'tiny_mce_plugins', function ( $plugins ) {
	return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : array();
} );

// Remove the s.w.org emoji DNS prefetch hint.
add_filter( 'wp_resource_hints', function ( $urls, $relation_type ) {
	if ( 'dns-prefetch' !== $relation_type ) {
		return $urls;
	}
	foreach ( $urls as $key => $url ) {
		$href = is_array( $url ) && isset( $url['href'] ) ? $url['href'] : $url;
		if ( is_string( $href ) && false !== strpos( $href, 's.w.org/images/core/emoji' ) ) {
			unset( $urls[ $key ] );
		}
	}
	return $urls;
}, 10, 2 );
