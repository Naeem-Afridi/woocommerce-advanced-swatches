<?php
/**
 * Helper Functions Class
 *
 * @package WooCommerceAdvancedSwatches
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WAS_Helpers {

	/**
	 * Get saved attribute styles
	 *
	 * @return array
	 */
	public static function get_attribute_styles() {

		return get_option( 'was_attribute_styles', array() );
	}

	/**
	 * Get attribute swatch style
	 *
	 * @param string $attribute_name
	 * @return string
	 */
	public static function get_attribute_style( $attribute_name ) {

		$taxonomy = self::normalize_attribute_taxonomy( $attribute_name );
		$styles   = get_option( 'was_attribute_styles', array() );

		if ( ! is_array( $styles ) ) {
			return 'card';
		}

		$taxonomy_slug = str_replace( 'pa_', '', $taxonomy );

		foreach ( array( $taxonomy, $taxonomy_slug ) as $style_key ) {

			if ( ! empty( $styles[ $style_key ] ) ) {
				return self::validate_attribute_style( $styles[ $style_key ] );
			}
		}

		/**
		 * Global WooCommerce attributes are stored as pa_{slug} taxonomies.
		 */
		if ( taxonomy_exists( $taxonomy ) && function_exists( 'wc_attribute_taxonomy_id_by_name' ) ) {

			$attribute_id = absint( wc_attribute_taxonomy_id_by_name( $taxonomy ) );

			if ( $attribute_id && ! empty( $styles[ $attribute_id ] ) ) {
				return self::validate_attribute_style( $styles[ $attribute_id ] );
			}
		}

		$attributes = wc_get_attribute_taxonomies();

		if ( empty( $attributes ) ) {
			return 'card';
		}

		foreach ( $attributes as $attribute ) {

			if ( $attribute->attribute_name !== $taxonomy_slug ) {
				continue;
			}

			$attribute_id = absint( $attribute->attribute_id );

			if ( $attribute_id && ! empty( $styles[ $attribute_id ] ) ) {
				return self::validate_attribute_style( $styles[ $attribute_id ] );
			}
		}

		return 'card';
	}

	/**
	 * Normalize a variation attribute key to a taxonomy name.
	 *
	 * @param string $attribute_name Attribute name.
	 * @return string
	 */
	private static function normalize_attribute_taxonomy( $attribute_name ) {

		$taxonomy = preg_replace( '/^attribute_/', '', (string) $attribute_name );

		if ( 0 !== strpos( $taxonomy, 'pa_' ) ) {
			$taxonomy = wc_attribute_taxonomy_name( $taxonomy );
		}

		return $taxonomy;
	}

	/**
	 * Validate a saved attribute style.
	 *
	 * @param string $style Saved style.
	 * @return string
	 */
	private static function validate_attribute_style( $style ) {

		$style = sanitize_key( $style );

		if ( in_array( $style, array( 'card', 'color', 'dropdown' ), true ) ) {
			return $style;
		}

		return 'card';
	}

	/**
	 * Get term label
	 *
	 * @param object|string $term
	 * @param string        $option
	 * @return string
	 */
	public static function get_term_label( $term, $option ) {

		if ( $term && ! is_wp_error( $term ) ) {

			return $term->name;
		}

		return $option;
	}

	/**
	 * Get term color
	 *
	 * Temporary fallback mapping
	 *
	 * @param string $option
	 * @return string
	 */
	public static function get_term_color( $option ) {

		$colors = array(
			'white' => '#ffffff',
			'black' => '#000000',
			'grey'  => '#808080',
			'gray'  => '#808080',
			'blue'  => '#0000ff',
			'red'   => '#ff0000',
			'green' => '#008000',
			'beige' => '#d5c7a3',
		);

		$key = strtolower( $option );

		if ( isset( $colors[ $key ] ) ) {

			return $colors[ $key ];
		}

		return '#cccccc';
	}

	/**
	 * Placeholder image support
	 *
	 * @param int $term_id
	 * @return string
	 */
	public static function get_swatch_image( $term_id ) {

		return '';
	}
}
