<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', static function() {
    if ( ! posu_feature_enabled( 'elementor_appointments' ) ) { return; }
    add_menu_page( posu_t( 'Citas', 'Appointments' ), posu_t( 'Citas', 'Appointments' ), 'posu_manage_appointments', 'posu-appointments', 'posu_appt_admin_page', 'dashicons-calendar-alt', 25.1 );
} );
function posu_appt_admin_assets( $hook ) {
    if ( 'toplevel_page_posu-appointments' !== $hook || ! posu_appt_can_manage() ) { return; }
    $base = plugin_dir_path( POSU_FUNCTIONS_FILE ); $url = plugin_dir_url( POSU_FUNCTIONS_FILE );
    posu_appt_assets();
    $calendar = wp_script_is( 'flatpickr', 'registered' );
    if ( $calendar ) { wp_enqueue_script( 'flatpickr' ); wp_enqueue_style( 'flatpickr' ); }
    wp_enqueue_style( 'posu-appointments' ); wp_enqueue_script( 'posu-appointments' );
    wp_enqueue_style( 'posu-appointments-admin', $url . 'assets/css/appointments-admin.css', array(), filemtime( $base . 'assets/css/appointments-admin.css' ) );
    wp_enqueue_script( 'posu-appointments-admin', $url . 'assets/js/appointments-admin.js', $calendar ? array( 'flatpickr' ) : array(), filemtime( $base . 'assets/js/appointments-admin.js' ), true );
    wp_localize_script( 'posu-appointments-admin', 'posuAppointmentAdmin', array( 'url' => admin_url( 'admin-ajax.php' ), 'saving' => posu_t( 'Guardando…', 'Saving…' ), 'saved' => posu_t( 'Cambios guardados.', 'Changes saved.' ), 'error' => posu_t( 'No se pudo guardar. Revisa la conexión e inténtalo de nuevo.', 'Could not save. Check your connection and try again.' ), 'dirty' => posu_t( 'Hay cambios sin guardar.', 'You have unsaved changes.' ), 'cancel' => posu_t( '¿Cancelar esta cita y liberar su horario?', 'Cancel this appointment and release its time slot?' ) ) );
    wp_add_inline_script( 'posu-appointments-admin', 'Object.assign(posuAppointmentAdmin,' . wp_json_encode( array(
        'today' => current_datetime()->format( 'Y-m-d' ), 'locale' => posu_interface_language(),
        'remove' => posu_t( 'Eliminar turno', 'Remove shift' ), 'shift' => posu_t( 'Turno', 'Shift' ),
        'start' => posu_t( 'Inicio', 'Start' ), 'end' => posu_t( 'Fin', 'End' ),
        'daysOff' => posu_t( 'Días bloqueados', 'Blocked days' ), 'none' => posu_t( 'Ningún día bloqueado.', 'No blocked days.' ),
        'calendarMissing' => posu_t( 'Activa Elementor para mostrar el calendario. Tus fechas guardadas se conservan.', 'Activate Elementor to display the calendar. Your saved dates are preserved.' ),
        'statuses' => posu_appt_statuses(), 'rescheduled' => posu_t( 'Fecha actualizada. No se ha enviado ningún aviso.', 'Date updated. No notification was sent.' ),
        'previewFirst' => posu_t( 'Actualiza la vista previa antes de enviar.', 'Refresh the preview before sending.' ),
        'emailSent' => posu_t( 'Correo entregado al sistema de envío de WordPress.', 'Email handed to the WordPress mail system.' ),
        'searching' => posu_t( 'Buscando citas…', 'Searching appointments…' ), 'searchOne' => posu_t( '1 cita encontrada.', '1 appointment found.' ), 'searchCount' => posu_t( '%d citas encontradas.', '%d appointments found.' ), 'finishEdits' => posu_t( 'Guarda los cambios de las tarjetas para actualizar la búsqueda.', 'Save card changes to update the search.' ), 'invalidDays' => posu_t( 'Indica de 1 a 3650 días.', 'Enter 1 to 3650 days.' ),
        'emailSending' => posu_t( 'Enviando…', 'Sending…' ), 'nonce' => wp_create_nonce( 'posu_appointment_admin' ),
    ) ) . ');', 'before' );
}
add_action( 'admin_enqueue_scripts', 'posu_appt_admin_assets' );

