<?php
/**
 * Main Plugin Class
 *
 * @package WooCommerceAdvancedSwatches
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WAS_Plugin {

	/**
	 * Assets handler
	 *
	 * @var WAS_Assets
	 */
	public $assets;

	/**
	 * Renderer handler
	 *
	 * @var WAS_Renderer
	 */
	public $renderer;

	/**
	 * Settings handler
	 *
	 * @var WAS_Settings
	 */
	public $settings;

	/**
	 * Variation handler
	 *
	 * @var WAS_Variation_Handler
	 */
	public $variation_handler;

	/**
	 * Constructor
	 */
	public function __construct() {

		$this->init_hooks();

		$this->load_classes();
	}

	/**
	 * Initialize hooks
	 */
	private function init_hooks() {

		add_action( 'init', array( $this, 'load_textdomain' ) );
	}

	/**
	 * Load plugin classes
	 */
	private function load_classes() {

		$this->assets           = new WAS_Assets();
		$this->renderer         = new WAS_Renderer();
		$this->settings         = new WAS_Settings();
		$this->variation_handler = new WAS_Variation_Handler();
	}

	/**
	 * Load plugin textdomain
	 */
	public function load_textdomain() {

		load_plugin_textdomain(
			'woocommerce-advanced-swatches',
			false,
			dirname( WAS_PLUGIN_BASENAME ) . '/languages'
		);
	}
}