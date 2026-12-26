<?php
/**
 * Poultry Farmer account dashboard.
 *
 * @package Poultry Farmer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dashboard_cards = array(
	'downloads' => array(
		'title' => __( 'My downloads', 'poultryfarmer' ),
		'text'  => __( 'Access your purchased toolkits.', 'poultryfarmer' ),
		'icon'  => '&#8595;',
		'url'   => wc_get_account_endpoint_url( 'downloads' ),
	),
	'orders' => array(
		'title' => __( 'Order history', 'poultryfarmer' ),
		'text'  => __( 'View previous purchases.', 'poultryfarmer' ),
		'icon'  => '&#9633;',
		'url'   => wc_get_account_endpoint_url( 'orders' ),
	),
	'account' => array(
		'title' => __( 'Account details', 'poultryfarmer' ),
		'text'  => __( 'Manage your personal details.', 'poultryfarmer' ),
		'icon'  => '&#9675;',
		'url'   => wc_get_account_endpoint_url( 'edit-account' ),
	),
	'support' => array(
		'title' => __( 'Order support', 'poultryfarmer' ),
		'text'  => __( 'Get help with your purchase.', 'poultryfarmer' ),
		'icon'  => '&#9742;',
		'url'   => home_url( '/contact/' ),
	),
);
?>
<h2 class="poultryfarmer-account-dashboard__heading"><?php esc_html_e( 'Welcome back', 'poultryfarmer' ); ?></h2>
<p class="poultryfarmer-account-dashboard__intro"><?php esc_html_e( 'Access your purchased toolkits, view orders and manage your account.', 'poultryfarmer' ); ?></p>
<div class="poultryfarmer-account-dashboard__grid">
	<?php foreach ( $dashboard_cards as $card ) : ?>
		<a class="poultryfarmer-account-dashboard__card" href="<?php echo esc_url( $card['url'] ); ?>">
			<span class="poultryfarmer-account-dashboard__icon" aria-hidden="true"><?php echo wp_kses_post( $card['icon'] ); ?></span>
			<span>
				<strong><?php echo esc_html( $card['title'] ); ?></strong>
				<span><?php echo esc_html( $card['text'] ); ?></span>
			</span>
		</a>
	<?php endforeach; ?>
</div>
