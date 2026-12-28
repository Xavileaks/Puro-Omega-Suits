<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_filter( 'wp_privacy_personal_data_exporters', static function( $exporters ) {
    $exporters['posu-appointments'] = array( 'exporter_friendly_name' => posu_t( 'Citas', 'Appointments' ), 'callback' => 'posu_appt_privacy_export' ); return $exporters;
} );
add_filter( 'wp_privacy_personal_data_erasers', static function( $erasers ) {
    $erasers['posu-appointments'] = array( 'eraser_friendly_name' => posu_t( 'Citas', 'Appointments' ), 'callback' => 'posu_appt_privacy_erase' ); return $erasers;
} );
function posu_appt_privacy_export( $email, $page = 1 ) {
    $data = array();
    if ( ! posu_appt_ready() || ! is_email( $email ) ) { return array( 'data' => $data, 'done' => true ); }
    global $wpdb; $table = posu_appt_table();
    $rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE email = %s ORDER BY id LIMIT 100 OFFSET %d", $email, ( max( 1, (int) $page ) - 1 ) * 100 ), ARRAY_A );
    foreach ( $rows ?: array() as $row ) {
        $fields = array();
        foreach ( array( 'customer_name', 'email', 'phone', 'starts_at', 'ends_at', 'timezone', 'status', 'form_name' ) as $key ) { $fields[] = array( 'name' => $key, 'value' => $row[ $key ] ); }
        foreach ( json_decode( $row['fields'], true ) ?: array() as $field ) { $fields[] = array( 'name' => $field['label'], 'value' => $field['value'] ); }
        $data[] = array( 'group_id' => 'posu-appointments', 'group_label' => posu_t( 'Citas', 'Appointments' ), 'item_id' => 'posu-appointment-' . $row['id'], 'data' => $fields );
    }
    return array( 'data' => $data, 'done' => count( $rows ?: array() ) < 100 );
}
function posu_appt_privacy_erase( $email, $page = 1 ) {
    $result = array( 'items_removed' => false, 'items_retained' => false, 'messages' => array(), 'done' => true );
    if ( ! posu_appt_ready() || ! is_email( $email ) ) { return $result; }
    global $wpdb; $table = posu_appt_table();
    // Keep anonymous time reservations: privacy erasure must not silently cancel appointments.
    $count = $wpdb->update( $table, array( 'customer_name' => '', 'email' => '', 'phone' => '', 'fields' => '[]', 'form_name' => '', 'form_id' => '' ), array( 'email' => $email ) );
    $result['items_removed'] = $count > 0;
    if ( false === $count ) { $result['items_retained'] = true; $result['messages'][] = posu_t( 'No se pudieron borrar los datos de citas. Inténtalo de nuevo.', 'Appointment data could not be erased. Please try again.' ); }
    return $result;
}
