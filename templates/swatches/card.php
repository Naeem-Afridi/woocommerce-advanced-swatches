<?php
/**
 * Card Swatch Template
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
 * Get term label
 */
$label = $term ? $term->name : $option;

/**
 * Optional image/icon support
 * Future enhancement:
 * Get from term meta
 */
$image_url = '';

?>

<div
	class="was-swatch-item was-swatch-card"
	data-attribute="<?php echo esc_attr( $attribute_name ); ?>"
	data-value="<?php echo esc_attr( $option ); ?>"
	role="button"
	tabindex="0"
>

	<?php if ( ! empty( $image_url ) ) : ?>

		<div class="was-swatch-image">
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $label ); ?>"
			>
		</div>

	<?php endif; ?>

	<div class="was-swatch-content">

		<div class="was-swatch-title">
			<?php echo esc_html( $label ); ?>
		</div>

		<div class="was-swatch-price-diff">
			<!-- Future enhancement -->
		</div>

	</div>

	<div class="was-swatch-check">
		✓
	</div>

</div>