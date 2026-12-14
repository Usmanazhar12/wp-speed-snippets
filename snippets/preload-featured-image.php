<?php
/**
 * Preload the featured image on single posts
 *
 * When the featured image is the biggest thing above the fold, it is
 * usually the Largest Contentful Paint (LCP) element. Preloading it tells
 * the browser to start downloading it right away instead of waiting for
 * the CSS and HTML to be read first.
 *
 * Uses the same srcset as the image itself, so phones download the small
 * version, not the full one.
 *
 * Safe for: blogs and sites whose single post template shows the featured
 *           image at the top.
 * Skip if: your template does not show the featured image above the fold.
 *          Preloading an image nobody sees first makes LCP worse.
 *
 * Related: https://usmanazhar.dev/insights/wordpress-core-web-vitals/
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
	/** Post types to preload on. Default: posts only. */
	$post_types = (array) apply_filters( 'ua_preload_post_types', array( 'post' ) );

	if ( ! is_singular( $post_types ) || ! has_post_thumbnail() ) {
		return;
	}

	/** Image size your template shows. Default: large. */
	$size  = apply_filters( 'ua_preload_image_size', 'large' );
	$id    = get_post_thumbnail_id();
	$image = wp_get_attachment_image_src( $id, $size );
	if ( ! $image ) {
		return;
	}

	$srcset = wp_get_attachment_image_srcset( $id, $size );
	$sizes  = wp_get_attachment_image_sizes( $id, $size );

	printf(
		'<link rel="preload" as="image" href="%s"%s%s fetchpriority="high">' . "\n",
		esc_url( $image[0] ),
		$srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '"' : '',
		$sizes ? ' imagesizes="' . esc_attr( $sizes ) . '"' : ''
	);
}, 1 );
