<?php
/** Default address country for the classic WooCommerce checkout. */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function posu_checkout_selling_countries() {
    return function_exists( 'WC' ) && isset( WC()->countries )
        ? WC()->countries->get_allowed_countries()
        : array();
}

// Only change the initial form values. Never write to the account or customer session.
add_action( 'wp', 'posu_checkout_register_country_defaults' );
function posu_checkout_register_country_defaults() {
    if ( is_admin() || ! function_exists( 'is_checkout' ) || ! is_checkout()
        || ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() ) ) {
        return;
    }

    $settings = posu_get_settings();
    $country  = $settings['woocommerce']['checkout_default_country'];
    if ( empty( $settings['features']['checkout_field_layout'] ) || ! is_string( $country )
        || '' === $country || ! isset( posu_checkout_selling_countries()[ $country ] ) ) {
        return;
    }

    $session = WC()->session ? (array) WC()->session->get( 'customer' ) : array();
    $default = wc_get_customer_default_location();
    foreach ( array( 'billing', 'shipping' ) as $type ) {
        $key = $type . '_country';
        if ( isset( $_POST[ $key ] ) || ! empty( $session[ 'billing' === $type ? 'country' : 'shipping_country' ] )
            || ( is_user_logged_in() && get_user_meta( get_current_user_id(), $key, true ) )
            || ( 'shipping' === $type && ! isset( WC()->countries->get_shipping_countries()[ $country ] ) ) ) {
            continue;
        }

        add_filter( 'default_checkout_' . $key, static function ( $value ) use ( $country, $default ) {
            return empty( $value ) || $value === $default['country'] ? $country : $value;
        } );

        // A state supplied by the store's default location belongs to the old country.
        if ( $country !== $default['country'] && ! empty( $default['state'] ) ) {
            add_filter( 'default_checkout_' . $type . '_state', static function ( $state ) use ( $default ) {
                return $state === $default['state'] ? '' : $state;
            } );
        }
    }
}
