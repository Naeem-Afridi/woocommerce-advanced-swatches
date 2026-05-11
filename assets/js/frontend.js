jQuery(function ($) {

	'use strict';

	/**
	 * Initialize variation forms
	 */
	$('.variations_form').each(function () {

		const $form = $(this);

		/**
		 * Top price container
		 */
		const $topPrice = $form.find('.was-top-price');

		/**
		 * Store selected attributes
		 */
		let selectedAttributes = {};

		/**
		 * ------------------------------------------------
		 * Update Available Swatches
		 * ------------------------------------------------
		 */
		function updateAvailableSwatches() {

			const variations = $form.data('product_variations');

			if (!variations || !variations.length) {
				return;
			}

			$form.closest('.product')
				.find('.was-swatch-item')
				.each(function () {

					const $swatch = $(this);

					const attribute = $swatch.data('attribute');
					const value = $swatch.data('value');

					let isAvailable = false;

					/**
					 * Check all variations
					 */
					variations.forEach(function (variation) {

						/**
						 * Ignore out of stock
						 */
						if (!variation.is_in_stock) {
							return;
						}

						let matches = true;

						/**
						 * Clone current selections
						 */
						let testSelections = {
							...selectedAttributes
						};

						/**
						 * Test current swatch value
						 */
						testSelections[attribute] = value;

						/**
						 * Compare selected attributes
						 */
						$.each(testSelections, function (selectedAttr, selectedValue) {

							/**
							 * Skip empty selections
							 */
							if (!selectedValue) {
								return true;
							}

							/**
							 * WooCommerce wildcard support
							 *
							 * Empty variation value means:
							 * ANY VALUE ACCEPTED
							 */
							const variationValue =
								variation.attributes[selectedAttr] || '';

							if (
								variationValue !== '' &&
								variationValue !== selectedValue
							) {
								matches = false;
							}
						});

						/**
						 * Matching variation found
						 */
						if (matches) {
							isAvailable = true;
						}
					});

					/**
					 * Toggle disabled state
					 */
					$swatch.toggleClass('disabled', !isAvailable);
				});
		}

		/**
		 * ------------------------------------------------
		 * Update Top Price
		 * ------------------------------------------------
		 */
		function updateTopPrice() {

			const variations = $form.data('product_variations');

			if (!variations || !variations.length) {
				return;
			}

			const variation = variations.find(function (variation) {

				let matched = true;

				$.each(selectedAttributes, function (attr, val) {

					const variationValue =
						variation.attributes[attr] || '';

					if (
						variationValue !== '' &&
						variationValue !== val
					) {
						matched = false;
					}
				});

				return matched;
			});

			if (variation && variation.price_html) {
				$topPrice.html(variation.price_html);
			}
		}

		/**
		 * ------------------------------------------------
		 * Swatch Click Handler
		 * ------------------------------------------------
		 */
		$form.closest('.product')
			.find('.was-swatch-item')
			.on('click', function () {

				const $swatch = $(this);

				/**
				 * Ignore disabled swatches
				 */
				if ($swatch.hasClass('disabled')) {
					return;
				}

				const attribute = $swatch.data('attribute');
				const value = $swatch.data('value');

				/**
				 * Save selected value
				 */
				selectedAttributes[attribute] = value;

				/**
				 * Remove active states
				 */
				$swatch
					.closest('.was-options')
					.find('.was-swatch-item')
					.removeClass('active');

				/**
				 * Activate current swatch
				 */
				$swatch.addClass('active');

				/**
				 * Find WooCommerce hidden select
				 */
				const $select = $form.find(
					'select[name="' + attribute + '"]'
				);

				/**
				 * Update WooCommerce select
				 */
				$select
					.val(value)
					.trigger('change');

				/**
				 * Refresh swatch availability
				 */
				updateAvailableSwatches();

				/**
				 * Update top price
				 */
				updateTopPrice();
			});

		/**
		 * ------------------------------------------------
		 * Default Variation Selection
		 * ------------------------------------------------
		 */
		function selectDefaultVariation() {

			const variations = $form.data('product_variations');

			if (!variations || !variations.length) {
				return;
			}

			/**
			 * Get WooCommerce default selections
			 */
			let defaultAttributes = {};

			$form.find('select').each(function () {

				const name = $(this).attr('name');
				const value = $(this).val();

				if (value) {
					defaultAttributes[name] = value;
				}
			});

			let defaultVariation = null;

			/**
			 * Try WooCommerce defaults first
			 */
			if (Object.keys(defaultAttributes).length) {

				defaultVariation = variations.find(function (variation) {

					let matches = true;

					$.each(defaultAttributes, function (attribute, value) {

						const variationValue =
							variation.attributes[attribute] || '';

						/**
						 * Wildcard support
						 */
						if (
							variationValue !== '' &&
							variationValue !== value
						) {
							matches = false;
						}
					});

					return matches;
				});
			}

			/**
			 * Fallback to first in-stock variation
			 */
			if (!defaultVariation) {

				defaultVariation = variations.find(function (variation) {
					return variation.is_in_stock;
				});
			}

			if (!defaultVariation) {
				return;
			}

			/**
			 * Show top price immediately
			 */
			if (defaultVariation.price_html) {
				$topPrice.html(defaultVariation.price_html);
			}

			/**
			 * Apply variation selections
			 */
			$.each(defaultVariation.attributes, function (attribute, value) {

				/**
				 * Skip wildcard attributes
				 */
				if (!value) {
					return;
				}

				selectedAttributes[attribute] = value;

				/**
				 * Find matching swatch
				 */
				const $swatch = $form
					.closest('.product')
					.find(
						'.was-swatch-item[data-attribute="' + attribute + '"][data-value="' + value + '"]'
					);

				/**
				 * Activate swatch
				 */
				$swatch.addClass('active');

				/**
				 * Update WooCommerce select
				 */
				$form.find('select[name="' + attribute + '"]')
					.val(value)
					.trigger('change');
			});
		}

		/**
		 * Initialize plugin
		 */
		selectDefaultVariation();

		updateAvailableSwatches();

		updateTopPrice();

	});

});