function posu_appt_statuses() {
    return array( 'pending' => posu_t( 'Pendiente', 'Pending' ), 'confirmed' => posu_t( 'Confirmada', 'Confirmed' ), 'completed' => posu_t( 'Completada', 'Completed' ), 'cancelled' => posu_t( 'Cancelada', 'Cancelled' ) );
}

function posu_appt_admin_save() {
    if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! posu_appt_can_manage() ) { wp_send_json_error( array( 'message' => posu_t( 'No autorizado.', 'Not authorized.' ) ), 403 ); }
    if ( ! check_ajax_referer( 'posu_appointment_admin', 'nonce', false ) ) { wp_send_json_error( array( 'message' => posu_t( 'La sesión ha caducado. Recarga esta página.', 'Your session expired. Reload this page.' ) ), 403 ); }
    if ( ! posu_feature_enabled( 'elementor_appointments' ) || ! posu_appt_ready() ) { wp_send_json_error( array( 'message' => posu_t( 'Activa la utilidad Citas.', 'Enable the Appointments utility.' ) ), 400 ); }
    $op = isset( $_POST['operation'] ) && is_string( $_POST['operation'] ) ? $_POST['operation'] : '';
    if ( 'list' === $op ) {
        $state = posu_appt_list_state( wp_unslash( $_POST ) );
        if ( false === $state['days'] ) { wp_send_json_error( array( 'message' => posu_t( 'Indica de 1 a 3650 días.', 'Enter 1 to 3650 days.' ) ), 400 ); }
        $data = posu_appt_list_data( $state );
        wp_send_json_success( array( 'html' => posu_appt_list_results( $data, wp_create_nonce( 'posu_appointment_admin' ) ), 'count' => $data['count'], 'page' => $data['state']['page'] ) );
    }
    if ( 'messages' === $op ) {
        $layouts = isset( $_POST['layouts'] ) ? posu_appt_sanitize_layouts( wp_unslash( $_POST['layouts'] ) ) : null;
        if ( is_wp_error( $layouts ) ) { wp_send_json_error( array( 'message' => $layouts->get_error_message() ), 400 ); }
        $messages = isset( $_POST['messages'] ) && is_array( $_POST['messages'] ) ? wp_unslash( $_POST['messages'] ) : array();
        $clean = array();
        foreach ( null === $layouts ? array( 'pending', 'confirmed', 'cancelled', 'rebook' ) : array() as $key ) {
            if ( ! is_string( $messages[ $key ] ?? null ) || mb_strlen( $messages[ $key ] ) > 4000 ) { wp_send_json_error( array( 'message' => posu_t( 'Revisa los cuatro mensajes (máximo 4000 caracteres cada uno).', 'Check all four messages (up to 4000 characters each).' ) ), 400 ); }
            $clean[ $key ] = sanitize_textarea_field( $messages[ $key ] );
        }
        $owner = posu_appt_lock(); if ( ! $owner ) { wp_send_json_error( array( 'message' => posu_t( 'La agenda está ocupada. Inténtalo de nuevo.', 'The calendar is busy. Please try again.' ) ), 409 ); }
        try { $settings = posu_appt_settings(); $settings['messages'] = null === $layouts ? $clean : $settings['messages']; $settings['message_layouts'] = $layouts ?? array(); update_option( 'posu_appointment_settings', $settings, false ); $saved = get_option( 'posu_appointment_settings' ) === $settings; }
        finally { posu_appt_unlock( $owner ); }
        if ( ! $saved ) { wp_send_json_error( array( 'message' => posu_t( 'No se pudieron guardar los mensajes.', 'Could not save messages.' ) ), 500 ); }
        wp_send_json_success();
    }
    if ( 'schedule' === $op ) {
        $input = isset( $_POST['schedule'] ) && is_array( $_POST['schedule'] ) ? wp_unslash( $_POST['schedule'] ) : null;
        $settings = posu_appt_sanitize_schedule( $input );
        if ( is_wp_error( $settings ) ) { wp_send_json_error( array( 'message' => $settings->get_error_message() ), 400 ); }
        $owner = posu_appt_lock();
        if ( ! $owner ) { wp_send_json_error( array( 'message' => posu_t( 'La agenda está ocupada. Inténtalo de nuevo.', 'The calendar is busy. Please try again.' ) ), 409 ); }
        try {
            // The independent message form may have saved while this request waited for the lock.
            if ( ! array_key_exists( 'messages', $input ) ) { $settings['messages'] = posu_appt_settings()['messages']; }
            $settings['message_layouts'] = posu_appt_settings()['message_layouts'];
            update_option( 'posu_appointment_settings', $settings, false ); $saved = get_option( 'posu_appointment_settings' ) === $settings;
        }
        finally { posu_appt_unlock( $owner ); }
        if ( ! $saved ) { wp_send_json_error( array( 'message' => posu_t( 'No se pudo guardar la configuración.', 'Could not save the settings.' ) ), 500 ); }
        wp_send_json_success();
    }
    $id = isset( $_POST['booking'] ) && is_scalar( $_POST['booking'] ) ? absint( $_POST['booking'] ) : 0;
    if ( in_array( $op, array( 'details', 'rebook', 'message_preview', 'message_send' ), true ) ) {
        $input = wp_unslash( $_POST );
        if ( 'details' === $op ) { $result = posu_appt_details_update( $id, $input ); }
        elseif ( 'rebook' === $op ) { $result = posu_appt_rebook( $id, $input['appointment'] ?? '', $input['rebook_after'] ?? null ); }
        else { $result = posu_appt_message_request( $id, $input, 'message_send' === $op ); }
        if ( is_wp_error( $result ) ) { wp_send_json_error( array( 'message' => $result->get_error_message() ), (int) $result->get_error_data() ?: 400 ); }
        if ( 'details' === $op ) { $result = posu_appt_card_result( $result ); }
        elseif ( 'rebook' === $op ) { $result = array( 'redirect' => add_query_arg( array( 'booking_view' => 'pending', 'booking_id' => $result['id'] ), posu_appt_admin_url() ) . '#posu-booking-' . $result['id'] ); }
        wp_send_json_success( $result );
    }
    if ( 'reschedule' === $op ) {
        $value = isset( $_POST['appointment'] ) && is_string( $_POST['appointment'] ) ? wp_unslash( $_POST['appointment'] ) : '';
        $result = posu_appt_reschedule( $id, $value );
        if ( is_wp_error( $result ) ) { wp_send_json_error( array( 'message' => $result->get_error_message() ), (int) $result->get_error_data() ?: 400 ); }
        global $wpdb;
        $updated = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . posu_appt_table() . ' WHERE id=%d', $id ), ARRAY_A );
        wp_send_json_success( array_merge( $result, posu_appt_card_result( $updated ) ) );
    }
    if ( 'status' !== $op ) { wp_send_json_error( array( 'message' => posu_t( 'Acción no válida.', 'Invalid action.' ) ), 400 ); }
    $status = isset( $_POST['status'] ) && is_string( $_POST['status'] ) ? $_POST['status'] : '';
    if ( ! isset( posu_appt_statuses()[ $status ] ) ) { wp_send_json_error( array( 'message' => posu_t( 'Estado no válido.', 'Invalid status.' ) ), 400 ); }
    global $wpdb;
    $table = posu_appt_table();
    $row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d AND status <> 'holding'", $id ), ARRAY_A );
    if ( ! $row ) { wp_send_json_error( array( 'message' => posu_t( 'No se encontró la cita.', 'Appointment not found.' ) ), 404 ); }
    if ( 'cancelled' === $row['status'] && 'cancelled' !== $status ) { wp_send_json_error( array( 'message' => posu_t( 'Una cita cancelada no se reactiva: realiza una nueva reserva para comprobar disponibilidad.', 'A cancelled appointment cannot be reactivated: create a new booking to check availability.' ) ), 409 ); }
    if ( 'completed' === $status && $row['ends_at'] > gmdate( 'Y-m-d H:i:s' ) ) { wp_send_json_error( array( 'message' => posu_t( 'La cita todavía no ha terminado.', 'The appointment has not ended yet.' ) ), 400 ); }
    // Compare-and-swap prevents a stale admin tab from overwriting a cancellation.
    $change = array( 'status' => $status );
    if ( $status !== $row['status'] ) { $change['status_changed_at'] = gmdate( 'Y-m-d H:i:s' ); }
    $saved = $wpdb->update( $table, $change, array( 'id' => $id, 'status' => $row['status'] ) );
    if ( false === $saved || ( 0 === $saved && $status !== $row['status'] ) ) { wp_send_json_error( array( 'message' => posu_t( 'La cita cambió en otra pestaña. Recarga antes de continuar.', 'This appointment changed in another tab. Reload before continuing.' ) ), 409 ); }
    $updated = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . posu_appt_table() . ' WHERE id=%d', $id ), ARRAY_A );
    wp_send_json_success( posu_appt_card_result( $updated ) );
}
function posu_appt_card_result( $row ) {
    $view = isset( $_POST['booking_view'] ) && is_string( $_POST['booking_view'] ) && in_array( $_POST['booking_view'], array( 'upcoming', 'pending', 'rebook', 'history' ), true ) ? $_POST['booking_view'] : 'upcoming';
    $days = posu_appt_rebook_days( $_POST['rebook_after'] ?? null );
    return array( 'status' => $row['status'], 'card' => posu_appt_booking_card( $row, wp_create_nonce( 'posu_appointment_admin' ), $view, false === $days ? null : $days ) );
}
add_action( 'wp_ajax_posu_appt_admin_save', 'posu_appt_admin_save' );

