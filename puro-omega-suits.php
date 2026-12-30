<?php
/*
Plugin Name: Puro Omega Suits
Plugin URI: https://puroomega.com/
Description: Modular WordPress features and global assets.
Version: 1.2.110
Author: Puro Omega
Author URI: https://puroomega.com/
Update URI: https://github.com/Xavileaks/Puro-Omega-Suits
Text Domain: puro-omega-suits
*/

// SECURITY CHECK

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'POSU_FUNCTIONS_VERSION', get_file_data( __FILE__, array( 'version' => 'Version' ) )['version'] );
define( 'POSU_FUNCTIONS_FILE', __FILE__ );

require_once plugin_dir_path( __FILE__ ) . 'includes/elementor-form-security.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/global-styles.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/admin-settings.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/checkout-fields.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/github-updater.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/elementor-form-messages.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/back-to-top.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/whatsapp-button.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/variation-swatches.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/webp-compress.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/wishlist.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/quantity-buttons.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/elementor-widgets.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/embedded-store.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/elementor-table.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/product-savings.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/product-price.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/smart-filter.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/comments-control.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/duplicate-page.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/orders-menu.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/elementor-date.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/elementor-email-styles.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/appointments.php';

register_activation_hook( POSU_FUNCTIONS_FILE, 'posu_activate_plugin' );

add_filter( 'all_plugins', 'posu_localize_plugin_metadata' );
function posu_localize_plugin_metadata( $plugins ) {
    $plugin_file = plugin_basename( POSU_FUNCTIONS_FILE );

    if ( isset( $plugins[ $plugin_file ] ) ) {
        $plugins[ $plugin_file ]['Description'] = posu_t(
            'Funciones modulares y recursos globales para WordPress.',
            'Modular WordPress features and global assets.'
        );
    }

    return $plugins;
}


// AÑADIR ENLACE "AJUSTES" EN LA LISTA DE PLUGINS

add_filter(
    'plugin_action_links_' . plugin_basename(__FILE__),
    'puro_omega_suits_add_settings_link'
);

function puro_omega_suits_add_settings_link($links) {
    if ( ! current_user_can( 'manage_options' ) ) {
        return $links;
    }

    $url = admin_url( 'options-general.php?page=puro-omega-suits' );

    $settings_link = '<a href="' . esc_url($url) . '">' . esc_html( posu_t( 'Ajustes', 'Setting' ) ) . '</a>';

    // Lo ponemos al principio, antes de "Deactivate"
    array_unshift($links, $settings_link);

    return $links;
}




// LLAMADO A CSS

if ( posu_feature_enabled( 'assets_styles' ) ) {
    add_action( 'wp_enqueue_scripts', 'puro_omega_suits_enqueue_styles', 20 );
}


// ACTIVAR EDITOR CLÁSICO DE WORDPRESS

if ( posu_feature_enabled( 'classic_editor' ) ) {
    add_filter('use_block_editor_for_post', '__return_false', 10);
    add_filter('use_block_editor_for_post_type', '__return_false', 10);
    add_filter('wp_use_widgets_block_editor', '__return_false');
}


// DESACTIVAR WP VERSION

if ( posu_feature_enabled( 'hide_wp_version' ) ) {
    add_action( 'init', function() {
        remove_action( 'wp_head', 'wp_generator' );
    } );
}


// ESTILO LOGIN WORDPRESS

function posu_login_logo() { 
$posu_settings = posu_get_settings();
$primary_color = sanitize_hex_color( $posu_settings['login']['primary_color'] );
$button_text_color = sanitize_hex_color( $posu_settings['login']['button_text_color'] );
$logo_url = $posu_settings['login']['logo_url'];
$logo_width = $posu_settings['login']['logo_width'];
?>
<style type="text/css">
:root {
  --color-principal: <?php echo esc_html( $primary_color ?: '#2271B1' ); ?>;
  --color-texto-boton: <?php echo esc_html( $button_text_color ?: '#FFFFFF' ); ?>;
}
#login {
    width: 340px !important;
    display: grid;
    place-content: center !important;
    padding: 40px 0px !important;
}
body.login div#login h1 a {
	background-image: <?php echo $logo_url ? 'url("' . esc_url( $logo_url ) . '")' : 'none'; ?>;
	z-index: 999;
	padding-bottom: 40px;
    margin-bottom: 10px;
    background-size: contain;
    background-position: center bottom;
    width: <?php echo absint( $logo_width ); ?>px;
    height: auto;
    pointer-events: none;
    font-size: inherit;
}
body.login {
    background: #FFFFFF;
    min-height: 100vh;
    place-content: center !important;
}
#loginform {
	padding: 36px 34px !important;
	border-radius: 5px !important;
	box-shadow: 1px 1px 13px -2px rgba(0, 0, 0, 0.3) !important;
}
.wp-core-ui .button-primary {
	border-radius: 100px !important;
	background: var(--color-principal) !important;
	border-color: var(--color-principal) !important;
	color: var(--color-texto-boton) !important;
}
.wp-core-ui .button-primary.focus, .wp-core-ui .button-primary:focus {
    box-shadow: 0 0 0 1px #fff, 0 0 0 3px #fff !important;
}
a, a:hover {
  color: #222222 !important;
}
.login .button.wp-hide-pw .dashicons {
  color: #222222 !important;
}
.login .button.wp-hide-pw:focus {
    border-color: #3582c400 !important;
    box-shadow: 0 0 0 1px #3582c400 !important;
}
input[type="checkbox"]:focus,
input[type="password"]:focus,
input[type="text"]:focus {
  border-color: var(--color-principal) !important;
  box-shadow: 0 0 0 1px var(--color-principal) !important;
}
input[type="text"],
input[type="password"] {
  border-radius: 100px !important;
  padding: 0 15px !important;
  font-size: 18px !important;
}
input[type=checkbox]:checked::before {
	content: url(<?php echo esc_url( plugin_dir_url( __FILE__ ) . 'assets/images/checkbox.svg' ); ?>) !important;
}
.language-switcher, .privacy-policy-link {
    display: none;
}
</style>
<?php 
} 
if ( posu_feature_enabled( 'login_customization' ) ) {
    add_action( 'login_enqueue_scripts', 'posu_login_logo' );
}


// ELIMINAR BARRA ADMINISTRACION PARA NO ADMIN

if ( posu_feature_enabled( 'hide_admin_bar' ) ) {
    add_action('after_setup_theme', 'posu_remove_admin_bar');
}
function posu_remove_admin_bar() {
if (!current_user_can('administrator') && !is_admin()) {
show_admin_bar(false);
}
}


// BARRA SUPERIOR

