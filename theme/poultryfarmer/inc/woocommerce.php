<?php
/**
 * WooCommerce integration for Poultry Farmer digital products.
 *
 * @package Poultry Farmer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Declare WooCommerce support. */
function poultryfarmer_woocommerce_setup() {
	add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'poultryfarmer_woocommerce_setup' );

/** Use the approved Shop and cart headings without changing stored Page titles. */
function poultryfarmer_woocommerce_archive_page_title( $show_title ) {
	return is_shop() ? false : $show_title;
}
add_filter( 'woocommerce_show_page_title', 'poultryfarmer_woocommerce_archive_page_title' );

/** Show the dynamic product category before the title in the Shop grid. */
function poultryfarmer_woocommerce_archive_category() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$terms = wc_get_product_category_list( $product->get_id(), ', ' );
	if ( '' !== trim( wp_strip_all_tags( $terms ) ) ) {
		printf( '<p class="poultryfarmer-product-card__category">%s</p>', wp_kses_post( $terms ) );
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'poultryfarmer_woocommerce_archive_category', 5 );

/** Show the dynamic product category above the single-product title. */
function poultryfarmer_woocommerce_single_category() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$terms = wc_get_product_category_list( $product->get_id(), ', ' );
	if ( '' !== trim( wp_strip_all_tags( $terms ) ) ) {
		printf( '<p class="poultryfarmer-single-product__category">%s</p>', wp_kses_post( $terms ) );
	}
}
add_action( 'woocommerce_single_product_summary', 'poultryfarmer_woocommerce_single_category', 2 );

/** Replace the cart page title copy while preserving the native cart block. */
function poultryfarmer_woocommerce_cart_title( $title, $id = 0 ) {
	if ( function_exists( 'is_cart' ) && is_cart() && 'Cart' === $title ) {
		return __( 'Your cart', 'poultryfarmer' );
	}

	return $title;
}
add_filter( 'the_title', 'poultryfarmer_woocommerce_cart_title', 10, 2 );

/** Keep the digital product page focused on the decision and downloadable resource. */
function poultryfarmer_woocommerce_single_product_layout() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
	add_action( 'woocommerce_after_single_product_summary', 'poultryfarmer_woocommerce_product_details', 10 );
}
add_action( 'wp', 'poultryfarmer_woocommerce_single_product_layout' );

/** Explain digital delivery without promising access before payment confirmation. */
function poultryfarmer_woocommerce_product_delivery_note() {
	global $product;

	if ( ! $product instanceof WC_Product || ( ! $product->is_virtual() && ! $product->is_downloadable() ) ) {
		return;
	}
	?>
	<section class="poultryfarmer-product-delivery" aria-label="<?php esc_attr_e( 'Digital purchase benefits', 'poultryfarmer' ); ?>">
		<div class="poultryfarmer-product-delivery__item">
			<svg class="poultryfarmer-product-delivery__icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M10 18h4"/><path d="m9 10 2 2 4-4"/></svg>
			<strong><?php esc_html_e( 'Pay with M-PESA', 'poultryfarmer' ); ?></strong>
		</div>
		<div class="poultryfarmer-product-delivery__item">
			<svg class="poultryfarmer-product-delivery__icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m-5-5 5 5 5-5"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
			<strong><?php esc_html_e( 'Instant download', 'poultryfarmer' ); ?></strong>
		</div>
		<div class="poultryfarmer-product-delivery__item">
			<svg class="poultryfarmer-product-delivery__icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="m4 7 8 6 8-6"/></svg>
			<strong><?php esc_html_e( 'Download link via email', 'poultryfarmer' ); ?></strong>
		</div>
		<p class="poultryfarmer-product-delivery__note"><?php esc_html_e( 'Access your toolkit immediately after successful payment.', 'poultryfarmer' ); ?></p>
	</section>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'poultryfarmer_woocommerce_product_delivery_note', 25 );

/** Provide a destination beside the native purchase controls. */
function poultryfarmer_woocommerce_purchase_actions_anchor() {
	echo '<span id="poultryfarmer-purchase-actions" tabindex="-1"></span>';
}
add_action( 'woocommerce_single_product_summary', 'poultryfarmer_woocommerce_purchase_actions_anchor', 29 );

