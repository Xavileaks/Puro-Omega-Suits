<?php
/** The widget reads the current WooCommerce cart. No secondary cart or stored prices. */
defined( 'ABSPATH' ) || exit;
$show = static function ( $key ) use ( $settings ) { return 'yes' === ( $settings[ 'show_' . $key ] ?? '' ); };
$checkout = function () use ( $settings, $labels ) {
    ?><a class="pc-action pc-pay" href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php $this->button( 'pay', $settings, $labels['pay'] ); ?></a><?php
};
?>
<div class="posu-cart pc-box" aria-live="polite"<?php if ( ! $cart->is_empty() && apply_filters( 'posu_store_await_parent', false ) ) { echo ' data-posu-await-parent'; } ?>>
    <?php if ( $cart->is_empty() ) : ?>
        <div class="pc-empty"><?php echo esc_html( $labels['empty'] ); ?></div>
        <?php if ( $show( 'back' ) ) : ?>
            <a class="pc-action pc-back" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php $this->button( 'back', $settings, $labels['back'] ); ?></a>
        <?php endif; ?>
    <?php else : ?>
        <?php if ( $show( 'subtotal' ) ) : ?>
            <div class="pc-row pc-subtotal"><span><?php echo esc_html( $labels['subtotal'] ); ?></span><span><?php echo wp_kses_post( $cart->get_cart_subtotal() ); ?></span></div>
        <?php endif; ?>
        <?php if ( $show( 'count' ) ) : ?>
            <div class="pc-count"><?php echo esc_html( $cart->get_cart_contents_count() . ' ' . $labels['count'] ); ?></div>
        <?php endif; ?>
        <?php if ( 'bottom' !== $settings['placement'] ) { $checkout(); } ?>
        <form class="pc-list" method="post" action="<?php echo esc_url( wc_get_cart_url() ); ?>">
            <?php foreach ( $cart->get_cart() as $key => $line ) :
                $product = apply_filters( 'woocommerce_cart_item_product', $line['data'], $line, $key );
                if ( ! $product || ! $product->exists() || ! apply_filters( 'woocommerce_cart_item_visible', true, $line, $key ) ) { continue; }
                $name = $product->get_name();
                $qty = $line['quantity'];
                $max = $product->get_max_purchase_quantity();
                ?>
                <div class="pc-item">
                    <?php if ( $show( 'image' ) ) : ?>
                        <div class="pc-image"><?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_thumbnail', $product->get_image( 'woocommerce_thumbnail' ), $line, $key ) ); ?></div>
                    <?php endif; ?>
                    <a class="pc-action pc-remove" href="<?php echo esc_url( wc_get_cart_remove_url( $key ) ); ?>" aria-label="<?php echo esc_attr( $labels['remove'] . ' ' . $name ); ?>"><?php $this->button( 'remove', $settings, '', '×' ); ?></a>
                    <?php $title = $product->is_visible() ? '<a href="' . esc_url( $product->get_permalink( $line ) ) . '">' . esc_html( $name ) . '</a>' : esc_html( $name ); ?>
                    <div class="pc-name"><?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $title, $line, $key ) ); ?></div>
                    <?php echo wp_kses_post( wc_get_formatted_cart_item_data( $line ) ); ?>
                    <?php if ( $show( 'save' ) ) : ?>
                        <div class="pc-save"><?php do_action( 'woocommerce_after_cart_item_name', $line, $key ); ?></div>
                    <?php endif; ?>
                    <div class="pc-row pc-line">
                        <div class="pc-quantity">
                            <?php foreach ( array( 'minus' => '−', 'input' => '', 'plus' => '+' ) as $action => $symbol ) : ?>
                                <?php if ( 'input' === $action ) : ?>
                                    <input type="number" class="pc-qty" name="cart[<?php echo esc_attr( $key ); ?>][qty]" min="1" step="1" <?php if ( $max > 0 ) { echo 'max="' . esc_attr( $max ) . '"'; } ?> value="<?php echo esc_attr( $qty ); ?>" aria-label="<?php echo esc_attr( posu_t( 'Cantidad de ', 'Quantity of ' ) . $name ); ?>" <?php wp_readonly( $product->is_sold_individually() ); ?>>
                                <?php elseif ( ! $product->is_sold_individually() ) : ?>
                                    <button type="button" class="pc-action pc-<?php echo esc_attr( $action ); ?>" aria-label="<?php echo esc_attr( $labels[ $action ] . ' ' . $name ); ?>"><?php $this->button( $action, $settings, '', $symbol ); ?></button>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <span class="pc-price"><?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_subtotal', $cart->get_product_subtotal( $product, $qty ), $line, $key ) ); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
            <input type="hidden" name="update_cart" value="1">
            <posu-cart-limit aria-hidden="true"></posu-cart-limit>
            <input type="hidden" name="woocommerce-cart-nonce" value="<?php echo esc_attr( wp_create_nonce( 'woocommerce-cart' ) ); ?>">
        </form>
        <?php if ( $show( 'coupon' ) && wc_coupons_enabled() ) : ?>
            <form class="pc-coupon-form" method="post" action="<?php echo esc_url( wc_get_cart_url() ); ?>">
                <input type="text" name="coupon_code" class="pc-coupon" aria-label="<?php echo esc_attr( $labels['coupon'] ); ?>" placeholder="<?php echo esc_attr( $labels['coupon'] ); ?>" required>
                <button class="pc-action pc-apply" type="submit" name="apply_coupon" value="1"><?php $this->button( 'apply', $settings, $labels['apply'] ); ?></button>
                <input type="hidden" name="woocommerce-cart-nonce" value="<?php echo esc_attr( wp_create_nonce( 'woocommerce-cart' ) ); ?>">
            </form>
        <?php endif; ?>
        <?php foreach ( $cart->get_coupons() as $code => $coupon ) :
            $auto = (string) $code === apply_filters( 'posu_store_auto_coupon', '' );
            $caption = trim( (string) ( $settings['text_discount'] ?? '' ) );
            if ( '' === $caption ) { $caption = $auto ? posu_t( 'Cupón {codigo}', 'Coupon {codigo}' ) : '{codigo}'; }
            $discount = $cart->get_coupon_discount_amount( $code, ! $cart->display_prices_including_tax() );
            ?>
            <div class="pc-row pc-discount">
                <span><?php echo esc_html( str_replace( '{codigo}', (string) $code, $caption ) ); ?></span>
                <span class="pc-discount-value"><?php echo $coupon->get_free_shipping() && ! $discount ? esc_html( $labels['free_shipping'] ) : '−' . wp_kses_post( wc_price( $discount ) ); ?></span>
                <?php if ( ! $auto ) : ?>
                <a class="pc-clear" data-coupon="<?php echo esc_attr( $code ); ?>" href="<?php echo esc_url( add_query_arg( 'remove_coupon', $code, wc_get_cart_url() ) ); ?>" aria-label="<?php echo esc_attr( posu_t( 'Quitar cupón', 'Remove coupon' ) . ' ' . $code ); ?>">×</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <?php if ( $show( 'shipping' ) && $cart->needs_shipping() ) : ?>
            <div class="pc-row pc-shipping">
                <span><?php echo esc_html( $labels['shipping'] ); ?></span>
                <span><?php echo WC()->customer && WC()->customer->has_calculated_shipping() ? wp_kses_post( $cart->get_cart_shipping_total() ) : esc_html( $labels['estimate'] ); ?></span>
            </div>
        <?php endif; ?>
        <?php if ( $show( 'total' ) ) : ?>
            <div class="pc-row pc-total"><span><?php echo esc_html( $labels['total'] ); ?></span><span><?php echo wp_kses_post( $cart->get_total() ); ?></span></div>
        <?php endif; ?>
        <?php if ( 'bottom' === $settings['placement'] ) { $checkout(); } ?>
        <?php if ( $show( 'share' ) && ( has_action( 'wp_ajax_wc_shared_cart_create' ) || has_action( 'wp_ajax_nopriv_wc_shared_cart_create' ) ) ) : ?>
            <button type="button" class="pc-action pc-share"><?php $this->button( 'share', $settings, $labels['share'] ); ?></button>
            <input class="pc-url" readonly hidden aria-label="<?php echo esc_attr( $labels['share'] ); ?>">
            <small role="status" class="pc-message" data-error="<?php echo esc_attr( posu_t( 'No se pudo compartir el carrito.', 'Unable to share cart.' ) ); ?>" data-copied="<?php echo esc_attr( posu_t( 'Enlace copiado', 'Link copied' ) ); ?>"></small>
        <?php endif; ?>
    <?php endif; ?>
</div>