/** Only this authenticated, nonce-protected route can ignore a booking's own occupancy. */
function posu_appt_admin_availability() {
    if ( 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! posu_appt_can_manage() || ! check_ajax_referer( 'posu_appointment_admin', 'nonce', false ) ) { wp_send_json_error( array( 'message' => posu_t( 'No autorizado o sesión caducada.', 'Not authorized or session expired.' ) ), 403 ); }
    $id = isset( $_GET['booking'] ) && is_scalar( $_GET['booking'] ) ? absint( $_GET['booking'] ) : 0;
    if ( ! posu_feature_enabled( 'elementor_appointments' ) || ! posu_appt_ready() ) { wp_send_json_error( array( 'message' => posu_t( 'Activa la utilidad Citas.', 'Enable the Appointments utility.' ) ), 400 ); }
    global $wpdb;
    $status = $wpdb->get_var( $wpdb->prepare( 'SELECT status FROM ' . posu_appt_table() . ' WHERE id = %d', $id ) );
    if ( ! in_array( $status, array( 'pending', 'confirmed' ), true ) ) { wp_send_json_error( array( 'message' => posu_t( 'Solo puedes cambiar fechas de citas pendientes o confirmadas.', 'Only pending or confirmed appointments can be rescheduled.' ) ), 409 ); }
    posu_appt_availability( $id );
}
add_action( 'wp_ajax_posu_appt_admin_availability', 'posu_appt_admin_availability' );

