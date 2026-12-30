<?php
/** Shared category for optional suite widgets. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function posu_suite_widgets_enabled() {
    if ( ! did_action( 'elementor/loaded' ) ) { return false; }

    return posu_feature_enabled( 'elementor_table' ) || ( class_exists( 'WooCommerce' ) && ( posu_feature_enabled( 'woocommerce_product_savings' ) || posu_feature_enabled( 'woocommerce_product_price' ) || posu_feature_enabled( 'woocommerce_smart_filter' ) || posu_feature_enabled( 'woocommerce_embedded_store' ) ) );
}

add_action( 'elementor/elements/categories_registered', static function( $manager ) {
    if ( ! posu_suite_widgets_enabled() || isset( $manager->get_categories()['posu-suite'] ) ) { return; }
    $metadata = get_file_data( POSU_FUNCTIONS_FILE, array( 'name' => 'Plugin Name' ) );
    $manager->add_category( 'posu-suite', array( 'title' => $metadata['name'] ?: 'Suite', 'icon' => 'eicon-woocommerce' ) );
}, 20 );

add_action( 'elementor/editor/after_enqueue_scripts', static function() {
    if ( ! posu_suite_widgets_enabled() ) { return; }
    $file = 'assets/elementor-widgets/editor.js';
    wp_enqueue_script( 'posu-suite-widget-order', plugin_dir_url( POSU_FUNCTIONS_FILE ) . $file, array( 'elementor-editor' ), filemtime( plugin_dir_path( POSU_FUNCTIONS_FILE ) . $file ), true );
} );