/** Render editor-managed product details as a visible decision-support section. */
function poultryfarmer_woocommerce_product_details() {
	global $post;

	if ( ! $post instanceof WP_Post ) {
		return;
	}

	$content = trim( (string) $post->post_content );
	if ( '' === $content ) {
		return;
	}
	?>
	<section class="poultryfarmer-product-details" aria-labelledby="poultryfarmer-product-details-title">
		<h2 id="poultryfarmer-product-details-title"><?php esc_html_e( 'Digital product details', 'poultryfarmer' ); ?></h2>
		<div class="poultryfarmer-product-details__content">
			<?php echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<div class="poultryfarmer-product-details__cta">
			<a class="button" href="#poultryfarmer-purchase-actions"><?php esc_html_e( 'View purchase options', 'poultryfarmer' ); ?></a>
		</div>
	</section>
	<?php
}

/** Use decision-oriented copy for a digital product purchase. */
function poultryfarmer_woocommerce_single_add_to_cart_text( $text ) {
	global $product;

	if ( $product instanceof WC_Product && ( $product->is_virtual() || $product->is_downloadable() ) ) {
		return __( 'Add to Cart', 'poultryfarmer' );
	}

	return $text;
}
add_filter( 'woocommerce_product_single_add_to_cart_text', 'poultryfarmer_woocommerce_single_add_to_cart_text' );

/** Add a checkout shortcut to purchasable virtual or downloadable products. */
function poultryfarmer_woocommerce_buy_now_button() {
	global $product;

	if (
		! $product instanceof WC_Product
		|| ! in_array( $product->get_type(), array( 'simple', 'variable' ), true )
		|| ( ! $product->is_virtual() && ! $product->is_downloadable() )
	) {
		return;
	}

	$token = wp_generate_uuid4();
	?>
	<input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>">
	<input type="hidden" name="pf_buy_now_token" value="<?php echo esc_attr( $token ); ?>">
	<input type="hidden" name="pf_buy_now_nonce" value="<?php echo esc_attr( wp_create_nonce( 'poultryfarmer_buy_now_' . $token ) ); ?>">
	<button type="submit" name="pf_buy_now" value="1" class="button alt poultryfarmer-buy-now" aria-label="<?php echo esc_attr( sprintf( __( 'Buy %s now and continue to checkout', 'poultryfarmer' ), $product->get_name() ) ); ?>" data-label="<?php esc_attr_e( 'Buy Now', 'poultryfarmer' ); ?>" data-loading-label="<?php esc_attr_e( 'Continuing to checkout…', 'poultryfarmer' ); ?>">
		<?php esc_html_e( 'Buy Now', 'poultryfarmer' ); ?>
	</button>
	<?php
}
add_action( 'woocommerce_after_add_to_cart_button', 'poultryfarmer_woocommerce_buy_now_button' );

/** Return the validated idempotency token for a Buy Now submission. */
function poultryfarmer_woocommerce_buy_now_token() {
	if (
		! isset( $_REQUEST['pf_buy_now'], $_REQUEST['pf_buy_now_token'], $_REQUEST['pf_buy_now_nonce'] )
		|| ! is_string( $_REQUEST['pf_buy_now'] )
		|| ! is_string( $_REQUEST['pf_buy_now_token'] )
		|| ! is_string( $_REQUEST['pf_buy_now_nonce'] )
		|| '1' !== wp_unslash( $_REQUEST['pf_buy_now'] )
	) {
		return '';
	}

	$token = sanitize_text_field( wp_unslash( $_REQUEST['pf_buy_now_token'] ) );
	$nonce = sanitize_text_field( wp_unslash( $_REQUEST['pf_buy_now_nonce'] ) );

	if ( ! preg_match( '/^[a-f0-9-]{36}$/i', $token ) || ! wp_verify_nonce( $nonce, 'poultryfarmer_buy_now_' . $token ) ) {
		return '';
	}

	return $token;
}