if ( posu_feature_enabled( 'admin_bar_style' ) ) {
    add_action('admin_enqueue_scripts','posu_adminbar_font_12_and_align', 30);
    add_action('wp_enqueue_scripts','posu_adminbar_font_12_and_align', 30);
}
function posu_adminbar_font_12_and_align() {
    if ( ! posu_feature_enabled( 'admin_bar_style' ) || ! is_user_logged_in() || ! is_admin_bar_showing() ) return;
    $relative = 'assets/admin-bar/compact.css';
    wp_enqueue_style( 'posu-compact-admin-bar', plugin_dir_url( POSU_FUNCTIONS_FILE ) . $relative, array( 'admin-bar' ), filemtime( plugin_dir_path( POSU_FUNCTIONS_FILE ) . $relative ) );
}


// MARCA DEL ADMINISTRADOR

if ( posu_feature_enabled( 'admin_branding' ) ) {
    add_action( 'admin_bar_menu', 'posu_remove_wordpress_admin_logo', 999 );
    add_filter( 'admin_footer_text', 'posu_custom_admin_footer_text', 20 );
}

function posu_remove_wordpress_admin_logo( $wp_admin_bar ) {
    $wp_admin_bar->remove_node( 'wp-logo' );
}

function posu_custom_admin_footer_text( $default_text ) {
    $settings = posu_get_settings();
    $html     = $settings['admin_branding']['footer_html'];

    if ( '' === $html ) {
        return '';
    }

    return wp_kses(
        $html,
        array(
            'a' => array(
                'href'   => true,
                'target' => true,
                'rel'    => true,
            ),
        )
    );
}


// MASCARA DE TELEFONO PARA ELEMENTOR FORM

if ( posu_feature_enabled( 'elementor_phone_mask' ) ) {
    add_action( 'wp_enqueue_scripts', 'posu_enqueue_international_phone_assets', 30 );
}

function posu_enqueue_international_phone_assets() {
    $settings = posu_get_settings();

    if ( 'international' !== $settings['phone']['mode'] ) {
        return;
    }

    $vendor_url  = plugin_dir_url( __FILE__ ) . 'assets/vendor/intl-tel-input/';
    $vendor_path = plugin_dir_path( __FILE__ ) . 'assets/vendor/intl-tel-input/';

    wp_enqueue_style(
        'posu-intl-tel-input',
        $vendor_url . 'css/intlTelInput.min.css',
        array(),
        '29.1.2'
    );
    wp_enqueue_style(
        'posu-phone-field',
        $vendor_url . 'puro-omega-phone.css',
        array( 'posu-intl-tel-input' ),
        filemtime( $vendor_path . 'puro-omega-phone.css' )
    );
    wp_enqueue_script(
        'posu-intl-tel-input',
        $vendor_url . 'js/intlTelInputWithUtils.min.js',
        array(),
        filemtime( $vendor_path . 'js/intlTelInputWithUtils.min.js' ),
        true
    );
    wp_enqueue_script(
        'posu-phone-field',
        plugin_dir_url( __FILE__ ) . 'assets/js/phone-field.js',
        array( 'posu-intl-tel-input' ),
        filemtime( plugin_dir_path( __FILE__ ) . 'assets/js/phone-field.js' ),
        true
    );
    wp_localize_script(
        'posu-phone-field',
        'posuPhoneSettings',
        array(
            'allowedCountries' => $settings['phone']['allowed_countries'],
            'primaryCountries' => $settings['phone']['primary_countries'],
            'language'         => $settings['phone']['language'],
        )
    );
}

add_action('wp_footer',function(){
if ( ! posu_feature_enabled( 'elementor_phone_mask' ) ) return;
$posu_phone_settings = posu_get_settings();
if ( 'area_code' !== $posu_phone_settings['phone']['mode'] ) return;
?>
<script>
jQuery(function($){
    function getDigits(v){
        return v.replace(/\D/g,'');
    }
    function formatUSPhone(d){
        if(!d.length){return '';}
        if(d.length>6){return '('+d.slice(0,3)+')'+d.slice(3,6)+'-'+d.slice(6);}
        if(d.length>3){return '('+d.slice(0,3)+')'+d.slice(3);}
        return '('+d;
    }
    function cleanPhoneConstraints(scope){
        $(scope).find('form.elementor-form input[type="tel"],form.elementor-form .elementor-field-group-phone input').each(function(){
            this.removeAttribute('pattern');
            this.removeAttribute('minlength');
            this.removeAttribute('maxlength');
        });
    }
    function setInvalid(f){
        f.css('border-color','red');
    }
    function setValid(f){
        f.css('border-color','');
    }
    function toggleSubmitState(f,isValid){
        var form=f.closest('form');
        var submit=form.find('button.elementor-button[type="submit"]');
        f.attr('data-posu-phone-valid',isValid?'1':'0');
        var invalid=form.find('[data-posu-phone-valid="0"],[data-posu-message-valid="0"]').length>0;
        submit.prop('disabled',invalid)
            .toggleClass('xl-submit-disabled',invalid)
            .toggleClass('posu-submit-disabled',invalid);
    }
    cleanPhoneConstraints(document);
    $(document).on('focus','form.elementor-form input[type="tel"],form.elementor-form .elementor-field-group-phone input',function(){
        cleanPhoneConstraints($(this).closest('form.elementor-form'));
    });
    $(document).on('input','form.elementor-form input[type="tel"],form.elementor-form .elementor-field-group-phone input',function(){
        var f=$(this),d=getDigits(f.val()).slice(0,10);
        f.val(formatUSPhone(d));
        if(d.length===0){
            setValid(f);
            toggleSubmitState(f,true);
            return;
        }
        if(d.length<9){
            setInvalid(f);
            toggleSubmitState(f,false);
        }else{
            setValid(f);
            toggleSubmitState(f,true);
        }
    });
});
</script>
<style>
button.elementor-button.xl-submit-disabled{
    opacity:.5 !important;
    cursor:not-allowed !important;
    pointer-events:none !important;
}
</style>
<?php });


// MASCARA DE CORREO PARA ELEMENTOR FORM

add_action('wp_footer', function() {
if ( ! posu_feature_enabled( 'elementor_email_mask' ) ) return;
?>
<script>
jQuery(function($){
    $(document).on('input','form.elementor-form input[type="email"], form.elementor-form .elementor-field-group-email input', function(){
        let v = $(this).val();
        v = v.replace(/\s+/g,'');
        v = v.replace(/[^a-zA-Z0-9@._-]/g,'');
        const parts = v.split('@');
        if(parts.length > 2){ v = parts[0] + '@' + parts.slice(1).join(''); }
        if(v.endsWith('@')){ v = v.slice(0,-1) + '@'; }
        $(this).val(v);
    });
});
</script>
<?php });


