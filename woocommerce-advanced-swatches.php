<?php
/**
 * Plugin Name: WooCommerce Advanced Swatches
 * Description: Custom variation swatches for WooCommerce products.
 * Version: 1.0.0
 * Author: Naeem Afridi
 * Text Domain: woocommerce-advanced-swatches
 * License: GPL v2 or later
 *License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main Plugin Class
 */
final class WAS_Bootstrap {

	/**
	 * Plugin version
	 */
	const VERSION = '1.0.0';

	/**
	 * Constructor
	 */
	public function __construct() {

		$this->define_constants();

		add_action( 'plugins_loaded', array( $this, 'init_plugin' ) );
	}

	/**
	 * Define plugin constants
	 */
	private function define_constants() {

		define( 'WAS_VERSION', self::VERSION );
		define( 'WAS_PLUGIN_FILE', __FILE__ );
		define( 'WAS_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
		define( 'WAS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
		define( 'WAS_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
	}

	/**
	 * Initialize plugin
	 */
	public function init_plugin() {

		/**
		 * Check if WooCommerce is active
		 */
		if ( ! class_exists( 'WooCommerce' ) ) {

			add_action( 'admin_notices', array( $this, 'woocommerce_missing_notice' ) );

			return;
		}

		$this->includes();

		$this->init_classes();
	}

	/**
	 * Include required files
	 */
	private function includes() {

		require_once WAS_PLUGIN_PATH . 'includes/class-was-plugin.php';
		require_once WAS_PLUGIN_PATH . 'includes/class-was-assets.php';
		require_once WAS_PLUGIN_PATH . 'includes/class-was-renderer.php';
		require_once WAS_PLUGIN_PATH . 'includes/class-was-settings.php';
		require_once WAS_PLUGIN_PATH . 'includes/class-was-helpers.php';
		require_once WAS_PLUGIN_PATH . 'includes/class-was-variation-handler.php';
	}

	/**
	 * Initialize classes
	 */
	private function init_classes() {

		new WAS_Plugin();
	}

	/**
	 * WooCommerce missing notice
	 */
	public function woocommerce_missing_notice() {

		?>
		<div class="notice notice-error">
			<p>
				<?php esc_html_e( 'WooCommerce Advanced Swatches requires WooCommerce to be installed and activated.', 'woocommerce-advanced-swatches' ); ?>
			</p>
		</div>
		<?php
	}
}

/**
 * Initialize plugin
 */
new WAS_Bootstrap();