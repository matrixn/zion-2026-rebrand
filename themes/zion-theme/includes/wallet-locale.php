<?php
/**
 * Wallet button language compatibility without changing card form localization.
 *
 * @package Zion_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Google Pay button labels do not support Romanian, unlike Stripe card fields.
 *
 * @param string $locale Provider button language code.
 * @return string
 */
function zion_theme_wallet_button_locale( string $locale ): string {
	return 'ro' === $locale ? 'en' : $locale;
}
add_filter( 'wcpay_payment_request_button_locale', 'zion_theme_wallet_button_locale' );

/**
 * WooPayments ECE uses its own Elements locale, ignoring the legacy button locale.
 * WordPress prints localized provider data before these inline-before scripts.
 */
function zion_theme_enqueue_wallet_locale(): void {
	$handle = 'WCPAY_EXPRESS_CHECKOUT_ECE';
	if ( ! wp_script_is( $handle, 'enqueued' ) ) {
		return;
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Read only the small, bundled compatibility script; no remote or user-controlled path.
	$script = file_get_contents( get_theme_file_path( '/assets/blocks/wallet-locale.js' ) );
	if ( false !== $script ) {
		wp_add_inline_script( $handle, $script, 'before' );
	}
}
add_action( 'wp_enqueue_scripts', 'zion_theme_enqueue_wallet_locale', 100 );