// MASCARA DE MENSAJE PARA ELEMENTOR FORM
require_once plugin_dir_path( __FILE__ ) . 'includes/elementor-message-validation.php';


// WOOCOMMERCE: CAMBIAR A LA PRIMERA IMAGEN DE LA GALERÍA EN LOS LISTADOS

add_filter( 'wp_get_attachment_image_attributes', 'posu_add_product_loop_hover_image_attributes', 20, 3 );
function posu_add_product_loop_hover_image_attributes( $attr, $attachment, $size ) {
    if (
        ! posu_feature_enabled( 'woocommerce_product_hover_image' ) ||
        ! function_exists( 'wc_get_product' )
    ) {
        return $attr;
    }

    global $product;

    $loop_product = $product instanceof WC_Product ? $product : null;

    if ( ! $loop_product ) {
        $product_id = get_the_ID();

        if ( ! $product_id || 'product' !== get_post_type( $product_id ) ) {
            return $attr;
        }

        $loop_product = wc_get_product( $product_id );
    }

    if ( ! $loop_product instanceof WC_Product || ! isset( $attachment->ID ) ) {
        return $attr;
    }

    $featured_id = (int) $loop_product->get_image_id();

    if ( ! $featured_id || (int) $attachment->ID !== $featured_id ) {
        return $attr;
    }

    $gallery_ids = $loop_product->get_gallery_image_ids();

    if ( empty( $gallery_ids ) ) {
        return $attr;
    }

    $hover_id  = (int) reset( $gallery_ids );
    $hover_src = wp_get_attachment_image_url( $hover_id, $size );

    if ( ! $hover_id || ! $hover_src ) {
        return $attr;
    }

    $attr['data-posu-wc-hover-src'] = esc_url( $hover_src );

    $hover_srcset = wp_get_attachment_image_srcset( $hover_id, $size );

    if ( $hover_srcset ) {
        $attr['data-posu-wc-hover-srcset'] = $hover_srcset;
    }

    return $attr;
}

add_action( 'wp_footer', 'posu_render_product_loop_hover_image', 99 );
function posu_render_product_loop_hover_image() {
    if ( is_admin() || ! posu_feature_enabled( 'woocommerce_product_hover_image' ) ) {
        return;
    }

    $settings     = posu_get_settings();
    $fade_seconds = isset( $settings['woocommerce']['product_hover_fade_seconds'] )
        ? (float) $settings['woocommerce']['product_hover_fade_seconds']
        : 0.4;
    $fade_ms      = (int) round( max( 0, min( 5, $fade_seconds ) ) * 1000 );
    ?>
    <style id="posu-woocommerce-product-hover-image">
    img.posu-wc-product-hover-base {
        opacity: 1 !important;
        transition-property: opacity !important;
        transition-timing-function: ease-in-out !important;
        transition-delay: 0ms !important;
    }

    img.posu-wc-product-hover-layer {
        display: block !important;
        position: absolute !important;
        z-index: 2 !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        pointer-events: none !important;
        opacity: 0 !important;
        transition-property: opacity !important;
        transition-duration: <?php echo (int) $fade_ms; ?>ms !important;
        transition-timing-function: ease-in-out !important;
        transition-delay: 0ms !important;
    }

    @media (prefers-reduced-motion: reduce) {
        img.posu-wc-product-hover-layer {
            transition-duration: 0ms !important;
        }
    }
    </style>
    <script id="posu-woocommerce-product-hover-image-script">
    (() => {
        'use strict';

        const selector = 'img[data-posu-wc-hover-src]';
        const fadeDuration = window.matchMedia('(prefers-reduced-motion: reduce)').matches
            ? 0
            : <?php echo (int) $fade_ms; ?>;
        const fadeOutDuration = fadeDuration > 0 ? fadeDuration + 100 : 0;
        const states = new WeakMap();

        function isProductLoop(image) {
            return !!image.closest(
                '.elementor-loop-container,' +
                '.e-loop-item,' +
                'ul.products,' +
                '.products,' +
                '.wc-block-product,' +
                '.wc-block-product-template'
            );
        }

        function syncLayer(image, state) {
            const imageRect = image.getBoundingClientRect();
            const hostRect = state.host.getBoundingClientRect();
            const hostStyle = window.getComputedStyle(state.host);
            const imageStyle = window.getComputedStyle(image);
            const borderLeft = parseFloat(hostStyle.borderLeftWidth) || 0;
            const borderTop = parseFloat(hostStyle.borderTopWidth) || 0;

            state.layer.style.setProperty('left', `${imageRect.left - hostRect.left - borderLeft + state.host.scrollLeft}px`, 'important');
            state.layer.style.setProperty('top', `${imageRect.top - hostRect.top - borderTop + state.host.scrollTop}px`, 'important');
            state.layer.style.setProperty('width', `${imageRect.width}px`, 'important');
            state.layer.style.setProperty('height', `${imageRect.height}px`, 'important');
            state.layer.style.setProperty('border-radius', imageStyle.borderRadius, 'important');
            state.layer.style.setProperty('object-fit', imageStyle.objectFit || 'fill', 'important');
            state.layer.style.setProperty('object-position', imageStyle.objectPosition || '50% 50%', 'important');
        }

        function prepareImage(image) {
            if (!isProductLoop(image)) {
                return null;
            }

            let state = states.get(image);

            if (state) {
                syncLayer(image, state);
                return state;
            }

            const picture = image.closest('picture');
            const host = picture && picture.contains(image)
                ? picture.parentElement
                : image.parentElement;

            if (!host) {
                return null;
            }

            if ('static' === window.getComputedStyle(host).position) {
                host.style.setProperty('position', 'relative', 'important');
            }

            const layer = new Image();
            const hoverSrcset = image.dataset.posuWcHoverSrcset || '';

            layer.className = 'posu-wc-product-hover-layer';
            layer.alt = '';
            layer.setAttribute('aria-hidden', 'true');
            layer.decoding = 'async';
            layer.loading = 'eager';

            if (hoverSrcset) {
                layer.srcset = hoverSrcset;
                layer.sizes = image.getAttribute('sizes') || '100vw';
            }

            layer.src = image.dataset.posuWcHoverSrc;
            layer.style.setProperty('opacity', '0', 'important');
            image.classList.add('posu-wc-product-hover-base');
            host.appendChild(layer);

            state = {
                host,
                layer,
                resizeObserver: null,
                active: false
            };

            states.set(image, state);
            syncLayer(image, state);

            if ('ResizeObserver' in window) {
                state.resizeObserver = new ResizeObserver(() => syncLayer(image, state));
                state.resizeObserver.observe(image);
            }

            image.addEventListener('load', () => syncLayer(image, state));
            layer.addEventListener('load', () => {
                syncLayer(image, state);

                if (state.active) {
                    revealHoverImage(image, state);
                }
            });

            return state;
        }

        function revealHoverImage(image, state) {
            if (!state.layer.complete || !state.layer.naturalWidth) {
                return;
            }

            image.style.setProperty('transition-duration', `${fadeOutDuration}ms`, 'important');
            state.layer.style.setProperty('transition-duration', `${fadeDuration}ms`, 'important');
            void state.layer.offsetWidth;
            image.style.setProperty('opacity', '0', 'important');
            state.layer.style.setProperty('opacity', '1', 'important');
        }

        function setHoverState(image, active) {
            const state = prepareImage(image);

            if (!state) {
                return;
            }

            syncLayer(image, state);

            if (state.active === active) {
                return;
            }

            state.active = active;

            if (active) {
                revealHoverImage(image, state);
                return;
            }

            image.style.setProperty('transition-duration', `${fadeDuration}ms`, 'important');
            state.layer.style.setProperty('transition-duration', `${fadeOutDuration}ms`, 'important');
            void state.layer.offsetWidth;
            image.style.setProperty('opacity', '1', 'important');
            state.layer.style.setProperty('opacity', '0', 'important');
        }

        document.addEventListener('mouseover', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }

            const image = event.target.closest(selector);

            if (image) {
                setHoverState(image, true);
            }
        });

        document.addEventListener('mouseout', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }

            const image = event.target.closest(selector);

            if (!image || (event.relatedTarget instanceof Node && image.contains(event.relatedTarget))) {
                return;
            }

            setHoverState(image, false);
        });

        function scanImages(root) {
            if (!(root instanceof Element) && root !== document) {
                return;
            }

            if (root instanceof Element && root.matches(selector)) {
                prepareImage(root);
            }

            root.querySelectorAll(selector).forEach(prepareImage);
        }

        if ('loading' === document.readyState) {
            document.addEventListener('DOMContentLoaded', () => scanImages(document), { once: true });
        } else {
            scanImages(document);
        }

        window.addEventListener('resize', () => scanImages(document), { passive: true });

        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                mutation.addedNodes.forEach((node) => {
                    if (node instanceof Element) {
                        scanImages(node);
                    }
                });
            });
        });

        observer.observe(document.documentElement, {
            childList: true,
            subtree: true
        });
    })();
    </script>
    <?php
}