function posu_appt_reschedule( $id, $value ) {
    if ( ! posu_appt_can_manage() || ! posu_feature_enabled( 'elementor_appointments' ) || ! posu_appt_ready() ) { return new WP_Error( 'forbidden', posu_t( 'No autorizado.', 'Not authorized.' ), 403 ); }
    $owner = posu_appt_lock();
    if ( ! $owner ) { return new WP_Error( 'busy', posu_t( 'La agenda está ocupada. Inténtalo de nuevo.', 'The calendar is busy. Please try again.' ), 409 ); }
    global $wpdb;
    try {
        $row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . posu_appt_table() . ' WHERE id = %d', $id ), ARRAY_A );
        if ( ! $row || ! in_array( $row['status'], array( 'pending', 'confirmed' ), true ) ) { return new WP_Error( 'state', posu_t( 'Solo puedes cambiar fechas de citas pendientes o confirmadas.', 'Only pending or confirmed appointments can be rescheduled.' ), 409 ); }
        $slots = is_string( $value ) && preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/D', $value ) ? posu_appt_available( substr( $value, 0, 10 ), null, $id ) : array();
        if ( ! isset( $slots[ $value ] ) ) { return new WP_Error( 'unavailable', posu_t( 'Esa fecha u hora no está disponible. Elige otra.', 'That date or time is unavailable. Choose another.' ), 409 ); }
        $saved = $wpdb->update( posu_appt_table(), array( 'starts_at' => $slots[ $value ]['start'], 'ends_at' => $slots[ $value ]['end'], 'timezone' => wp_timezone_string(), 'fields' => wp_json_encode( posu_appt_sync_date_field( posu_appt_record_fields( $row ), $value ) ) ), array( 'id' => $id, 'status' => $row['status'], 'starts_at' => $row['starts_at'], 'ends_at' => $row['ends_at'], 'fields' => $row['fields'] ) );
        if ( false === $saved || ( 0 === $saved && ( $slots[ $value ]['start'] !== $row['starts_at'] || $slots[ $value ]['end'] !== $row['ends_at'] || wp_timezone_string() !== $row['timezone'] ) ) ) { return new WP_Error( 'changed', posu_t( 'La cita cambió en otra pestaña. Recarga antes de continuar.', 'This appointment changed in another tab. Reload before continuing.' ), 409 ); }
        $date = new DateTimeImmutable( $slots[ $value ]['start'], new DateTimeZone( 'UTC' ) ); $date = $date->setTimezone( wp_timezone() );
        return array( 'date' => $date->format( 'd/m/Y H:i' ), 'start' => $slots[ $value ]['start'], 'timezone' => wp_timezone_string(), 'status' => $row['status'] );
    } finally { posu_appt_unlock( $owner ); }
}

