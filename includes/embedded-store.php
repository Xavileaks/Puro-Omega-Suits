<?php
/** Optional Elementor cart and per-template iframe permissions. */
defined( 'ABSPATH' ) || exit;

function posu_store_parse_rules( $rows, &$error ) {
    $error = '';
    $result = array( 'rules' => array(), 'access' => array() );
    if ( ! is_array( $rows ) ) {
        $error = posu_t( 'Configuración de tiendas no válida.', 'Invalid store settings.' );
        return $result;
    }
    foreach ( array_values( $rows ) as $index => $row ) {
        $template = is_string( $row['template'] ?? null ) ? trim( $row['template'] ) : '';
        $urls = is_string( $row['origins'] ?? null ) ? trim( $row['origins'] ) : '';
        if ( '' === $template && '' === $urls ) { continue; }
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
        if ( isset( $result['access'][ $id ] ) ) {
            $error = $prefix . posu_t( 'Agrupa las URL de la misma plantilla en una única fila.', 'Group all sites for this template in one row.' );
            break;
        }
        $origins = array();
        foreach ( preg_split( '/[\r\n,]+/', $urls ) as $line ) {
            $origin = strtolower( trim( $line ) );
            if ( '' === $origin ) { continue; }
            if ( ! preg_match( '~^https://([a-z0-9.-]+)(?::([1-9][0-9]{0,4}))?/?$~D', $origin, $parts )
                || ! filter_var( $parts[1], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME )
                || (int) ( $parts[2] ?? 443 ) > 65535 ) {
                $error = $prefix . posu_t( 'Usa orígenes HTTPS exactos, sin rutas ni comodines.', 'Use exact HTTPS origins without paths or wildcards.' );
                break 2;
            }
            $port = (int) ( $parts[2] ?? 443 );
            $origins[] = 'https://' . $parts[1] . ( 443 === $port ? '' : ':' . $port );
        }
        $origins = array_values( array_unique( $origins ) );
        if ( ! $origins || strlen( implode( ' ', $origins ) ) > 3000 ) {
            $error = $prefix . posu_t( 'Indica al menos una URL. Máximo 3000 caracteres por lista.', 'Provide at least one URL. Maximum 3000 characters per list.' );
            break;
        }
        $result['access'][ $id ] = $origins;
        $result['rules'][] = array( 'template' => '[elementor-template id="' . $id . '"]', 'origins' => implode( "\n", $origins ) );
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
    $rows = $input['rules'] ?? ( isset( $input['present'] ) ? array() : ( $saved['rules'] ?? array() ) );
    $result = posu_store_parse_rules( $rows, $error );
    if ( $error ) {
        $result = posu_store_parse_rules( $saved['rules'] ?? array(), $error );
        if ( $error ) { $result = array( 'rules' => array(), 'access' => array() ); }
    }
    return array( 'managed' => (int) $managed, 'present' => 1 ) + $result;
}

function posu_store_admin( $settings ) {
    $rules = $settings['rules'];
    // Read the existing MU integration before taking over its allowlist.
    $bridge = WPMU_PLUGIN_DIR . '/embedded-store/includes/security.php';
    if ( is_readable( $bridge ) ) { require_once $bridge; }
    if ( ! $settings['managed'] && ! $rules && defined( 'PuroOmega\EmbeddedStore\STORE_ACCESS' ) ) {
        foreach ( \PuroOmega\EmbeddedStore\STORE_ACCESS as $id => $origins ) {
            $rules[] = array( 'template' => '[elementor-template id="' . (int) $id . '"]', 'origins' => implode( "\n", $origins ) );
        }
    }
    if ( ! $rules ) { $rules[] = array( 'template' => '', 'origins' => '' ); }
    ?>
    <div class="posu-field-row posu-field-full" data-posu-stores data-base="<?php echo esc_url( home_url( '/embed/' ) ); ?>">
        <input type="hidden" name="posu_settings[embedded_store][present]" value="1">
        <p><?php echo esc_html( posu_t( 'En Elementor, añade «Carrito de tienda embebida» desde la categoría de la suite. Pega el shortcode o el ID de cada plantilla publicada y sus sitios HTTPS, uno por línea. Se autoriza el dominio exacto, sin rutas ni comodines.', 'Add “Embedded store cart” from the suite category in Elementor. Enter each published template shortcode or ID and one HTTPS site per line. Only exact origins are allowed, without paths or wildcards.' ) ); ?></p>
        <p><?php echo esc_html( posu_t( 'Al activar y guardar, esta lista sustituye los permisos anteriores. Una lista vacía o desactivar el módulo después de activarlo bloquea las tiendas.', 'Enabling and saving replaces the previous permissions. An empty list or disabling the module after activation blocks the stores.' ) ); ?></p>
        <?php if ( ! defined( 'PuroOmega\EmbeddedStore\STORE_ACCESS' ) ) : ?>
            <p class="notice notice-warning inline"><?php echo esc_html( posu_t( 'Falta la integración Embedded Store del hosting. Las autorizaciones aún no se aplican.', 'The hosting integration for Embedded Store is missing. Permissions are not yet enforced.' ) ); ?></p>
        <?php endif; ?>
        <div data-store-list>
        <?php foreach ( $rules as $i => $rule ) : ?>
            <fieldset data-store-row>
                <label><?php echo esc_html( posu_t( 'Plantilla de Elementor', 'Elementor template' ) ); ?>
                    <input type="text" class="large-text" name="posu_settings[embedded_store][rules][<?php echo (int) $i; ?>][template]" data-store-field="template" placeholder='[elementor-template id="123"]' value="<?php echo esc_attr( $rule['template'] ); ?>">
                </label>
                <label><?php echo esc_html( posu_t( 'URL autorizadas', 'Allowed URLs' ) ); ?>
                    <textarea class="large-text" rows="1" name="posu_settings[embedded_store][rules][<?php echo (int) $i; ?>][origins]" data-store-field="origins" placeholder="https://example.com"><?php echo esc_textarea( $rule['origins'] ); ?></textarea>
                </label>
                <div class="posu-store-actions">
                    <button type="button" class="button" data-store-copy data-copied="<?php echo esc_attr( posu_t( 'Copiado', 'Copied' ) ); ?>" title="<?php echo esc_attr( posu_t( 'Copiar iframe adaptable', 'Copy responsive iframe' ) ); ?>">
                        <span class="dashicons dashicons-admin-page" aria-hidden="true"></span>
                        <span class="screen-reader-text" aria-live="polite"><?php echo esc_html( posu_t( 'Copiar iframe adaptable', 'Copy responsive iframe' ) ); ?></span>
                    </button>
                    <button type="button" class="button" data-store-remove title="<?php echo esc_attr( posu_t( 'Quitar plantilla', 'Remove template' ) ); ?>">
                        <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                        <span class="screen-reader-text"><?php echo esc_html( posu_t( 'Quitar plantilla', 'Remove template' ) ); ?></span>
                    </button>
                </div>
                <textarea class="large-text code" aria-label="iframe" rows="4" readonly hidden data-store-snippet></textarea>
            </fieldset>
        <?php endforeach; ?>
        </div>
        <button type="button" class="button" data-store-add><?php echo esc_html( posu_t( 'Añadir plantilla', 'Add template' ) ); ?></button>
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
