<?php
/** Optional Elementor cart and per-template iframe permissions. */
defined( 'ABSPATH' ) || exit;

if ( defined( 'PuroOmega\EmbeddedStore\PARENT_ORIGINS' ) && \PuroOmega\EmbeddedStore\PARENT_ORIGINS ) {
    require_once __DIR__ . '/embedded-store/coupons.php';
}

function posu_store_coupon_id( $code ) {
    $id = function_exists( 'wc_get_coupon_id_by_code' ) ? wc_get_coupon_id_by_code( $code ) : 0;
    return $id && 'publish' === get_post_status( $id ) ? (int) $id : 0;
}

function posu_store_parse_rules( $rows, &$error ) {
    $error = '';
    $result = array( 'rules' => array(), 'access' => array() );
    if ( ! is_array( $rows ) ) {
        $error = posu_t( 'Configuración de tiendas no válida.', 'Invalid store settings.' );
        return $result;
    }
    $seen = array();
    foreach ( array_values( $rows ) as $index => $row ) {
        $template = is_string( $row['template'] ?? null ) ? trim( $row['template'] ) : '';
        $origin = is_string( $row['origins'] ?? null ) ? strtolower( trim( $row['origins'] ) ) : '';
        $code = is_string( $row['coupon'] ?? null ) ? trim( $row['coupon'] ) : '';
        if ( '' === $template && '' === $origin && '' === $code ) { continue; }
        $prefix = sprintf( posu_t( 'Tienda %d. ', 'Store %d. ' ), $index + 1 );
        if ( preg_match( '~^\[elementor-template\s+id\s*=\s*(["\']?)([1-9][0-9]*)\1\s*/?\]$~D', $template, $match ) ) {
            $template = $match[2];
        }
        $id = (int) $template;
        $post = $id > 0 && (string) $id === $template ? get_post( $id ) : null;
        if ( ! $post || 'elementor_library' !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password ) {
            $error = $prefix . posu_t( 'Indica el ID o shortcode de una plantilla de Elementor publicada y sin contraseña.', 'Enter the ID or shortcode of a published, unprotected Elementor template.' );
            break;
        }
        if ( ! preg_match( '~^https://([a-z0-9.-]+)(?::([1-9][0-9]{0,4}))?/?$~D', $origin, $parts )
            || ! filter_var( $parts[1], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME )
            || (int) ( $parts[2] ?? 443 ) > 65535 ) {
            $error = $prefix . posu_t( 'Indica una sola URL HTTPS por fila, sin rutas ni comodines.', 'Enter one HTTPS URL per row, without paths or wildcards.' );
            break;
        }
        $port = (int) ( $parts[2] ?? 443 );
        $origin = 'https://' . $parts[1] . ( 443 === $port ? '' : ':' . $port );
        if ( isset( $seen[ $origin ] ) ) {
            $error = $prefix . sprintf( posu_t( 'Esta URL ya figura en la fila %d.', 'This URL is already listed in row %d.' ), $seen[ $origin ] );
            break;
        }
        $seen[ $origin ] = $index + 1;
        $result['access'][ $id ][] = $origin;
        if ( strlen( implode( ' ', $result['access'][ $id ] ) ) > 3000 ) {
            $error = $prefix . posu_t( 'Máximo 3000 caracteres de URL por plantilla.', 'Maximum 3000 URL characters per template.' );
            break;
        }
        if ( '' !== $code ) {
            $code = function_exists( 'wc_format_coupon_code' ) ? wc_format_coupon_code( sanitize_text_field( $code ) ) : '';
            if ( '' === $code || ! posu_store_coupon_id( $code ) ) {
                $error = $prefix . posu_t( 'Indica un cupón publicado de WooCommerce o deja el campo vacío.', 'Enter a published WooCommerce coupon or leave the field blank.' );
                break;
            }
        }
        $result['rules'][] = array( 'template' => '[elementor-template id="' . $id . '"]', 'origins' => $origin, 'coupon' => $code );
    }
    return $result;
}

function posu_store_rules_error( $input ) {
    if ( empty( $input['features']['woocommerce_embedded_store'] ) ) { return ''; }
    posu_store_parse_rules( $input['embedded_store']['rules'] ?? array(), $error );
    return $error;
}

function posu_store_settings( $input, $enabled ) {
    $saved = get_option( 'posu_settings', array() )['embedded_store'] ?? array();
    $managed = $enabled || ! empty( $saved['managed'] );
    $rows = $input['rules'] ?? ( isset( $input['present'] ) ? array() : null );
    $result = posu_store_parse_rules( $rows, $error );
    if ( $error ) {
        // Keep the last authorized mapping intact on unrelated saves or validation errors.
        $result = array( 'rules' => $saved['rules'] ?? array(), 'access' => $saved['access'] ?? array() );
    }
    return array( 'managed' => (int) $managed, 'present' => 1 ) + $result;
}

