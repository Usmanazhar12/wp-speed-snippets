<?php
/**
 * Stop WooCommerce cart fragments when the cart is empty
 *
 * The wc-cart-fragments script sends an uncached AJAX request on page load
 * to refresh the mini cart. On a store with page caching, that one request
 * can be the slowest thing on the page. This snippet removes it when the
 * visitor's cart is empty, and keeps it on the cart and checkout pages.
 *
 * Since WooCommerce 7.8 the script only loads when a mini cart widget uses
 * it, so check your page source for "cart-fragments" before adding this.
 *
 * Safe for: stores whose header cart count can show 0 until the first
 *           product is added.
 * Skip if: your theme's header cart must update without a page reload on
 *          a fresh visit.
 *
 * Related: https://usmanazhar.dev/insights/woocommerce-speed-optimization/
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( ! function_exists( 'WC' ) || ! function_exists( 'is_cart' ) ) {
		return;
	}
	if ( is_cart() || is_checkout() ) {
		return;
	}
	$cart = WC()->cart;
	if ( $cart && ! $cart->is_empty() ) {
		return;
	}
	wp_dequeue_script( 'wc-cart-fragments' );
}, 99 );