/** Quarter-hour choices; preserve an existing valid non-quarter-hour endpoint. */
function posu_appt_shift_select( $day, $index, $edge, $selected = '' ) {
    $options = array();
    for ( $minute = 0; $minute < 1440; $minute += 15 ) { $options[] = sprintf( '%02d:%02d', intdiv( $minute, 60 ), $minute % 60 ); }
    if ( $selected && ! in_array( $selected, $options, true ) ) { $options[] = $selected; sort( $options ); }
    echo '<select data-edge="' . esc_attr( $edge ) . '" name="schedule[shifts][' . esc_attr( $day ) . '][' . esc_attr( $index ) . '][' . esc_attr( $edge ) . ']" aria-label="' . esc_attr( posu_t( 'Turno', 'Shift' ) . ' ' . ( (int) $index + 1 ) . ': ' . ( 'start' === $edge ? posu_t( 'Inicio', 'Start' ) : posu_t( 'Fin', 'End' ) ) ) . '"><option value="">—</option>';
    foreach ( $options as $option ) { echo '<option value="' . esc_attr( $option ) . '" ' . selected( $selected, $option, false ) . '>' . esc_html( $option ) . '</option>'; }
    echo '</select>';
}
function posu_appt_shift_row( $day, $index, $start = '', $end = '' ) {
    echo '<div class="posu-appt-shift">';
    posu_appt_shift_select( $day, $index, 'start', $start );
    echo '<span aria-hidden="true">–</span>';
    posu_appt_shift_select( $day, $index, 'end', $end );
    echo '<button type="button" class="button posu-appt-remove-shift" aria-label="' . esc_attr( posu_t( 'Eliminar turno', 'Remove shift' ) ) . '">×</button></div>';
}