/** Require a valid form token when the Buy Now submit control is used. */
function poultryfarmer_woocommerce_buy_now_validate( $passed ) {
	if ( isset( $_REQUEST['pf_buy_now'] ) && '' === poultryfarmer_woocommerce_buy_now_token() ) {
		wc_add_notice( __( 'Please refresh the product page and try Buy Now again.', 'poultryfarmer' ), 'error' );
		return false;
	}

	return $passed;
}
add_filter( 'woocommerce_add_to_cart_validation', 'poultryfarmer_woocommerce_buy_now_validate' );

/** Reject replayed Buy Now submissions before WooCommerce adds the item again. */
function poultryfarmer_woocommerce_buy_now_prevent_duplicate() {
	$token = poultryfarmer_woocommerce_buy_now_token();

	if ( '' === $token || ! WC()->session ) {
		return;
	}

	$tokens = WC()->session->get( 'poultryfarmer_buy_now_tokens', array() );
	if ( isset( $tokens[ $token ] ) ) {
		wp_safe_redirect( wc_get_checkout_url() );
		exit;
	}
}
add_action( 'wp_loaded', 'poultryfarmer_woocommerce_buy_now_prevent_duplicate', 19 );

/** Record successful Buy Now submissions for replay protection. */
function poultryfarmer_woocommerce_buy_now_record_submission() {
	$token = poultryfarmer_woocommerce_buy_now_token();

	if ( '' === $token || ! WC()->session ) {
		return;
	}

	$tokens   = WC()->session->get( 'poultryfarmer_buy_now_tokens', array() );
	$cutoff   = time() - DAY_IN_SECONDS;
	$tokens   = array_filter(
		$tokens,
		static function ( $created_at ) use ( $cutoff ) {
			return is_numeric( $created_at ) && (int) $created_at >= $cutoff;
		}
	);
	$tokens[ $token ] = time();
	WC()->session->set( 'poultryfarmer_buy_now_tokens', array_slice( $tokens, -20, null, true ) );
}
add_action( 'woocommerce_add_to_cart', 'poultryfarmer_woocommerce_buy_now_record_submission', 10, 6 );

/** Send valid Buy Now submissions directly to the configured checkout page. */
function poultryfarmer_woocommerce_buy_now_redirect( $url ) {
	return '' !== poultryfarmer_woocommerce_buy_now_token() ? wc_get_checkout_url() : $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'poultryfarmer_woocommerce_buy_now_redirect' );

/** Disable only the Buy Now form after its first submit, including keyboard submits. */
function poultryfarmer_woocommerce_buy_now_script() {
	if ( ! is_product() ) {
		return;
	}
	?>
	<script>
		document.addEventListener('submit', function (event) {
			const button = event.submitter;
			if (!button || !button.matches('button[name="pf_buy_now"]')) return;
			if (button.dataset.submitting === 'true') {
				event.preventDefault();
				return;
			}
			button.dataset.submitting = 'true';
			button.setAttribute('aria-disabled', 'true');
			button.textContent = button.dataset.loadingLabel;
		});
		window.addEventListener('pageshow', function () {
			document.querySelectorAll('button[name="pf_buy_now"][data-submitting="true"]').forEach(function (button) {
				button.dataset.submitting = 'false';
				button.removeAttribute('aria-disabled');
				button.textContent = button.dataset.label;
			});
		});
	</script>
	<?php
}
add_action( 'wp_footer', 'poultryfarmer_woocommerce_buy_now_script', 20 );

/** Link archive cards to their digital product page. */
function poultryfarmer_woocommerce_archive_add_to_cart_text( $text, $product ) {
	if ( is_shop() ) {
		return $text;
	}

	return $product instanceof WC_Product ? __( 'View toolkit', 'poultryfarmer' ) : $text;
}
add_filter( 'woocommerce_product_add_to_cart_text', 'poultryfarmer_woocommerce_archive_add_to_cart_text', 10, 2 );