// WOOCOMMERCE: NOMBRES Y VARIACIONES EN CARRITO, MINI CARRITO Y CHECKOUT

add_action( 'woocommerce_before_mini_cart', 'posu_begin_cart_css_mini_cart_context', 0 );
add_action( 'woocommerce_before_mini_cart_contents', 'posu_begin_cart_css_mini_cart_context', 0 );
function posu_begin_cart_css_mini_cart_context() {
    if ( ! posu_feature_enabled( 'woocommerce_cart_css' ) ) {
        return;
    }

    $depth = isset( $GLOBALS['posu_cart_css_mini_cart_depth'] )
        ? absint( $GLOBALS['posu_cart_css_mini_cart_depth'] )
        : 0;

    $GLOBALS['posu_cart_css_mini_cart_depth'] = $depth + 1;
}

add_action( 'woocommerce_after_mini_cart', 'posu_end_cart_css_mini_cart_context', PHP_INT_MAX );
add_action( 'woocommerce_after_mini_cart_contents', 'posu_end_cart_css_mini_cart_context', PHP_INT_MAX );
function posu_end_cart_css_mini_cart_context() {
    if ( empty( $GLOBALS['posu_cart_css_mini_cart_depth'] ) ) {
        return;
    }

    $depth = absint( $GLOBALS['posu_cart_css_mini_cart_depth'] ) - 1;

    if ( $depth > 0 ) {
        $GLOBALS['posu_cart_css_mini_cart_depth'] = $depth;
        return;
    }

    unset( $GLOBALS['posu_cart_css_mini_cart_depth'] );
}

function posu_is_cart_css_render_context() {
    if (
        ( function_exists( 'is_checkout' ) && is_checkout() ) ||
        ( defined( 'WOOCOMMERCE_CHECKOUT' ) && WOOCOMMERCE_CHECKOUT )
    ) {
        return false;
    }

    if ( function_exists( 'is_cart' ) && is_cart() ) {
        return true;
    }

    if ( ! empty( $GLOBALS['posu_cart_css_mini_cart_depth'] ) ) {
        return true;
    }

    return ! is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() );
}

function posu_use_styled_variation_layout() {
    if (
        posu_feature_enabled( 'woocommerce_checkout_css' ) &&
        function_exists( 'is_checkout' ) &&
        is_checkout()
    ) {
        return true;
    }

    return posu_feature_enabled( 'woocommerce_cart_css' ) && posu_is_cart_css_render_context();
}

add_filter( 'woocommerce_cart_item_name', 'posu_checkout_variation_parent_name', 9000, 3 );
function posu_checkout_variation_parent_name( $name, $cart_item, $cart_item_key ) {
    $product = isset( $cart_item['data'] ) && is_object( $cart_item['data'] )
        ? $cart_item['data']
        : null;

    if (
        ! posu_use_styled_variation_layout() ||
        ! $product ||
        ! is_a( $product, 'WC_Product_Variation' )
    ) {
        return $name;
    }

    $parent_id = is_callable( array( $product, 'get_parent_id' ) )
        ? absint( $product->get_parent_id() )
        : 0;

    if ( ! $parent_id || ! function_exists( 'wc_get_product' ) ) {
        return $name;
    }

    $parent = wc_get_product( $parent_id );

    if ( ! $parent || ! is_callable( array( $parent, 'get_name' ) ) ) {
        return $name;
    }

    $parent_name = $parent->get_name();

    if ( false === stripos( (string) $name, '<a' ) ) {
        return $parent_name;
    }

    $linked_name = preg_replace_callback(
        '/(<a\b[^>]*>).*?(<\/a>)/is',
        function ( $matches ) use ( $parent_name ) {
            return $matches[1] . esc_html( $parent_name ) . $matches[2];
        },
        (string) $name,
        1
    );

    return is_string( $linked_name ) ? $linked_name : $name;
}

add_filter( 'woocommerce_is_attribute_in_product_name', 'posu_show_checkout_variation_attributes', 9999, 3 );
function posu_show_checkout_variation_attributes( $is_in_name, $attribute, $name ) {
    if ( posu_use_styled_variation_layout() ) {
        return false;
    }

    return $is_in_name;
}


// WOOCOMMERCE: MOSTRAR IMÁGENES DE PRODUCTOS EN EL CHECKOUT