function posu_store_admin( $settings ) {
    $rules = array();
    // Older versions saved several origins per template. Split only stored values.
    foreach ( $settings['rules'] as $rule ) {
        foreach ( preg_split( '/[\r\n,]+/', $rule['origins'], -1, PREG_SPLIT_NO_EMPTY ) as $origin ) {
            $rules[] = array( 'template' => $rule['template'], 'origins' => trim( $origin ), 'coupon' => $rule['coupon'] ?? '' );
        }
    }
    // Read the existing MU integration before taking over its allowlist.
    $bridge = WPMU_PLUGIN_DIR . '/embedded-store/includes/security.php';
    if ( is_readable( $bridge ) ) { require_once $bridge; }
    if ( ! $settings['managed'] && ! $rules && defined( 'PuroOmega\EmbeddedStore\STORE_ACCESS' ) ) {
        foreach ( \PuroOmega\EmbeddedStore\STORE_ACCESS as $id => $origins ) {
            foreach ( $origins as $origin ) {
                $rules[] = array( 'template' => '[elementor-template id="' . (int) $id . '"]', 'origins' => $origin );
            }
        }
    }
    if ( ! $rules ) { $rules[] = array( 'template' => '', 'origins' => '' ); }
    ?>
    <div class="posu-field-row posu-field-full" data-posu-stores data-base="<?php echo esc_url( home_url( '/embed/' ) ); ?>">
        <input type="hidden" name="posu_settings[embedded_store][present]" value="1">
        <p><?php echo esc_html( posu_t( 'Añade «Carrito de tienda embebida» en Elementor. En cada fila escribe el shortcode o ID de la plantilla y una URL HTTPS sin rutas ni comodines. Puedes repetir la plantilla. Cada URL debe ser única.', 'Add “Embedded store cart” in Elementor. Enter a template shortcode or ID and one HTTPS URL per row, without paths or wildcards. Templates can repeat. Each URL must be unique.' ) ); ?></p>
        <p><?php echo esc_html( posu_t( 'Al activar y guardar, esta lista sustituye los permisos anteriores. Una lista vacía o desactivar el módulo después de activarlo bloquea las tiendas.', 'Enabling and saving replaces the previous permissions. An empty list or disabling the module after activation blocks the stores.' ) ); ?></p>
        <?php if ( ! defined( 'PuroOmega\EmbeddedStore\STORE_ACCESS' ) ) : ?>
            <p class="notice notice-warning inline"><?php echo esc_html( posu_t( 'Falta la integración Embedded Store del hosting. Las autorizaciones aún no se aplican.', 'The hosting integration for Embedded Store is missing. Permissions are not yet enforced.' ) ); ?></p>
        <?php endif; ?>
        <p><?php echo esc_html( posu_t( 'El cupón es opcional. WooCommerce lo aplica cuando el carrito cumple sus condiciones.', 'The coupon is optional. WooCommerce applies it when the cart meets its conditions.' ) ); ?></p>
        <div data-store-list>
        <?php foreach ( $rules as $i => $rule ) : ?>
            <fieldset data-store-row>
                <label><?php echo esc_html( posu_t( 'Plantilla de Elementor', 'Elementor template' ) ); ?>
                    <input type="text" class="large-text" name="posu_settings[embedded_store][rules][<?php echo (int) $i; ?>][template]" data-store-field="template" placeholder='[elementor-template id="123"]' value="<?php echo esc_attr( $rule['template'] ); ?>">
                </label>
                <label><?php echo esc_html( posu_t( 'URL autorizada', 'Allowed URL' ) ); ?>
                    <input type="url" class="large-text" name="posu_settings[embedded_store][rules][<?php echo (int) $i; ?>][origins]" data-store-field="origins" placeholder="https://example.com" value="<?php echo esc_attr( $rule['origins'] ); ?>">
                </label>
                <label><?php echo esc_html( posu_t( 'Cupón', 'Coupon' ) ); ?>
                    <input type="text" class="large-text" name="posu_settings[embedded_store][rules][<?php echo (int) $i; ?>][coupon]" data-store-field="coupon" placeholder="<?php echo esc_attr( posu_t( 'Opcional', 'Optional' ) ); ?>" value="<?php echo esc_attr( $rule['coupon'] ?? '' ); ?>">
                </label>
                <div class="posu-store-actions">
                    <button type="button" class="button" data-store-copy data-copied="<?php echo esc_attr( posu_t( 'Copiado', 'Copied' ) ); ?>" title="<?php echo esc_attr( posu_t( 'Copiar iframe adaptable', 'Copy responsive iframe' ) ); ?>">
                        <span class="dashicons dashicons-admin-page" aria-hidden="true"></span>
                        <span class="screen-reader-text" aria-live="polite"><?php echo esc_html( posu_t( 'Copiar iframe adaptable', 'Copy responsive iframe' ) ); ?></span>
                    </button>
                    <button type="button" class="button" data-store-remove title="<?php echo esc_attr( posu_t( 'Quitar autorización', 'Remove authorization' ) ); ?>">
                        <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                        <span class="screen-reader-text"><?php echo esc_html( posu_t( 'Quitar autorización', 'Remove authorization' ) ); ?></span>
                    </button>
                </div>
                <textarea class="large-text code" aria-label="iframe" rows="4" readonly hidden data-store-snippet></textarea>
            </fieldset>
        <?php endforeach; ?>
        </div>
        <button type="button" class="button" data-store-add><?php echo esc_html( posu_t( 'Añadir autorización', 'Add authorization' ) ); ?></button>
    </div>
    <?php
}

function posu_store_assets() {
    $dir = plugin_dir_path( POSU_FUNCTIONS_FILE ) . 'assets/embedded-store/';
    $url = plugin_dir_url( POSU_FUNCTIONS_FILE ) . 'assets/embedded-store/';
    wp_register_style( 'posu-embedded-cart', $url . 'cart.css', array(), filemtime( $dir . 'cart.css' ) );
    wp_register_script( 'posu-embedded-cart', $url . 'cart.js', array(), filemtime( $dir . 'cart.js' ), true );
}

add_action( 'elementor/widgets/register', static function ( $manager ) {
    if ( ! class_exists( 'WooCommerce' ) || ! posu_feature_enabled( 'woocommerce_embedded_store' ) ) { return; }
    posu_store_assets();
    require_once __DIR__ . '/embedded-store/widget.php';
    $manager->register( new POSU_Embedded_Cart_Widget() );
} );