/** Add a direct product link before WooCommerce's native loop action on Shop. */
function poultryfarmer_woocommerce_archive_product_link( $link, $product, $args ) {
	if ( ! $product instanceof WC_Product ) {
		return $link;
	}

	if ( is_shop() ) {
		$view_link = sprintf(
			'<a href="%1$s" class="button poultryfarmer-product-card__view-button" aria-label="%2$s">%3$s</a>',
			esc_url( $product->get_permalink() ),
			esc_attr( sprintf( __( 'View toolkit: %s', 'poultryfarmer' ), $product->get_name() ) ),
			esc_html__( 'View toolkit', 'poultryfarmer' )
		);

		return '<div class="poultryfarmer-product-card__actions">' . $view_link . $link . '</div>';
	}

	return sprintf(
		'<a href="%1$s" class="button product_type_simple">%2$s</a>',
		esc_url( get_permalink( $product->get_id() ) ),
		esc_html__( 'View toolkit', 'poultryfarmer' )
	);
}
add_filter( 'woocommerce_loop_add_to_cart_link', 'poultryfarmer_woocommerce_archive_product_link', 20, 3 );

/** Link empty-cart product grid actions to their product pages. */
function poultryfarmer_woocommerce_empty_cart_product_link( $html, $data, $product ) {
	if ( ! is_cart() || ! WC()->cart || ! WC()->cart->is_empty() ) {
		return $html;
	}

	$processor = new WP_HTML_Tag_Processor( $html );
	if ( $processor->next_tag( array( 'tag_name' => 'a', 'class_name' => 'add_to_cart_button' ) ) ) {
		$processor->set_attribute( 'href', $product->get_permalink() );
		$processor->set_attribute( 'aria-label', sprintf( __( 'View toolkit: %s', 'poultryfarmer' ), $product->get_name() ) );
		$processor->remove_class( 'add_to_cart_button' );
		$processor->remove_class( 'ajax_add_to_cart' );
		foreach ( array( 'data-quantity', 'data-product_id', 'data-product_sku', 'data-price', 'rel' ) as $attribute ) {
			$processor->remove_attribute( $attribute );
		}
	}

	return $processor->get_updated_html();
}
add_filter( 'woocommerce_blocks_product_grid_item_html', 'poultryfarmer_woocommerce_empty_cart_product_link', 20, 3 );

/** Add concise editor-managed decision copy to digital product cards. */
function poultryfarmer_woocommerce_archive_decision_copy() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$description = wp_trim_words( wp_strip_all_tags( $product->get_short_description() ), 28 );
	if ( '' !== $description ) {
		printf( '<p class="poultryfarmer-product-card__summary">%s</p>', esc_html( $description ) );
	}
}
add_action( 'woocommerce_after_shop_loop_item_title', 'poultryfarmer_woocommerce_archive_decision_copy', 7 );

