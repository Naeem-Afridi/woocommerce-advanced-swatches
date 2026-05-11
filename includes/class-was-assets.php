<?php
/**
 * Assets Handler Class
 *
 * @package WooCommerceAdvancedSwatches
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WAS_Assets {

	/**
	 * Constructor
	 */
	public function __construct() {

		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
	}

	/**
	 * Enqueue frontend assets
	 */
	public function enqueue_frontend_assets() {

		/**
		 * Only load on WooCommerce product pages
		 */
		if ( ! is_product() ) {
			return;
		}

		/**
		 * Main frontend stylesheet
		 */
		wp_enqueue_style(
			'was-frontend',
			WAS_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			WAS_VERSION
		);

		/**
		 * Card swatch styles
		 */
		wp_enqueue_style(
			'was-card-style',
			WAS_PLUGIN_URL . 'assets/css/card-style.css',
			array(),
			WAS_VERSION
		);

		/**
		 * Color swatch styles
		 */
		wp_enqueue_style(
			'was-color-style',
			WAS_PLUGIN_URL . 'assets/css/color-style.css',
			array(),
			WAS_VERSION
		);

		/**
		 * Dropdown swatch styles
		 */
		wp_enqueue_style(
			'was-dropdown-style',
			WAS_PLUGIN_URL . 'assets/css/dropdown-style.css',
			array(),
			WAS_VERSION
		);

		/**
		 * Frontend script
		 */
		wp_enqueue_script(
			'was-frontend',
			WAS_PLUGIN_URL . 'assets/js/frontend.js',
			array( 'jquery' ),
			WAS_VERSION,
			true
		);

		/**
		 * Localize script
		 */
		wp_localize_script(
			'was-frontend',
			'was_data',
			array(
				'is_product' => is_product(),
			)
		);
	}
}