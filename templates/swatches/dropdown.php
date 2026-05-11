<?php
/**
 * Dropdown Swatch Template
 *
 * Available variables:
 * $product
 * $attribute_name
 * $option
 * $term
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get option label
 */
$label = $term ? $term->name : $option;

?>

<div
	class="was-swatch-item was-swatch-dropdown-item"
	data-attribute="<?php echo esc_attr( $attribute_name ); ?>"
	data-value="<?php echo esc_attr( $option ); ?>"
	role="option"
	tabindex="0"
>

	<span class="was-dropdown-label">
		<?php echo esc_html( $label ); ?>
	</span>

</div>