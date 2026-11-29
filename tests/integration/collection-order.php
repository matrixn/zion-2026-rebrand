<?php
/**
 * Embedded collection order follows native product priorities and visibility.
 *
 * @package Zion_Core
 */

( static function (): void {
	$options = zion_core_collection_options( array( 'orderBy' => 'menu_order' ) );
	$query   = zion_core_collection_query( 'shop', $options, 0 );
	zion_core_test_assert( 'menu_order' === $query['orderBy'] && 'asc' === $query['order'], 'Embedded shop collections accept explicit native manual order' );
	$new = zion_core_collection_query( 'new', $options, 0 );
	zion_core_test_assert( 'date' === $new['orderBy'] && 'desc' === $new['order'], 'New Arrivals retains chronological order' );
	foreach ( array( 'price DESC', array( 'menu_order' ), null ) as $invalid ) {
		$normalized = zion_core_collection_options( array( 'orderBy' => $invalid ) );
		zion_core_test_assert( 'date' === $normalized['order_by'], 'Unknown or malformed collection order falls back to date' );
	}
	$shortcode = zion_core_collection_options( array( 'orderby' => 'menu_order' ) );
	zion_core_test_assert( 'menu_order' === $shortcode['order_by'], 'Shortcode lowercase orderby uses the shared normalization' );
	$products = array();
	try {
		foreach ( array( -300, -200, -100, -500, -400 ) as $index => $priority ) {
			$product = new WC_Product_Simple();
			$product->set_name( 'Zion priority fixture ' . $index );
			$product->set_status( 3 === $index ? 'draft' : 'publish' );
			$product->set_catalog_visibility( 4 === $index ? 'hidden' : 'visible' );
			$product->set_regular_price( '5' );
			$product->set_menu_order( $priority );
			$product->save();
			$products[] = $product;
			wp_set_object_terms( $product->get_id(), '3d', 'zion_shop' );
		}
		$html   = do_shortcode( '[zion_products shop="3d" limit="3" orderby="menu_order"]' );
		$first  = strpos( $html, 'Zion priority fixture 0' );
		$second = strpos( $html, 'Zion priority fixture 1' );
		$third  = strpos( $html, 'Zion priority fixture 2' );
		zion_core_test_assert( false !== $first && false !== $second && false !== $third && $first < $second && $second < $third, 'Native Product Collection renders three explicit priorities in order' );
		zion_core_test_assert( ! str_contains( $html, 'Zion priority fixture 3' ) && ! str_contains( $html, 'Zion priority fixture 4' ), 'Manual priority cannot expose unpublished or hidden products' );
		$block_html = do_blocks( '<!-- wp:zion/products-by-shop {"shop":"3d","limit":3,"orderBy":"menu_order"} /-->' );
		zion_core_test_assert( str_contains( $block_html, 'Zion priority fixture 0' ) && ! str_contains( $block_html, 'Zion priority fixture 4' ), 'Gutenberg block and shortcode share native order and visibility' );
	} finally {
		foreach ( $products as $product ) {
			$product->delete( true );
		}
	}
} )();
