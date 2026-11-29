<?php
/**
 * Native WooPayments hook and WordPress script order, without payment credentials.
 *
 * @package Zion_Theme
 */

( static function (): void {
	$locale   = get_locale();
	$settings = get_option( 'woocommerce_woocommerce_payments_settings' );
	$cases    = array(
		'ro'   => 'en',
		'en'   => 'en',
		'fr'   => 'fr',
		'de'   => 'de',
		'auto' => 'auto',
		''     => '',
	);
	foreach ( $cases as $input => $expected ) {
		// phpcs:ignore WordPress.PHP.YodaConditions.NotYoda, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Exercise the provider's native filter with a dynamic expected value.
		zion_core_test_assert( $expected === apply_filters( 'wcpay_payment_request_button_locale', $input ), 'Wallet button locale follows native hook: ' . $input );
	}
	$handle = 'WCPAY_EXPRESS_CHECKOUT_ECE';
	zion_core_test_assert( ! wp_script_is( $handle, 'registered' ), 'Synthetic tests do not load an account-connected wallet provider' );
	wp_register_script( $handle, 'https://example.test/fake-wallet-provider.js', array(), '1.0', true );
	try {
		zion_theme_enqueue_wallet_locale();
		zion_core_test_assert( false === wp_scripts()->get_data( $handle, 'before' ), 'No compatibility code is attached when wallets are not enqueued' );
		wp_localize_script( $handle, 'wcpayExpressCheckoutParams', array( 'stripe' => array( 'locale' => 'ro' ) ) );
		wp_enqueue_script( $handle );
		zion_theme_enqueue_wallet_locale();
		ob_start();
		wp_scripts()->do_items( array( $handle ), 1 );
		$html = ob_get_clean();
		$data = strpos( $html, 'var wcpayExpressCheckoutParams' );
		$fix  = strpos( $html, 'const params = window.wcpayExpressCheckoutParams' );
		$sdk  = strpos( $html, 'https://example.test/fake-wallet-provider.js' );
		zion_core_test_assert( false !== $data && false !== $fix && false !== $sdk && $data < $fix && $fix < $sdk, 'Localized provider data precedes the compatibility script and wallet SDK' );
		zion_core_test_assert( false === wp_scripts()->get_data( $handle, 'after' ), 'Wallet compatibility does not race a script that already initialized' );
		// phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- Compare current state with captured snapshots.
		zion_core_test_assert( $locale === get_locale() && $settings === get_option( 'woocommerce_woocommerce_payments_settings' ), 'Site language and WooPayments merchant settings remain unchanged' );
	} finally {
		wp_dequeue_script( $handle );
		wp_deregister_script( $handle );
	}
} )();
