<?php
/**
 * Load WooCommerce CSS and JS only on shop pages
 *
 * WooCommerce loads its styles and scripts on every page, including your
 * blog posts and About page. This snippet removes them from pages that are
 * not shop, product, cart, checkout or account pages.
 *
 * Safe for: stores where products only appear on WooCommerce pages.
 * Skip if: you show products, "Add to cart" buttons or WooCommerce blocks
 *          on normal pages (a home page product grid, for example).
 *          Add those page IDs to the filter below instead.
 *
 * Related: https://usmanazhar.dev/insights/woocommerce-speed-optimization/
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return;
	}
	if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
		return;
	}

	/**
	 * Page IDs that show products and still need WooCommerce assets.
	 * Example: add_filter( 'ua_wc_asset_pages', function () { return array( 12, 48 ); } );
	 */
	$keep_on = (array) apply_filters( 'ua_wc_asset_pages', array() );
	if ( $keep_on && is_page( $keep_on ) ) {
		return;
	}

	$styles = array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'wc-blocks-style' );
	foreach ( $styles as $handle ) {
		wp_dequeue_style( $handle );
	}

	$scripts = array( 'wc-add-to-cart', 'woocommerce', 'wc-cart-fragments' );
	foreach ( $scripts as $handle ) {
		wp_dequeue_script( $handle );
	}
}, 99 );