add_filter( 'woocommerce_cart_item_name', 'posu_add_checkout_product_thumbnail', 9999, 3 );
function posu_add_checkout_product_thumbnail( $name, $cart_item, $cart_item_key ) {
    if (
        ! posu_feature_enabled( 'woocommerce_checkout_product_images' ) ||
        ! function_exists( 'is_checkout' ) ||
        ! is_checkout()
    ) {
        return $name;
    }

    $product = isset( $cart_item['data'] ) && is_object( $cart_item['data'] )
        ? $cart_item['data']
        : null;

    if ( ! $product || ! is_a( $product, 'WC_Product' ) || ! is_callable( array( $product, 'get_image' ) ) ) {
        return $name;
    }

    $thumbnail = $product->get_image(
        array( 55, 55 ),
        array(
            'class'   => 'posu-checkout-product-thumbnail',
            'loading' => 'lazy',
        )
    );

    if ( '' === trim( (string) $thumbnail ) ) {
        return $name;
    }

    $quantity_badge = '';

    if ( posu_feature_enabled( 'woocommerce_checkout_css' ) ) {
        $quantity       = isset( $cart_item['quantity'] ) ? max( 1, absint( $cart_item['quantity'] ) ) : 1;
        $quantity_badge = '<span class="posu-checkout-product-quantity" aria-label="'
            . esc_attr( sprintf( posu_t( 'Cantidad: %d', 'Quantity: %d' ), $quantity ) )
            . '">' . esc_html( (string) $quantity ) . '</span>';
    }

    return '<span class="posu-checkout-product-line">'
        . '<span class="posu-checkout-product-media">' . $thumbnail . $quantity_badge . '</span>'
        . '<span class="posu-checkout-product-name">' . $name . '</span>'
        . '</span>';
}

add_filter( 'woocommerce_checkout_cart_item_quantity', 'posu_hide_default_checkout_quantity_when_styled', 9999, 3 );
function posu_hide_default_checkout_quantity_when_styled( $quantity_html, $cart_item, $cart_item_key ) {
    if (
        posu_feature_enabled( 'woocommerce_checkout_css' ) &&
        posu_feature_enabled( 'woocommerce_checkout_product_images' ) &&
        function_exists( 'is_checkout' ) &&
        is_checkout()
    ) {
        return '';
    }

    return $quantity_html;
}

add_action( 'wp_head', 'posu_checkout_product_thumbnail_styles', 99 );
function posu_checkout_product_thumbnail_styles() {
    if (
        is_admin() ||
        ! posu_feature_enabled( 'woocommerce_checkout_product_images' ) ||
        ! function_exists( 'is_checkout' ) ||
        ! is_checkout()
    ) {
        return;
    }
    ?>
    <style id="posu-checkout-product-images">
    .woocommerce-checkout-review-order-table .posu-checkout-product-line {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        max-width: 100%;
        vertical-align: middle;
    }

    .woocommerce-checkout-review-order-table .posu-checkout-product-media {
        position: relative;
        display: block;
        width: 55px;
        height: 55px;
        flex: 0 0 55px;
    }

    .woocommerce-checkout-review-order-table .posu-checkout-product-thumbnail {
        width: 55px;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
        max-width: 55px;
        margin: 0;
        aspect-ratio: 1 / 1 !important;
        object-fit: contain !important;
    }

    .woocommerce-checkout-review-order-table .posu-checkout-product-name {
        min-width: 0;
    }
    </style>
    <?php
}


// Provisional: distribución de los campos, independiente del resumen del pedido.
add_action( 'wp_enqueue_scripts', 'posu_enqueue_checkout_field_layout', 40 );
function posu_enqueue_checkout_field_layout() {
    if ( is_admin() || ! function_exists( 'is_checkout' ) || ! is_checkout()
        || ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() )
        || ! posu_feature_enabled( 'checkout_field_layout' ) ) {
        return;
    }

    $base = plugin_dir_url( __FILE__ ) . 'assets/';
    wp_enqueue_style( 'posu-checkout-fields', $base . 'css/checkout-fields.css', array(), POSU_FUNCTIONS_VERSION );
    wp_enqueue_script( 'posu-checkout-fields', $base . 'js/checkout-fields.js', array( 'jquery' ), POSU_FUNCTIONS_VERSION, true );
}

// WOOCOMMERCE: CSS RESPONSIVE PARA EL RESUMEN DEL CHECKOUT

add_action( 'wp_enqueue_scripts', 'posu_enqueue_woocommerce_checkout_styles', 30 );
function posu_enqueue_woocommerce_checkout_styles() {
    if (
        is_admin() ||
        ! posu_feature_enabled( 'woocommerce_checkout_css' ) ||
        ! function_exists( 'is_checkout' ) ||
        ! is_checkout()
    ) {
        return;
    }

    $relative_path = 'assets/css/woocommerce-checkout.css';
    $file_path     = plugin_dir_path( __FILE__ ) . $relative_path;

    if ( ! file_exists( $file_path ) ) {
        return;
    }

    wp_enqueue_style(
        'posu-woocommerce-checkout',
        plugin_dir_url( __FILE__ ) . $relative_path,
        array(),
        filemtime( $file_path )
    );

    $script_relative_path = 'assets/js/woocommerce-checkout.js';
    $script_file_path     = plugin_dir_path( __FILE__ ) . $script_relative_path;

    if ( file_exists( $script_file_path ) ) {
        wp_enqueue_script(
            'posu-woocommerce-checkout-layout',
            plugin_dir_url( __FILE__ ) . $script_relative_path,
            array( 'jquery' ),
            filemtime( $script_file_path ),
            true
        );
    }
}


// WOOCOMMERCE: CSS DEL CARRITO Y MINI CARRITO

add_action( 'wp_enqueue_scripts', 'posu_enqueue_woocommerce_cart_styles', 30 );
function posu_enqueue_woocommerce_cart_styles() {
    if ( is_admin() || ! posu_feature_enabled( 'woocommerce_cart_css' ) ) {
        return;
    }

    $relative_path = 'assets/css/woocommerce-cart.css';
    $file_path     = plugin_dir_path( __FILE__ ) . $relative_path;

    if ( ! file_exists( $file_path ) ) {
        return;
    }

    wp_enqueue_style(
        'posu-woocommerce-cart',
        plugin_dir_url( __FILE__ ) . $relative_path,
        array(),
        filemtime( $file_path )
    );

    $script_relative_path = 'assets/js/woocommerce-cart.js';
    $script_file_path     = plugin_dir_path( __FILE__ ) . $script_relative_path;

    if ( file_exists( $script_file_path ) ) {
        wp_enqueue_script(
            'posu-woocommerce-cart',
            plugin_dir_url( __FILE__ ) . $script_relative_path,
            array(),
            filemtime( $script_file_path ),
            true
        );
    }
}


