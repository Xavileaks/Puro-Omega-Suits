<?php
/** Resolve the partner before the MU integration renders the cart or issues its checkout ticket. */
defined( 'ABSPATH' ) || exit;

add_action( 'template_redirect', 'posu_store_frame_coupon', -1001 );

function posu_store_frame_coupon() {
    if ( ! preg_match( '~^/embed/([1-9][0-9]*)/?$~D', $_SERVER['REQUEST_URI'] ?? '', $match )
        || ! \PuroOmega\EmbeddedStore\permitted( (int) $match[1] )
        || ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->session ) {
        return;
    }

    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    $dest = $_SERVER['HTTP_SEC_FETCH_DEST'] ?? '';
    if ( 'GET' === $method && 'iframe' === $dest ) {
        $url = wp_parse_url( $_SERVER['HTTP_REFERER'] ?? '' );
        $port = $url['port'] ?? 443;
        $origin = 'https' === ( $url['scheme'] ?? '' ) ? 'https://' . strtolower( $url['host'] ?? '' ) . ( 443 === $port ? '' : ':' . $port ) : '';
    } elseif ( in_array( $dest, array( '', 'empty' ), true )
        && '1' === ( $_SERVER['HTTP_X_PUROOMEGA_FRAME'] ?? '' )
        && 'same-origin' === ( $_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin' )
        && ( 'GET' === $method || ( 'POST' === $method && empty( $_POST )
            && '1' === ( $_SERVER['HTTP_X_PUROOMEGA_CHECKOUT'] ?? '' )
            && home_url() === ( $_SERVER['HTTP_ORIGIN'] ?? '' ) ) ) ) {
        $origin = $_SERVER['HTTP_X_PUROOMEGA_PARENT'] ?? '';
    } else {
        return;
    }

    $settings = get_option( 'posu_settings', array() );
    if ( empty( $settings['features']['woocommerce_embedded_store'] ) ) { return; }
    $rules = $settings['embedded_store']['rules'] ?? array();
    $allowed = \PuroOmega\EmbeddedStore\PARENT_ORIGINS;
    $code = '';
    foreach ( $rules as $rule ) {
        if ( '' === ( $rule['coupon'] ?? '' ) || ! in_array( $rule['origins'], $allowed, true ) ) { continue; }
        if ( $origin === $rule['origins'] ) {
            $code = $rule['coupon'];
            break;
        }
        if ( 'iframe' === $dest && ! in_array( $origin, $allowed, true ) ) {
            add_filter( 'posu_store_await_parent', '__return_true' );
            break;
        }
    }

    $previous = (string) WC()->session->get( 'posu_auto_coupon', '' );
    if ( '' === $code && '' === $previous ) { return; }
    $cart = WC()->cart;
    $notices = wc_get_notices();
    try {
        $active = posu_store_sync_coupon( $cart, $code, $previous );
        if ( $previous !== $active ) {
            WC()->session->set( 'posu_auto_coupon', $active );
        }
        if ( '' !== $active ) {
            add_filter( 'posu_store_auto_coupon', static function () use ( $active ) { return $active; } );
        }
    } finally {
        // Automatic checks must not leave duplicate notices or clear unrelated errors.
        wc_set_notices( $notices );
    }
}

function posu_store_sync_coupon( $cart, $code, $previous ) {
    $id = '' !== $code && ! $cart->is_empty() && wc_coupons_enabled() ? posu_store_coupon_id( $code ) : 0;
    $coupon = $id ? new WC_Coupon( $id ) : null;
    if ( ! $coupon || ! $coupon->get_id() || true !== ( new WC_Discounts( $cart ) )->is_coupon_valid( $coupon ) ) {
        $code = '';
    }

    // Only undo discounts applied by this integration. Preserve customer-entered codes.
    if ( '' !== $previous && $previous !== $code && $cart->has_discount( $previous ) ) {
        $cart->remove_coupon( $previous );
        $cart->calculate_totals();
    }
    if ( '' === $code ) { return ''; }
    if ( $cart->has_discount( $code ) ) { return $previous === $code ? $code : ''; }
    if ( $coupon->get_individual_use() && $cart->get_applied_coupons() ) { return ''; }
    if ( ! $cart->apply_coupon( $code ) ) { return ''; }
    $cart->calculate_totals();
    return $cart->has_discount( $code ) ? $code : '';
}