function posu_appt_admin_page() {
    if ( ! posu_appt_can_manage() || ! posu_feature_enabled( 'elementor_appointments' ) ) { wp_die( esc_html( posu_t( 'No autorizado.', 'Not authorized.' ) ) ); }
    if ( ! posu_appt_ready() ) { echo '<div class="notice notice-error"><p>' . esc_html( posu_t( 'No se pudieron crear las tablas de la agenda. Revisa la base de datos.', 'Could not create the calendar tables. Check your database.' ) ) . '</p></div>'; return; }
    $settings = posu_appt_settings(); $nonce = wp_create_nonce( 'posu_appointment_admin' );
    $week = array( posu_t( 'Domingo', 'Sunday' ), posu_t( 'Lunes', 'Monday' ), posu_t( 'Martes', 'Tuesday' ), posu_t( 'Miércoles', 'Wednesday' ), posu_t( 'Jueves', 'Thursday' ), posu_t( 'Viernes', 'Friday' ), posu_t( 'Sábado', 'Saturday' ) );
    ?>
    <div class="wrap posu-appointments-admin">
        <div class="posu-appt-heading"><h1><?php echo esc_html( posu_t( 'Citas', 'Appointments' ) ); ?></h1><a class="button posu-appt-logout" href="<?php echo esc_url( wp_logout_url( wp_login_url() ) ); ?>"><?php echo esc_html( posu_appt_site_t( 'Cerrar sesión', 'Log out' ) ); ?></a></div>
        <p class="posu-appt-intro"><?php echo esc_html( posu_t( 'Una agenda para este sitio. Define la disponibilidad y gestiona las solicitudes de tus formularios.', 'One calendar for this site. Set availability and manage requests from your forms.' ) ); ?></p>
        <?php posu_appt_admin_list( $nonce ); ?>
        <p class="description"><?php echo esc_html( posu_t( 'Las reservas quedan pendientes hasta que las confirmes. No se envían avisos adicionales al cambiar estados. Datos privados: acceso de administrador o cuenta autorizada, exportación y borrado por un administrador mediante Herramientas → Datos personales de WordPress. Configura consentimiento y antispam en tu formulario; no recopiles datos clínicos innecesarios.', 'Bookings remain pending until you confirm them. Status changes do not send additional notifications. Private data: administrator or authorized account access, export and erasure by an administrator through WordPress Tools → Personal Data. Configure consent and antispam in your form; do not collect unnecessary clinical data.' ) ); ?></p>
        <div class="posu-appt-guide"><strong><?php echo esc_html( posu_t( 'Conecta un formulario', 'Connect a form' ) ); ?></strong><p><?php echo esc_html( posu_t( 'En el widget Formulario de Elementor, añade un campo de tipo Cita. Solo los formularios con ese campo crean reservas. Nombre, correo y teléfono se detectan automáticamente; puedes indicar sus IDs dentro del campo Cita. Usa un solo campo Cita por formulario.', 'In the Elementor Form widget, add an Appointment field. Only forms with this field create bookings. Name, email and phone are detected automatically; you can map their IDs in the Appointment field. Use one Appointment field per form.' ) ); ?></p><small><?php echo esc_html( posu_t( 'Requiere el widget Formulario de Elementor Pro o una implementación compatible. Las acciones de correo y antispam se configuran en el formulario.', 'Requires the Elementor Pro Form widget or a compatible implementation. Email and antispam actions are configured in the form.' ) ); ?></small></div>
        <?php posu_appt_message_settings(); ?>
        <form id="posu-appt-schedule" data-nonce="<?php echo esc_attr( $nonce ); ?>">
            <div class="posu-appt-settings-grid">
                <div class="posu-appt-settings-column">
                <section class="posu-appt-panel"><h2><?php echo esc_html( posu_t( 'Días y horarios de trabajo', 'Working days and hours' ) ); ?></h2><p><?php echo esc_html( posu_t( 'Elige las horas cada 15 minutos. Hasta cuatro turnos por día; un día vacío permanece cerrado.', 'Choose times every 15 minutes. Up to four shifts per day; an empty day stays closed.' ) ); ?></p>
                <?php foreach ( array( 1, 2, 3, 4, 5, 6, 0 ) as $day ) : ?>
                    <fieldset class="posu-appt-day" data-day="<?php echo (int) $day; ?>"><legend><?php echo esc_html( $week[ $day ] ); ?></legend><div class="posu-appt-shifts"><?php
                        $ranges = posu_appt_intervals( $settings['weekly'][ $day ] ?? '' );
                        if ( ! $ranges ) { posu_appt_shift_row( $day, 0 ); }
                        else { foreach ( $ranges as $index => $range ) { posu_appt_shift_row( $day, $index, sprintf( '%02d:%02d', intdiv( $range[0], 60 ), $range[0] % 60 ), sprintf( '%02d:%02d', intdiv( $range[1], 60 ), $range[1] % 60 ) ); } }
                    ?></div><button type="button" class="button posu-appt-add-shift"><?php echo esc_html( posu_t( '+ Añadir otro turno', '+ Add another shift' ) ); ?></button></fieldset>
                <?php endforeach; ?>
                <template id="posu-appt-shift-template"><?php posu_appt_shift_row( 0, 0 ); ?></template>
                <p class="description"><?php echo esc_html( sprintf( posu_t( 'Todos los horarios usan la zona horaria de WordPress: %s.', 'All times use the WordPress timezone: %s.' ), wp_timezone_string() ) ); ?> <?php if ( ! posu_appt_restricted_user() ) : ?><a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>"><?php echo esc_html( posu_t( 'Revisar zona horaria', 'Review timezone' ) ); ?></a><?php endif; ?></p></section>
                <?php posu_appt_access_panel(); ?>
                </div><div class="posu-appt-settings-column">
                <section class="posu-appt-panel"><h2><?php echo esc_html( posu_t( 'Reglas y fechas bloqueadas', 'Rules and blocked dates' ) ); ?></h2>
                    <div class="posu-appt-rules">
                    <?php foreach ( array( 'duration' => array( posu_t( 'Duración de cada cita', 'Appointment duration' ), 5, 240, posu_t( 'minutos', 'minutes' ) ), 'notice' => array( posu_t( 'Antelación mínima', 'Minimum advance notice' ), 0, 10080, posu_t( 'minutos', 'minutes' ) ), 'horizon' => array( posu_t( 'Permitir reservar hasta', 'Allow booking up to' ), 1, 180, posu_t( 'días en adelante', 'days ahead' ) ) ) as $key => $control ) : ?>
                    <div class="posu-appt-rule"><label for="posu-appt-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $control[0] ); ?></label><div><input id="posu-appt-<?php echo esc_attr( $key ); ?>" name="schedule[<?php echo esc_attr( $key ); ?>]" type="number" min="<?php echo (int) $control[1]; ?>" max="<?php echo (int) $control[2]; ?>" step="1" required value="<?php echo (int) $settings[ $key ]; ?>"> <span><?php echo esc_html( $control[3] ); ?></span></div></div>
                    <?php endforeach; ?>
                    </div>
                    <p class="description"><?php echo esc_html( posu_t( 'La duración vigente también se aplica a la disponibilidad de citas pendientes y confirmadas. No cambia su hora de inicio: revisa posibles solapamientos al ampliarla.', 'The current duration also applies to availability for pending and confirmed appointments. Their start time does not change: review possible overlaps when increasing it.' ) ); ?></p>
                    <h3><?php echo esc_html( posu_t( 'Días en los que no trabajarás', 'Days off' ) ); ?></h3>
                    <p class="description"><?php echo esc_html( posu_t( 'Marca en rojo los días libres. Pulsa de nuevo para desmarcarlos. Los días pasados están desactivados.', 'Mark days off in red. Press again to unmark them. Past days are disabled.' ) ); ?></p>
                    <input type="hidden" id="posu-appt-closed" name="schedule[closed]" value="<?php echo esc_attr( implode( ',', $settings['closed'] ) ); ?>">
                    <div id="posu-appt-closed-calendar"><input type="text" class="posu-appt-calendar-anchor" aria-label="<?php echo esc_attr( posu_t( 'Calendario de días libres', 'Days off calendar' ) ); ?>" tabindex="-1"></div><p id="posu-appt-closed-summary" aria-live="polite"></p>
                    <p class="description"><?php echo esc_html( posu_t( 'Estas fechas prevalecen sobre el horario semanal. Las citas existentes no se cancelan: revísalas en la lista.', 'These dates override the weekly schedule. Existing appointments are not cancelled: review them in the list.' ) ); ?></p>
                <div class="posu-appt-palette"><h2><?php echo esc_html( posu_t( 'Colores del calendario de citas', 'Appointment calendar colors' ) ); ?></h2><p><?php echo esc_html( posu_t( 'Se aplican al calendario del formulario. Vacío: usa el estilo automático.', 'Applied to the form calendar. Empty: uses the automatic style.' ) ); ?></p><div class="posu-appt-colors">
                    <?php foreach ( array( 'border' => posu_t( 'Círculo de fecha disponible', 'Available date circle' ), 'background' => posu_t( 'Background de fecha disponible', 'Available date background' ), 'text' => posu_t( 'Color del número de la fecha', 'Date number color' ), 'calendar_background' => posu_t( 'Background del calendario', 'Calendar background' ) ) as $key => $label ) : $color = $settings['colors'][ $key ] ?? ''; ?>
                    <div class="posu-appt-color"><label for="posu-appt-color-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label><div><input type="color" data-color-picker="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $color ?: '#3852eb' ); ?>" aria-label="<?php echo esc_attr( $label ); ?>"><input type="text" id="posu-appt-color-<?php echo esc_attr( $key ); ?>" data-color="<?php echo esc_attr( $key ); ?>" name="schedule[colors][<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $color ); ?>" placeholder="<?php echo esc_attr( posu_t( 'Automático', 'Automatic' ) ); ?>" pattern="#[a-fA-F0-9]{6}" maxlength="7"><button type="button" class="button posu-appt-color-reset" aria-label="<?php echo esc_attr( posu_t( 'Restablecer', 'Reset' ) . ': ' . $label ); ?>">↺</button></div></div>
                    <?php endforeach; ?></div><div class="posu-appt-color-preview"><span>15</span><small><?php echo esc_html( posu_t( 'Fecha disponible · Vista previa', 'Available date · Preview' ) ); ?></small></div></div>
                    <div class="posu-appt-contact-settings"><h3><?php echo esc_html( posu_t( 'Contacto por WhatsApp', 'WhatsApp contact' ) ); ?></h3><label for="posu-appt-country"><?php echo esc_html( posu_t( 'Código de país para teléfonos locales', 'Country code for local phone numbers' ) ); ?></label><input id="posu-appt-country" name="schedule[whatsapp_country_code]" type="text" inputmode="numeric" pattern="[1-9][0-9]{0,2}" maxlength="3" value="<?php echo esc_attr( $settings['whatsapp_country_code'] ); ?>" placeholder="58" aria-describedby="posu-appt-country-help"><p class="description" id="posu-appt-country-help"><?php echo esc_html( posu_t( 'Solo dígitos, sin +: por ejemplo, 58 para Venezuela o 1 para EE. UU. Vacío: WhatsApp solo estará disponible para números que ya incluyan + o 00 y su código de país. No se envían mensajes automáticamente.', 'Digits only, without +: for example, 58 for Venezuela or 1 for the USA. Empty: WhatsApp is only available for numbers already including + or 00 and their country code. Messages are not sent automatically.' ) ); ?></p></div>
                </section>

                </div>
            </div>
            <div class="posu-appt-save"><p role="status" aria-live="polite" id="posu-appt-save-status"><?php echo esc_html( posu_t( 'Sin cambios pendientes.', 'No unsaved changes.' ) ); ?></p><button type="submit" class="button button-primary" disabled><?php echo esc_html( posu_t( 'Guardar cambios', 'Save changes' ) ); ?></button></div>
        </form>
        <?php if ( posu_appt_can_manage_access() ) : ?><form id="posu-appt-access" data-nonce="<?php echo esc_attr( wp_create_nonce( 'posu_appointment_access' ) ); ?>" data-revision="<?php echo esc_attr( posu_appt_access_revision() ); ?>"></form><?php endif; ?>
        <?php posu_appt_message_dialog(); ?>
    </div>
    <?php
}

