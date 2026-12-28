<?php
/** Numeric date editing, persistent format guide and calendar access for Elementor Date fields. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function posu_enqueue_elementor_date() {
    if ( ! posu_feature_enabled( 'elementor_date_input' ) || ! did_action( 'elementor/loaded' ) ) { return; }
    $base = plugin_dir_path( POSU_FUNCTIONS_FILE );
    $url = plugin_dir_url( POSU_FUNCTIONS_FILE );
    if ( ! wp_script_is( 'flatpickr', 'registered' ) && defined( 'ELEMENTOR_ASSETS_URL' ) ) { wp_register_script( 'flatpickr', ELEMENTOR_ASSETS_URL . 'lib/flatpickr/flatpickr.min.js', array(), '4.6.13', true ); }
    if ( ! wp_style_is( 'flatpickr', 'registered' ) && defined( 'ELEMENTOR_ASSETS_URL' ) ) { wp_register_style( 'flatpickr', ELEMENTOR_ASSETS_URL . 'lib/flatpickr/flatpickr.min.css', array(), '4.6.13' ); }
    wp_enqueue_style( 'posu-elementor-date', $url . 'assets/css/elementor-date.css', array( 'flatpickr' ), filemtime( $base . 'assets/css/elementor-date.css' ) );
    wp_enqueue_script( 'posu-elementor-date', $url . 'assets/js/elementor-date.js', array( 'flatpickr' ), filemtime( $base . 'assets/js/elementor-date.js' ), true );
    wp_localize_script( 'posu-elementor-date', 'posuDateSettings', array(
        'placeholder' => posu_t( 'dd/mm/aaaa', 'dd/mm/yyyy' ),
        'invalid' => posu_t( 'Escribe una fecha válida en formato dd/mm/aaaa.', 'Enter a valid date in dd/mm/yyyy format.' ),
        'day' => posu_t( 'El día debe estar entre 01 y 31.', 'The day must be between 01 and 31.' ),
        'month' => posu_t( 'El mes debe estar entre 01 y 12.', 'The month must be between 01 and 12.' ),
        'year' => posu_t( 'El año debe estar entre 1000 y 3999: empieza por 1, 2 o 3.', 'The year must be between 1000 and 3999: start with 1, 2 or 3.' ),
        'calendar' => posu_t( 'Calendario', 'Calendar' ),
        'locale' => posu_interface_language(),
        'chooseDay' => posu_t( 'Elige un día', 'Choose a day' ),
        'period' => posu_t( 'Mes y año', 'Month and year' ),
        'choosePeriod' => posu_t( 'Elegir mes y año', 'Choose month and year' ),
        'close' => posu_t( 'Cerrar', 'Close' ),
        'unavailable' => posu_t( 'Esta fecha no está disponible.', 'This date is not available.' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'posu_enqueue_elementor_date', 30 );
