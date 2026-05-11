<?php
/**
 * Swatch Renderer Class
 *
 * @package WooCommerceAdvancedSwatches
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WAS_Renderer {

	/**
	 * Constructor
	 */
	public function __construct() {

		add_action(
			'woocommerce_before_variations_form',
			array( $this, 'render_swatches' ),
			5
		);

		add_filter(
			'woocommerce_dropdown_variation_attribute_options_html',
			array( $this, 'hide_default_dropdowns' ),
			10,
			2
		);
	}

	/**
	 * Render all swatches
	 */
	public function render_swatches() {

		global $product;

		if ( ! $product || ! $product->is_type( 'variable' ) ) {
			return;
		}

		$attributes = $product->get_variation_attributes();

		if ( empty( $attributes ) ) {
			return;
		}

echo '<div class="was-top-price"></div>';
echo '<div class="was-swatches-wrapper">';

		foreach ( $attributes as $attribute_name => $options ) {

			$this->render_attribute_group(
				$product,
				$attribute_name,
				$options
			);
		}

		echo '</div>';
	}

	/**
	 * Render attribute group
	 */
	private function render_attribute_group( $product, $attribute_name, $options ) {

		/**
		 * Example:
		 * attribute_size
		 */
		$attribute_key = 'attribute_' . sanitize_title( $attribute_name );

		/**
		 * Example:
		 * Size
		 */
		$label = wc_attribute_label( $attribute_name );

		/**
		 * Get style
		 */
		$style = WAS_Helpers::get_attribute_style( $attribute_name );

		echo '<div class="was-attribute-group" data-attribute="' . esc_attr( $attribute_key ) . '">';

		echo '<div class="was-label">';
		echo esc_html( $label );
		echo '</div>';

		echo '<div class="was-options was-style-' . esc_attr( $style ) . '">';

		foreach ( $options as $option ) {

			$this->load_swatch_template(
				$style,
				$product,
				$attribute_key,
				$option
			);
		}

		echo '</div>';

		echo '</div>';
	}

	/**
	 * Load template
	 */
	private function load_swatch_template( $style, $product, $attribute_name, $option ) {

		$template_path = WAS_PLUGIN_PATH . 'templates/swatches/' . $style . '.php';

		if ( ! file_exists( $template_path ) ) {
			return;
		}

		/**
		 * Taxonomy name
		 *
		 * attribute_size => size
		 */
		$taxonomy = str_replace( 'attribute_', '', $attribute_name );

		/**
		 * Get term
		 */
		$term = get_term_by(
			'slug',
			$option,
			$taxonomy
		);

		include $template_path;
	}

	/**
	 * Hide default dropdowns
	 */
	public function hide_default_dropdowns( $html, $args ) {

		return '<div class="was-hidden-select">' . $html . '</div>';
	}
}