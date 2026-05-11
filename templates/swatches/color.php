<?php
/**
 * Color Swatch Template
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
 * Get label
 */
$label = $term ? $term->name : $option;

/**
 * Temporary color mapping
 *
 * Later this will come from term meta
 */
$color_map = array(
	'white' => '#ffffff',
	'black' => '#000000',
	'grey'  => '#808080',
	'gray'  => '#808080',
	'blue'  => '#0000ff',
	'red'   => '#ff0000',
	'green' => '#008000',
	'beige' => '#d5c7a3',
);

$color = isset( $color_map[ strtolower( $option ) ] )
	? $color_map[ strtolower( $option ) ]
	: '#cccccc';

?>

<div
	class="was-swatch-item was-swatch-color"
	data-attribute="<?php echo esc_attr( $attribute_name ); ?>"
	data-value="<?php echo esc_attr( $option ); ?>"
	data-label="<?php echo esc_attr( $label ); ?>"
	role="button"
	tabindex="0"
	title="<?php echo esc_attr( $label ); ?>"
>

	<span
		class="was-color-box"
		style="background-color: <?php echo esc_attr( $color ); ?>;"
	></span>

</div>