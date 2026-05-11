<?php
/**
 * Variation Handler Class
 *
 * @package WooCommerceAdvancedSwatches
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WAS_Variation_Handler {

	/**
	 * Constructor
	 */
	public function __construct() {

		/**
		 * Modify available variation data
		 */
		add_filter(
			'woocommerce_available_variation',
			array( $this, 'modify_variation_data' ),
			10,
			3
		);
	}

	/**
	 * Modify variation data
	 *
	 * @param array                $data
	 * @param WC_Product           $product
	 * @param WC_Product_Variation $variation
	 *
	 * @return array
	 */
	public function modify_variation_data( $data, $product, $variation ) {

		/**
		 * Add variation ID
		 */
		$data['was_variation_id'] = $variation->get_id();

		/**
		 * Add stock status
		 */
		$data['was_in_stock'] = $variation->is_in_stock();

		/**
		 * Add display price
		 */
		$data['was_display_price'] = $variation->get_price();

		/**
		 * Add formatted price
		 */
		$data['was_price_html'] = $variation->get_price_html();

		return $data;
	}
}