/** Explicit field mapping takes precedence; legacy submissions are detected by label. */
function posu_appt_office( $fields ) {
    $fields = is_string( $fields ) ? json_decode( $fields, true ) : $fields;
    if ( ! is_array( $fields ) ) { return ''; }
    foreach ( $fields as $field ) { if ( is_array( $field ) && 'office' === ( $field['role'] ?? '' ) && is_string( $field['value'] ?? null ) ) { return $field['value']; } }
    foreach ( $fields as $field ) {
        if ( ! is_array( $field ) || ! is_string( $field['label'] ?? null ) || ! is_string( $field['value'] ?? null ) ) { continue; }
        if ( preg_match( '/\b(consultorio|consultorios|office|clinic|clinica|location|ubicacion|sede)\b/u', strtolower( remove_accents( $field['label'] ) ) ) ) { return $field['value']; }
    }
    return '';
}

/** No country guessing and no automatic messaging. Keep the original stored phone untouched. */
function posu_appt_whatsapp_url( $phone, $country = '' ) {
    if ( ! is_string( $phone ) || ! preg_match( '/^\s*(?:\+|00)?[\d\s().-]+\s*$/D', $phone ) ) { return ''; }
    $phone = trim( $phone ); $international = str_starts_with( $phone, '+' ) || str_starts_with( $phone, '00' );
    $digits = preg_replace( '/\D/', '', $phone );
    if ( str_starts_with( $phone, '00' ) ) { $digits = substr( $digits, 2 ); }
    if ( ! $international ) {
        if ( ! is_string( $country ) || ! preg_match( '/^[1-9]\d{0,2}$/D', $country ) ) { return ''; }
        // Italy retains its geographic leading zero internationally; common trunk zeros elsewhere do not.
        $digits = $country . ( '39' === $country ? $digits : ltrim( $digits, '0' ) );
    }
    return posu_appt_phone_digits_valid( $digits ) ? 'https://wa.me/' . $digits : '';
}

require_once __DIR__ . '/appointments-list.php';
