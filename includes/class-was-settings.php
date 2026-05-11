<?php
/**
 * Settings Class
 *
 * @package WooCommerceAdvancedSwatches
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WAS_Settings {

	/**
	 * Constructor
	 */
	public function __construct() {

		add_action(
			'admin_init',
			array( $this, 'maybe_save_attribute_settings' )
		);

		/**
		 * Add field on add screen
		 */
		add_action(
			'woocommerce_after_add_attribute_fields',
			array( $this, 'add_attribute_fields' )
		);

		/**
		 * Add field on edit screen
		 */
		add_action(
			'woocommerce_after_edit_attribute_fields',
			array( $this, 'edit_attribute_fields' )
		);

		/**
		 * Save new attribute
		 */
		add_action(
			'woocommerce_attribute_added',
			array( $this, 'save_attribute_settings' ),
			10,
			2
		);

		/**
		 * Update attribute
		 */
		add_action(
			'woocommerce_attribute_updated',
			array( $this, 'update_attribute_settings' ),
			10,
			3
		);
	}

	/**
	 * Add field
	 */
	public function add_attribute_fields() {

		?>

		<div class="form-field">

			<label for="was_swatch_style">
				<?php esc_html_e( 'Swatch Style', 'woocommerce-advanced-swatches' ); ?>
			</label>

			<select name="was_swatch_style" id="was_swatch_style">

				<option value="card">
					<?php esc_html_e( 'Card', 'woocommerce-advanced-swatches' ); ?>
				</option>

				<option value="color">
					<?php esc_html_e( 'Color', 'woocommerce-advanced-swatches' ); ?>
				</option>

				<option value="dropdown">
					<?php esc_html_e( 'Dropdown', 'woocommerce-advanced-swatches' ); ?>
				</option>

			</select>

		</div>

		<?php
	}

	/**
	 * Edit field
	 */
	public function edit_attribute_fields( $attribute = null ) {

		$styles = get_option( 'was_attribute_styles', array() );
		$attribute_id = isset( $attribute->attribute_id )
			? absint( $attribute->attribute_id )
			: 0;

		if ( empty( $attribute_id ) && ! empty( $_GET['edit'] ) ) {
			$attribute_id = absint( $_GET['edit'] );
		}

		$current_style = is_array( $styles ) && isset( $styles[ $attribute_id ] )
			? $styles[ $attribute_id ]
			: 'card';

		if ( ! in_array( $current_style, array( 'card', 'color', 'dropdown' ), true ) ) {
			$current_style = 'card';
		}

		?>

		<tr class="form-field">

			<th scope="row">
				<label for="was_swatch_style">
					<?php esc_html_e( 'Swatch Style', 'woocommerce-advanced-swatches' ); ?>
				</label>
			</th>

			<td>

				<select name="was_swatch_style" id="was_swatch_style">

					<option value="card"
						<?php selected( $current_style, 'card' ); ?>>
						<?php esc_html_e( 'Card', 'woocommerce-advanced-swatches' ); ?>
					</option>

					<option value="color"
						<?php selected( $current_style, 'color' ); ?>>
						<?php esc_html_e( 'Color', 'woocommerce-advanced-swatches' ); ?>
					</option>

					<option value="dropdown"
						<?php selected( $current_style, 'dropdown' ); ?>>
						<?php esc_html_e( 'Dropdown', 'woocommerce-advanced-swatches' ); ?>
					</option>

				</select>

			</td>

		</tr>

		<?php
	}

	/**
	 * Save new attribute settings
	 */
	public function save_attribute_settings( $id, $data ) {

		$style = $this->get_posted_swatch_style();

		if ( empty( $style ) ) {
			return;
		}

		$this->save_attribute_style( $id, $style );
	}

	/**
	 * Update attribute settings
	 */
	public function update_attribute_settings( $id, $data, $old_slug ) {

		$style = $this->get_posted_swatch_style();

		if ( empty( $style ) ) {
			return;
		}

		$this->save_attribute_style( $id, $style );
	}

	/**
	 * Save edit attribute settings when only plugin fields changed.
	 */
	public function maybe_save_attribute_settings() {

		if ( empty( $_POST['was_swatch_style'] ) || empty( $_GET['edit'] ) ) {
			return;
		}

		if ( empty( $_GET['page'] ) || 'product_attributes' !== $_GET['page'] ) {
			return;
		}

		if ( ! current_user_can( 'manage_product_terms' ) ) {
			return;
		}

		$attribute_id = absint( $_GET['edit'] );
		$nonce        = isset( $_POST['_wpnonce'] )
			? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) )
			: '';

		if ( ! wp_verify_nonce( $nonce, 'woocommerce-save-attribute_' . $attribute_id ) ) {
			return;
		}

		$style = $this->get_posted_swatch_style();

		if ( empty( $style ) ) {
			return;
		}

		$this->save_attribute_style( $attribute_id, $style );
	}

	/**
	 * Get sanitized posted swatch style.
	 *
	 * @return string
	 */
	private function get_posted_swatch_style() {

		if ( empty( $_POST['was_swatch_style'] ) ) {
			return '';
		}

		$style = sanitize_key( wp_unslash( $_POST['was_swatch_style'] ) );

		if ( ! in_array( $style, array( 'card', 'color', 'dropdown' ), true ) ) {
			return '';
		}

		return $style;
	}

	/**
	 * Save attribute style.
	 *
	 * @param int    $attribute_id Attribute ID.
	 * @param string $style        Swatch style.
	 */
	private function save_attribute_style( $attribute_id, $style ) {

		$attribute_id = absint( $attribute_id );

		if ( empty( $attribute_id ) ) {
			return;
		}

		$styles = get_option( 'was_attribute_styles', array() );

		if ( ! is_array( $styles ) ) {
			$styles = array();
		}

		$styles[ $attribute_id ] = $style;

		if ( function_exists( 'wc_get_attribute' ) ) {

			$attribute = wc_get_attribute( $attribute_id );

			if ( $attribute && ! empty( $attribute->slug ) ) {
				$styles[ $attribute->slug ] = $style;
				$styles[ str_replace( 'pa_', '', $attribute->slug ) ] = $style;
			}
		}

		update_option( 'was_attribute_styles', $styles );
	}
}