// WOOCOMMERCE: CONSERVAR EL ENVÍO ELEGIDO CUANDO EL PROVEEDOR REFRESCA LAS TARIFAS

add_filter( 'woocommerce_shipping_chosen_method', 'posu_preserve_selected_checkout_shipping_method', 9999, 3 );
function posu_preserve_selected_checkout_shipping_method( $default, $rates, $chosen_method ) {
    if (
        ! posu_feature_enabled( 'woocommerce_checkout_css' ) ||
        ! defined( 'WOOCOMMERCE_CHECKOUT' ) ||
        ! WOOCOMMERCE_CHECKOUT ||
        ! is_string( $chosen_method ) ||
        ! is_array( $rates ) ||
        ! isset( $rates[ $chosen_method ] )
    ) {
        return $default;
    }

    return $chosen_method;
}


// WOOCOMMERCE SHIPPING: ORDENAR POR PRECIO Y ELEGIR LA TARIFA MÁS ECONÓMICA

function posu_shipping_rate_display_total( $rate ) {
    if ( ! is_object( $rate ) || ! is_callable( array( $rate, 'get_cost' ) ) ) {
        return PHP_FLOAT_MAX;
    }

    $total = (float) $rate->get_cost();

    if (
        function_exists( 'WC' ) &&
        WC()->cart &&
        WC()->cart->display_prices_including_tax() &&
        is_callable( array( $rate, 'get_taxes' ) )
    ) {
        $total += array_sum( array_map( 'floatval', (array) $rate->get_taxes() ) );
    }

    return $total;
}

add_filter( 'woocommerce_package_rates', 'posu_sort_shipping_rates_lowest_first', PHP_INT_MAX, 2 );
function posu_sort_shipping_rates_lowest_first( $rates, $package ) {
    if (
        ! posu_feature_enabled( 'woocommerce_shipping' ) ||
        ! is_array( $rates ) ||
        count( $rates ) < 2
    ) {
        return $rates;
    }

    $sortable = array();
    $position = 0;

    foreach ( $rates as $rate_id => $rate ) {
        $sortable[] = array(
            'id'       => $rate_id,
            'rate'     => $rate,
            'total'    => posu_shipping_rate_display_total( $rate ),
            'position' => $position++,
        );
    }

    usort(
        $sortable,
        static function ( $left, $right ) {
            if ( abs( $left['total'] - $right['total'] ) < 0.00001 ) {
                return $left['position'] <=> $right['position'];
            }

            return $left['total'] <=> $right['total'];
        }
    );

    $ordered_rates = array();
    foreach ( $sortable as $item ) {
        $ordered_rates[ $item['id'] ] = $item['rate'];
    }

    return $ordered_rates;
}

add_action( 'template_redirect', 'posu_default_checkout_to_lowest_shipping_rate', 20 );
function posu_default_checkout_to_lowest_shipping_rate() {
    if (
        ! posu_feature_enabled( 'woocommerce_shipping' ) ||
        is_admin() ||
        wp_doing_ajax() ||
        ! function_exists( 'is_checkout' ) ||
        ! is_checkout() ||
        ( function_exists( 'is_wc_endpoint_url' ) && ( is_wc_endpoint_url( 'order-pay' ) || is_wc_endpoint_url( 'order-received' ) ) ) ||
        ! function_exists( 'WC' ) ||
        ! WC()->session
    ) {
        return;
    }

    WC()->session->set( 'chosen_shipping_methods', array() );
}

add_action( 'wp_head', 'posu_hide_checkout_recalculation_spinner', 100 );
function posu_hide_checkout_recalculation_spinner() {
    if (
        ! posu_feature_enabled( 'woocommerce_shipping' ) ||
        ! function_exists( 'is_checkout' ) ||
        ! is_checkout() ||
        is_admin()
    ) {
        return;
    }
    ?>
    <style id="posu-checkout-recalculation-spinner">
        body.woocommerce-checkout .blockUI.blockOverlay::before,
        body.woocommerce-checkout .blockUI.blockOverlay::after,
        body.woocommerce-checkout .blockUI.blockMsg {
            display: none !important;
        }

        body.woocommerce-checkout .blockUI.blockOverlay {
            cursor: progress;
        }
    </style>
    <?php
}


// WOOCOMMERCE EXTRA FEES: CARGO POR RANGOS DEL SUBTOTAL

function posu_extra_fees_enabled() {
    $settings = posu_get_settings();

    return ! empty( $settings['features']['woocommerce_shipping'] )
        && ! empty( $settings['woocommerce']['extra_fees_enabled'] );
}

add_action( 'woocommerce_cart_calculate_fees', 'posu_apply_subtotal_extra_fee', 20 );
function posu_apply_subtotal_extra_fee( $cart ) {
    if (
        ! posu_extra_fees_enabled() ||
        ! is_object( $cart ) ||
        ( is_admin() && ! wp_doing_ajax() )
    ) {
        return;
    }

    $settings = posu_get_settings();
    $fee_label = isset( $settings['woocommerce']['extra_fee_label'] )
        ? trim( (string) $settings['woocommerce']['extra_fee_label'] )
        : '';
    $mode     = isset( $settings['woocommerce']['extra_fee_mode'] ) && 'percentage' === $settings['woocommerce']['extra_fee_mode']
        ? 'percentage'
        : 'fixed';
    $rules    = isset( $settings['woocommerce']['extra_fee_rules'] ) && is_array( $settings['woocommerce']['extra_fee_rules'] )
        ? $settings['woocommerce']['extra_fee_rules']
        : array();
    $subtotal = max( 0, (float) $cart->get_subtotal() );
    $selected = null;

    foreach ( $rules as $rule ) {
        if ( ! is_array( $rule ) || ! isset( $rule['min'], $rule['max'], $rule['amount'] ) ) {
            continue;
        }

        $minimum = max( 0, (float) $rule['min'] );
        $maximum = max( $minimum, (float) $rule['max'] );

        if (
            $subtotal >= $minimum &&
            $subtotal <= $maximum &&
            ( null === $selected || $minimum >= $selected['min'] )
        ) {
            $selected = array(
                'min'    => $minimum,
                'amount' => max( 0, (float) $rule['amount'] ),
            );
        }
    }

    if ( null === $selected ) {
        return;
    }

    $fee = 'percentage' === $mode
        ? $subtotal * min( 100, $selected['amount'] ) / 100
        : $selected['amount'];
    $fee = round( $fee, function_exists( 'wc_get_price_decimals' ) ? wc_get_price_decimals() : 2 );

    if ( $fee <= 0 ) {
        return;
    }

    $cart->add_fee( '' !== $fee_label ? $fee_label : 'Extra Fees', $fee, false );
}