/** Explain order state without promising access before WooCommerce grants it. */
function poultryfarmer_woocommerce_order_access_panel( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}

	$downloads = $order->is_download_permitted() ? $order->get_downloadable_items() : array();
	$status    = $order->get_status();

	if ( ! empty( $downloads ) ) {
		$eyebrow = __( 'Payment confirmed', 'poultryfarmer' );
		$title   = __( 'Your files are ready', 'poultryfarmer' );
		$message = __( 'Download your digital product below. You can also return to My Account to access eligible files again.', 'poultryfarmer' );
		$tone    = 'confirmed';
	} elseif ( in_array( $status, array( 'pending', 'on-hold' ), true ) ) {
		$eyebrow = __( 'Payment pending', 'poultryfarmer' );
		$title   = __( 'We are waiting for payment confirmation', 'poultryfarmer' );
		$message = __( 'Your download will become available after WooCommerce confirms payment. Keep this order number for reference.', 'poultryfarmer' );
		$tone    = 'pending';
	} elseif ( 'failed' === $status ) {
		$eyebrow = __( 'Payment not completed', 'poultryfarmer' );
		$title   = __( 'Your files are not available yet', 'poultryfarmer' );
		$message = __( 'The payment was not confirmed. Try again from your order or contact support if money left your account.', 'poultryfarmer' );
		$tone    = 'attention';
	} elseif ( in_array( $status, array( 'cancelled', 'refunded' ), true ) ) {
		$eyebrow = __( 'Order closed', 'poultryfarmer' );
		$title   = __( 'Download access is not available', 'poultryfarmer' );
		$message = __( 'This order was cancelled or refunded. Contact support if the order status does not match your records.', 'poultryfarmer' );
		$tone    = 'attention';
	} else {
		$eyebrow = __( 'Order received', 'poultryfarmer' );
		$title   = __( 'We are preparing your access', 'poultryfarmer' );
		$message = __( 'Check your order details below. Eligible downloads appear only after payment and order validation are complete.', 'poultryfarmer' );
		$tone    = 'pending';
	}
	?>
	<section class="poultryfarmer-order-access poultryfarmer-order-access--<?php echo esc_attr( $tone ); ?>" aria-labelledby="poultryfarmer-order-access-title">
		<p class="poultryfarmer-order-access__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<h2 id="poultryfarmer-order-access-title"><?php echo esc_html( $title ); ?></h2>
		<p><?php echo esc_html( $message ); ?></p>
		<?php if ( ! empty( $downloads ) ) : ?>
			<ul class="poultryfarmer-order-access__downloads">
				<?php foreach ( $downloads as $download ) : ?>
					<li><a class="button" href="<?php echo esc_url( $download['download_url'] ); ?>">
						<?php printf( esc_html__( 'Download %s', 'poultryfarmer' ), esc_html( $download['download_name'] ) ); ?>
					</a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<div class="poultryfarmer-order-access__links">
			<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'downloads' ) ); ?>"><?php esc_html_e( 'My downloads', 'poultryfarmer' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact support', 'poultryfarmer' ); ?></a>
		</div>
	</section>
	<?php
}
add_action( 'woocommerce_thankyou', 'poultryfarmer_woocommerce_order_access_panel', 5 );

/** Add customer guidance before the native Checkout Block contact fields. */
function poultryfarmer_woocommerce_checkout_contact_guidance( $block_content ) {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
		return $block_content;
	}

	$guidance  = '<section class="poultryfarmer-checkout-guidance" aria-labelledby="poultryfarmer-checkout-guidance-title">';
	$guidance .= '<h2 id="poultryfarmer-checkout-guidance-title">' . esc_html__( 'Complete your order', 'poultryfarmer' ) . '</h2>';
	$guidance .= '<p>' . esc_html__( 'Enter your details below so we can process your order and send your download link to your email.', 'poultryfarmer' ) . '</p>';
	$guidance .= '<section class="poultryfarmer-product-delivery" aria-label="' . esc_attr__( 'Purchase reassurance', 'poultryfarmer' ) . '">';
	$guidance .= '<div class="poultryfarmer-product-delivery__item"><svg class="poultryfarmer-product-delivery__icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M10 18h4"/><path d="m9 10 2 2 4-4"/></svg><strong>' . esc_html__( 'Pay with M-PESA', 'poultryfarmer' ) . '</strong></div>';
	$guidance .= '<div class="poultryfarmer-product-delivery__item"><svg class="poultryfarmer-product-delivery__icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m-5-5 5 5 5-5"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg><strong>' . esc_html__( 'Instant download', 'poultryfarmer' ) . '</strong></div>';
	$guidance .= '<div class="poultryfarmer-product-delivery__item"><svg class="poultryfarmer-product-delivery__icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="m4 7 8 6 8-6"/></svg><strong>' . esc_html__( 'Download link via email', 'poultryfarmer' ) . '</strong></div>';
	$guidance .= '<p class="poultryfarmer-product-delivery__note">' . esc_html__( 'Access your toolkit immediately after successful payment.', 'poultryfarmer' ) . '</p>';
	$guidance .= '</section></section>';

	return $guidance . $block_content;
}
add_filter( 'render_block_woocommerce/checkout-contact-information-block', 'poultryfarmer_woocommerce_checkout_contact_guidance', 10, 1 );

/** Clarify the billing phone purpose for classic checkout fallback. */
function poultryfarmer_woocommerce_checkout_fields( $fields ) {
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['label'] = __( 'Phone number for payment and order updates', 'poultryfarmer' );
		$fields['billing']['billing_phone']['type']  = 'tel';
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'poultryfarmer_woocommerce_checkout_fields' );
