<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class POSU_Appointment_Field extends \ElementorPro\Modules\Forms\Fields\Field_Base {
    public function get_type() { return 'posu_appointment'; }
    public function get_name() { return posu_t( 'Cita', 'Appointment' ); }
    public function get_script_depends(): array { return array( 'posu-appointments' ); }
    public function get_style_depends(): array { return array( 'posu-appointments' ); }

    public function render( $item, $item_index, $form ) {
        posu_appt_assets();
        wp_enqueue_style( 'posu-appointments' ); wp_enqueue_script( 'posu-appointments' );
        $id = $form->get_attribute_id( $item );
        $size = $form->get_settings_for_display( 'input_size' );
        $label = $item['field_label'] ?: posu_t( 'Cita', 'Appointment' );
        echo '<div class="posu-appointment" data-posu-appointment>';
        echo '<div class="posu-appointment-date"><input type="text" readonly autocomplete="off" inputmode="none" class="elementor-field elementor-size-' . esc_attr( $size ) . ' elementor-field-textual posu-appointment-date-input" id="' . esc_attr( $id ) . '" aria-label="' . esc_attr( $label ) . '" placeholder="' . esc_attr( $item['placeholder'] ?: posu_t( 'Selecciona fecha y hora', 'Select date and time' ) ) . '">';
        echo '<button type="button" class="posu-appointment-open" aria-label="' . esc_attr( posu_t( 'Abrir calendario de citas', 'Open appointment calendar' ) ) . '"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18M8 15h2M14 15h2"/></svg></button></div>';
        echo '<input type="hidden" class="posu-appointment-value" name="' . esc_attr( $form->get_attribute_name( $item ) ) . '" value="">';
        echo '</div>';
    }

    public function update_controls( $widget ) {
        $data = \ElementorPro\Plugin::elementor()->controls_manager->get_control_from_stack( $widget->get_unique_name(), 'form_fields' );
        if ( is_wp_error( $data ) ) { return; }
        $controls = array();
        foreach ( array( 'name' => posu_t( 'ID del campo de nombre', 'Name field ID' ), 'email' => posu_t( 'ID del campo de correo', 'Email field ID' ), 'phone' => posu_t( 'ID del campo de teléfono', 'Phone field ID' ), 'office' => posu_t( 'ID del campo de consultorio', 'Office field ID' ) ) as $key => $label ) {
            $name = 'posu_appt_' . $key;
            $controls[ $name ] = array( 'name' => $name, 'label' => $label, 'type' => \Elementor\Controls_Manager::TEXT,
                'description' => 'office' === $key ? posu_t( 'Opcional. Indica el ID del campo de consultorio sin #. Vacío: se identifica por su etiqueta en los datos del formulario.', 'Optional. Enter the office field ID without #. Empty: detected from its label in form data.' ) : posu_t( 'Opcional. Vacío: detecta el primer campo del tipo correspondiente. Usa el ID sin #.', 'Optional. Empty: detects the first matching field type. Enter the ID without #.' ),
                'condition' => array( 'field_type' => $this->get_type() ), 'tab' => 'content', 'inner_tab' => 'form_fields_content_tab', 'tabs_wrapper' => 'form_fields_tabs' );
        }
        $data['fields'] = $this->inject_field_controls( $data['fields'], $controls );
        $widget->update_control( 'form_fields', $data );
    }
}