add_action( 'wp_enqueue_scripts', 'posu_enqueue_extra_fee_checkout_script', 40 );
function posu_enqueue_extra_fee_checkout_script() {
    if (
        is_admin() ||
        ! posu_extra_fees_enabled() ||
        ! function_exists( 'is_checkout' ) ||
        ! is_checkout() ||
        ( function_exists( 'is_wc_endpoint_url' ) && ( is_wc_endpoint_url( 'order-pay' ) || is_wc_endpoint_url( 'order-received' ) ) )
    ) {
        return;
    }

    $settings      = posu_get_settings();
    $fee_label     = isset( $settings['woocommerce']['extra_fee_label'] )
        ? trim( (string) $settings['woocommerce']['extra_fee_label'] )
        : '';
    $relative_path = 'assets/js/woocommerce-extra-fee.js';
    $file_path     = plugin_dir_path( __FILE__ ) . $relative_path;

    if ( ! file_exists( $file_path ) ) {
        return;
    }

    wp_enqueue_script(
        'posu-woocommerce-extra-fee',
        plugin_dir_url( __FILE__ ) . $relative_path,
        array( 'jquery' ),
        filemtime( $file_path ),
        true
    );
    wp_localize_script(
        'posu-woocommerce-extra-fee',
        'posuExtraFeeSettings',
        array( 'label' => '' !== $fee_label ? $fee_label : 'Extra Fees' )
    );
}


// WOOCOMMERCE: OCULTAR EL ENVÍO ÚNICAMENTE EN EL CARRITO

add_filter( 'woocommerce_cart_needs_shipping', 'posu_hide_shipping_in_cart', 9999 );
function posu_hide_shipping_in_cart( $needs_shipping ) {
    if (
        posu_feature_enabled( 'woocommerce_hide_cart_shipping' ) &&
        function_exists( 'is_cart' ) &&
        is_cart()
    ) {
        return false;
    }

    return $needs_shipping;
}


// WOOCOMMERCE: EXIGIR EL CORREO DE LA CUENTA EN EL CHECKOUT

function posu_get_logged_in_account_email() {
    if ( ! is_user_logged_in() ) {
        return '';
    }

    $current_user = wp_get_current_user();

    return isset( $current_user->user_email )
        ? sanitize_email( $current_user->user_email )
        : '';
}

add_filter( 'woocommerce_checkout_fields', 'posu_lock_logged_in_checkout_email', 9999 );
function posu_lock_logged_in_checkout_email( $fields ) {
    if (
        ! posu_feature_enabled( 'woocommerce_require_account_email' ) ||
        ! is_user_logged_in() ||
        ! isset( $fields['billing']['billing_email'] ) ||
        ! is_array( $fields['billing']['billing_email'] )
    ) {
        return $fields;
    }

    $account_email = posu_get_logged_in_account_email();

    if ( '' === $account_email ) {
        return $fields;
    }

    $attributes = isset( $fields['billing']['billing_email']['custom_attributes'] ) &&
        is_array( $fields['billing']['billing_email']['custom_attributes'] )
        ? $fields['billing']['billing_email']['custom_attributes']
        : array();

    $attributes['readonly'] = 'readonly';
    $fields['billing']['billing_email']['default']           = $account_email;
    $fields['billing']['billing_email']['required']          = true;
    $fields['billing']['billing_email']['custom_attributes'] = $attributes;

    return $fields;
}

add_filter( 'woocommerce_checkout_get_value', 'posu_force_logged_in_checkout_email_value', 9999, 2 );
function posu_force_logged_in_checkout_email_value( $value, $input ) {
    if (
        'billing_email' !== $input ||
        ! posu_feature_enabled( 'woocommerce_require_account_email' ) ||
        ! is_user_logged_in()
    ) {
        return $value;
    }

    $account_email = posu_get_logged_in_account_email();

    return '' !== $account_email ? $account_email : $value;
}

add_action( 'woocommerce_after_checkout_validation', 'posu_validate_logged_in_checkout_email', 10, 2 );
function posu_validate_logged_in_checkout_email( $data, $errors ) {
    if (
        ! posu_feature_enabled( 'woocommerce_require_account_email' ) ||
        ! is_user_logged_in() ||
        ! $errors instanceof WP_Error
    ) {
        return;
    }

    $account_email  = posu_get_logged_in_account_email();
    $checkout_email = isset( $data['billing_email'] )
        ? sanitize_email( $data['billing_email'] )
        : '';

    if ( '' !== $account_email && 0 !== strcasecmp( $checkout_email, $account_email ) ) {
        $errors->add(
            'posu_checkout_account_email',
            posu_t(
                'No está permitido cambiar el correo electrónico de su cuenta durante el checkout.',
                'Changing your account email during checkout is not allowed.'
            )
        );
    }
}


// WOOCOMMERCE: ACTUALIZAR EL CARRITO AL CAMBIAR LA CANTIDAD

add_action( 'wp_enqueue_scripts', 'posu_enqueue_woocommerce_auto_cart_dependencies' );
function posu_enqueue_woocommerce_auto_cart_dependencies() {
    if (
        ! posu_feature_enabled( 'woocommerce_auto_cart' ) ||
        ! function_exists( 'is_cart' ) ||
        ! is_cart()
    ) {
        return;
    }

    wp_enqueue_script( 'jquery' );
}

add_action( 'wp_footer', 'posu_woocommerce_auto_update_cart', 40 );
function posu_woocommerce_auto_update_cart() {
    if (
        ! posu_feature_enabled( 'woocommerce_auto_cart' ) ||
        ! function_exists( 'is_cart' ) ||
        ! is_cart()
    ) {
        return;
    }

    $settings = posu_get_settings();
    $seconds  = isset( $settings['woocommerce']['cart_update_delay'] )
        ? (float) $settings['woocommerce']['cart_update_delay']
        : 1;
    $delay    = (int) round( max( 0, min( 30, $seconds ) ) * 1000 );
    ?>
    <script>
    (function ($) {
        'use strict';

        var updateTimer = null;
        var delay = <?php echo (int) $delay; ?>;

        $(document.body).on('input change', 'div.woocommerce form.woocommerce-cart-form input.qty', function () {
            window.clearTimeout(updateTimer);
            updateTimer = window.setTimeout(function () {
                var button = $('div.woocommerce [name="update_cart"]').first();

                if (!button.length || button.hasClass('loading')) {
                    return;
                }

                button.prop('disabled', false).removeAttr('disabled').trigger('click');
            }, delay);
        });

        $(document.body).on('updated_wc_div', function () {
            window.clearTimeout(updateTimer);
            updateTimer = null;
        });
    })(jQuery);
    </script>
    <?php
}


// WOOCOMMERCE: OCULTAR LOS MENSAJES DE CONFIRMACIÓN DEL FRONTEND

