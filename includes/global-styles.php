<?php
/** Styles controlled by the Global CSS styles card. */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function posu_global_style_files() {
    static $files;
    if ( isset( $files ) ) { return $files; }

    $directory = plugin_dir_path( POSU_FUNCTIONS_FILE ) . 'assets/css/';
    // Styles owned by other features and old standalone color/scrollbar files.
    $excluded = array(
        'admin-settings.css', 'admin-save-bar.css', 'appointments.css', 'appointments-admin.css',
        'back-to-top.css', 'elementor-date.css', 'variation-swatches.css', 'variation-swatches-admin.css',
        'whatsapp-button.css', 'woocommerce-cart.css', 'woocommerce-checkout.css',
        'elementor extra.css',
    );
    $files = array();
    foreach ( glob( $directory . '*.css' ) ?: array() as $file ) {
        if ( in_array( basename( $file ), $excluded, true ) ) { continue; }
        $key = sanitize_key( str_replace( ' ', '-', basename( $file, '.css' ) ) );
        $files[ $key ] = basename( $file );
    }
    foreach ( glob( $directory . 'global/*.css' ) ?: array() as $rule ) {
        if ( 'scrollbar.css' === basename( $rule ) ) { continue; }
        $key = sanitize_key( str_replace( ' ', '-', basename( $rule, '.css' ) ) );
        $files[ 'global-' . $key ] = 'global/' . basename( $rule );
    }
    return $files;
}

function posu_global_style_labels() {
    return array(
        'global-paragraph-last-margin' => posu_t( 'Quitar margen del último párrafo', 'Remove last paragraph margin' ),
        'global-elementor-icon'        => posu_t( 'Ajustar altura de iconos', 'Adjust icon line height' ),
        'global-overflow'              => posu_t( 'Limitar desborde horizontal', 'Clip horizontal overflow' ),
        'global-link-decoration'       => posu_t( 'Quitar subrayado de enlaces', 'Remove link underlines' ),
        'global-button-focus'          => posu_t( 'Quitar contorno de botones', 'Remove button focus outline' ),
        'global-focus-visible'         => posu_t( 'Quitar contorno de foco', 'Remove visible focus outline' ),
        'global-form-focus'            => posu_t( 'Quitar sombra de foco del formulario', 'Remove form focus shadow' ),
        'global-tap-highlight'         => posu_t( 'Quitar resaltado táctil', 'Remove tap highlight' ),
        'global-list-spacing'          => posu_t( 'Margen de listas', 'List margin' ),
        'global-text-balance'          => posu_t( 'Equilibrio del texto', 'Text balance' ),
        'global-checkbox-color'        => posu_t( 'Color de casillas', 'Checkbox color' ),
        'global-radio-color'           => posu_t( 'Color de botones de opción', 'Radio button color' ),
        'global-selection-color'       => posu_t( 'Color de selección', 'Selection color' ),
        'custom'                       => posu_t( 'CSS personalizado', 'Custom CSS' ),
    );
}

function posu_global_optional_pixels( $value, $max ) {
    return is_numeric( $value ) ? max( 0, min( $max, (int) $value ) ) : '';
}

function puro_omega_suits_enqueue_styles() {
    $directory = 'assets/css/';
    $path = plugin_dir_path( POSU_FUNCTIONS_FILE ) . $directory;
    $url = plugin_dir_url( POSU_FUNCTIONS_FILE ) . $directory;
    $styles = posu_get_settings()['styles'];
    $primary = sanitize_hex_color( $styles['primary_color'] );
    $color_rules = array( 'global-checkbox-color', 'global-radio-color', 'global-selection-color' );

    foreach ( posu_global_style_files() as $key => $relative ) {
        if ( empty( $styles['rules'][ $key ] ) ) { continue; }
        if ( ! $primary && in_array( $key, $color_rules, true ) ) { continue; }

        $handle = 'puro-omega-suits-' . $key;
        $encoded = implode( '/', array_map( 'rawurlencode', explode( '/', $relative ) ) );
        wp_enqueue_style( $handle, $url . $encoded, array(), filemtime( $path . $relative ) );
    }

    if ( $primary ) {
        wp_register_style( 'puro-omega-suits-global-color', false );
        wp_enqueue_style( 'puro-omega-suits-global-color' );
        wp_add_inline_style( 'puro-omega-suits-global-color', ':root{--color-web:' . $primary . ';}' );
    }

    $track = sanitize_hex_color( $styles['scrollbar_track_color'] );
    $thumb = sanitize_hex_color( $styles['scrollbar_thumb_color'] );
    $width = posu_global_optional_pixels( $styles['scrollbar_width'], 40 );
    $radius = posu_global_optional_pixels( $styles['scrollbar_radius'], 50 );
    $corners = '' === $radius ? '' : 'border-radius:' . $radius . 'px;';
    $track_css = $corners . ( $track ? 'background:' . $track . ';' : '' );
    $thumb_css = $corners . ( $thumb ? 'background:' . $thumb . ';' : '' );
    $css = '' === $width ? '' : '::-webkit-scrollbar{width:' . $width . 'px;height:' . $width . 'px;}';
    if ( $track_css ) { $css .= '::-webkit-scrollbar-track{' . $track_css . '}'; }
    if ( $thumb_css ) { $css .= '::-webkit-scrollbar-thumb{' . $thumb_css . '}'; }
    if ( $css ) {
        wp_register_style( 'puro-omega-suits-global-scrollbar', false );
        wp_enqueue_style( 'puro-omega-suits-global-scrollbar' );
        wp_add_inline_style( 'puro-omega-suits-global-scrollbar', $css );
    }
}