add_filter( 'woocommerce_add_message', 'posu_hide_woocommerce_success_message', PHP_INT_MAX );
function posu_hide_woocommerce_success_message( $message ) {
    if (
        ! posu_feature_enabled( 'woocommerce_hide_success_messages' ) ||
        ( is_admin() && ! wp_doing_ajax() )
    ) {
        return $message;
    }

    return '';
}

add_action( 'wp_head', 'posu_hide_woocommerce_success_message_styles', 99 );
function posu_hide_woocommerce_success_message_styles() {
    if ( ! posu_feature_enabled( 'woocommerce_hide_success_messages' ) || is_admin() ) {
        return;
    }
    ?>
    <style id="posu-hide-woocommerce-success-messages">
    .woocommerce-message {
        display: none !important;
    }
    </style>
    <?php
}


// WOOCOMMERCE: ELIMINAR LAS IMÁGENES AL BORRAR DEFINITIVAMENTE UN PRODUCTO

add_action( 'before_delete_post', 'posu_delete_product_images', 10, 2 );

/**
 * Comprueba si otro producto o una de sus variaciones utiliza una imagen.
 *
 * @param int $attachment_id ID de la imagen.
 * @param int $product_id    Producto que se está eliminando.
 * @return bool
 */
function posu_product_image_is_shared( $attachment_id, $product_id ) {
    $other_uses = get_posts(
        array(
            'post_type'          => array( 'product', 'product_variation' ),
            'post_status'        => 'any',
            'post__not_in'       => array( $product_id ),
            'post_parent__not_in' => array( $product_id ),
            'posts_per_page'     => 1,
            'fields'             => 'ids',
            'no_found_rows'      => true,
            'suppress_filters'   => true,
            'meta_query'         => array(
                'relation' => 'OR',
                array(
                    'key'     => '_thumbnail_id',
                    'value'   => (string) $attachment_id,
                    'compare' => '=',
                ),
                array(
                    'key'     => '_product_image_gallery',
                    'value'   => '(^|,)' . absint( $attachment_id ) . '(,|$)',
                    'compare' => 'REGEXP',
                ),
            ),
        )
    );

    return ! empty( $other_uses );
}

function posu_delete_product_images( $post_id, $post = null ) {
    if ( ! posu_feature_enabled( 'woocommerce_delete_product_images' ) ) {
        return;
    }

    if ( ! $post instanceof WP_Post ) {
        $post = get_post( $post_id );
    }

    if ( ! $post || 'product' !== $post->post_type ) {
        return;
    }

    $image_ids = get_posts(
        array(
            'post_type'      => 'attachment',
            'post_status'    => 'any',
            'post_parent'    => $post_id,
            'post_mime_type' => 'image',
            'posts_per_page' => -1,
            'fields'         => 'ids',
        )
    );

    $thumbnail_id = get_post_thumbnail_id( $post_id );
    $gallery_ids  = array_filter(
        array_map(
            'absint',
            explode( ',', (string) get_post_meta( $post_id, '_product_image_gallery', true ) )
        )
    );

    if ( $thumbnail_id ) {
        $image_ids[] = (int) $thumbnail_id;
    }

    $image_ids = array_values( array_unique( array_merge( $image_ids, $gallery_ids ) ) );

    foreach ( $image_ids as $attachment_id ) {
        $attachment_id = absint( $attachment_id );

        if (
            ! $attachment_id ||
            ! wp_attachment_is_image( $attachment_id ) ||
            posu_product_image_is_shared( $attachment_id, $post_id )
        ) {
            continue;
        }

        wp_delete_attachment( $attachment_id, true );
    }
}




// OCULTAR ANUNCIOS 1.0, MOSTRAR SOLO EN ESCRITORIO

add_action('current_screen', function ($screen) {
    if ( ! posu_feature_enabled( 'admin_notices' ) ) return;
    if (!is_object($screen)) return;
    $permitidos = ['dashboard', 'dashboard-network'];
    $id   = isset($screen->id)   ? $screen->id   : '';
    $base = isset($screen->base) ? $screen->base : '';
    $es_permitido = in_array($id, $permitidos, true) || in_array($base, $permitidos, true);
    if ($es_permitido) return;
    foreach (['admin_notices','all_admin_notices','network_admin_notices','user_admin_notices','update_nag'] as $hook) {
        if (has_action($hook)) remove_all_actions($hook);
    }
    add_action('admin_head', function () {
        echo '<style>
            .notice,
            .update-nag,
            .updated,
            .error {
                display: none !important;
            }
        </style>';
    }, 999);
}, 20);

// OCULTAR ANUNCIOS 2.0, ACORDEON PARA ANUNCIOS

add_action('admin_footer-index.php', function () {
    if ( ! posu_feature_enabled( 'admin_notices' ) ) return;
    $title = posu_t( 'Anuncios', 'Announcements' );
    $title = esc_js($title);
    echo "<script>(function(){
window.addEventListener('load',function(){
var selectors='.update-nag,.notice,.error,.updated,.update-message,.plugin-message';
var nodes=document.querySelectorAll(selectors);
var notices=[];
nodes.forEach(function(n){
    if(!n.closest('#xl-announcements-accordion')) notices.push(n);
});
if(!notices.length)return;
var wrap=document.querySelector('div.wrap')||document.querySelector('#wpbody-content')||document.body;
var acc=document.createElement('div');
acc.id='xl-announcements-accordion';
acc.style.margin='20px 0';
var header=document.createElement('button');
header.type='button';
header.className='button button-secondary';
header.setAttribute('aria-expanded','false');
header.style.display='flex';
header.style.alignItems='center';
header.style.gap='8px';
header.style.marginBottom='10px';
var caret=document.createElement('span');
caret.textContent='▸';
var text=document.createElement('span');
text.textContent='".$title."';
header.appendChild(caret);
header.appendChild(text);
var body=document.createElement('div');
body.style.display='none';
body.style.border='1px solid #c3c4c7';
body.style.borderRadius='4px';
body.style.padding='10px';
body.style.background='#ffffff';
body.style.maxHeight='70vh';
body.style.overflow='auto';
notices.forEach(function(n){
    body.appendChild(n);
});
header.addEventListener('click',function(){
    var expanded=header.getAttribute('aria-expanded')==='true';
    header.setAttribute('aria-expanded',expanded?'false':'true');
    body.style.display=expanded?'none':'block';
    caret.textContent=expanded?'▸':'▾';
});
acc.appendChild(header);
acc.appendChild(body);
var firstChild=wrap.firstElementChild;
if(firstChild) wrap.insertBefore(acc,firstChild.nextSibling);
else wrap.appendChild(acc);
});
})();</script>";
});


// -----------------------------------------------------------------------------------
