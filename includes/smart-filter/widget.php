<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Controls_Manager as Controls;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

class POSU_Smart_Filter_Widget extends Widget_Base {
    public function get_name() { return 'posu-smart-filter'; }
    public function get_title() { return 'Smart Filter'; }
    public function get_icon() { return 'eicon-filter'; }
    public function get_categories() { return array( 'posu-suite' ); }
    public function get_keywords() { return array( 'woocommerce', 'filter', 'filtro', 'loop', 'products' ); }
    public function get_style_depends() { return array( 'posu-sf-filter.css' ); }
    public function get_script_depends() { return array( 'posu-sf-filter.js' ); }
    protected function is_dynamic_content(): bool { return true; }

    protected function register_controls() {
        $this->start_controls_section( 'filter_settings', array( 'label' => 'Smart Filter' ) );
        $this->add_control( 'group_id', array(
            'label' => posu_t( 'Grupo de filtros', 'Filter group' ),
            'type' => Controls::SELECT,
            'options' => posu_sf_group_options(),
        ) );
        $this->add_control( 'grid_id', array(
            'type' => Controls::HIDDEN,
        ) );
        $this->add_control( 'grid_target', array(
            'type' => Controls::HIDDEN,
        ) );
        if ( class_exists( '\ElementorPro\Modules\QueryControl\Controls\Template_Query' ) ) {
            $this->add_control( 'loop_template', array(
                'label' => posu_t( 'Plantilla de Loop', 'Loop template' ),
                'type' => \ElementorPro\Modules\QueryControl\Controls\Template_Query::CONTROL_ID,
                'label_block' => true,
                'autocomplete' => array(
                    'object' => \ElementorPro\Modules\QueryControl\Module::QUERY_OBJECT_LIBRARY_TEMPLATE,
                    'query' => array(
                        'post_status' => 'publish',
                        'meta_query' => array( array(
                            'key' => \Elementor\Core\Base\Document::TYPE_META_KEY,
                            'value' => \ElementorPro\Modules\LoopBuilder\Documents\Loop::get_type(),
                            'compare' => 'IN',
                        ) ),
                    ),
                ),
                'description' => posu_t( 'Busca una plantilla guardada en Elementor. El filtro se conecta al Loop Grid de productos que la usa.', 'Search for a saved Elementor template. The filter connects to the product Loop Grid using it.' ),
            ) );
            $this->add_control( 'grid_instance', array(
                'label' => posu_t( 'Cuadrícula que se filtrará', 'Grid to filter' ),
                'type' => 'posu_sf_loop',
                'options' => array( '' => posu_t( 'Selecciona una cuadrícula', 'Select a grid' ) ),
                'condition' => array( 'loop_template!' => '' ),
            ) );
        }
        $this->add_control( 'apply_mode', array(
            'label' => posu_t( 'Aplicar filtros', 'Apply filters' ),
            'type' => Controls::SELECT,
            'default' => 'live',
            'options' => array( 'live' => posu_t( 'Automáticamente (AJAX)', 'Automatically (AJAX)' ), 'manual' => posu_t( 'Con el botón Aplicar (AJAX)', 'With the Apply button (AJAX)' ) ),
        ) );
        $this->add_control( 'show_apply', array(
            'label' => posu_t( 'Mostrar botón Aplicar', 'Show Apply button' ),
            'type' => Controls::SWITCHER, 'return_value' => 'yes', 'default' => 'yes',
            'condition' => array( 'apply_mode' => 'live' ),
        ) );
        $this->add_control( 'show_reset', array(
            'label' => posu_t( 'Mostrar botón Limpiar', 'Show Clear button' ),
            'type' => Controls::SWITCHER, 'return_value' => 'yes', 'default' => 'yes',
            'description' => posu_t( 'Aparece cuando hay algún filtro seleccionado.', 'Appears when a filter is selected.' ),
        ) );
        $this->add_responsive_control( 'action_alignment', array(
            'label' => posu_t( 'Alineación de botones', 'Button alignment' ), 'type' => Controls::SELECT,
            'options' => array(
                'left' => posu_t( 'Izquierda', 'Left' ), 'center' => posu_t( 'Centro', 'Center' ),
                'right' => posu_t( 'Derecha', 'Right' ), 'stretch' => posu_t( 'Ancho completo', 'Full width' ),
            ),
            'selectors_dictionary' => array(
                'left' => 'justify-content: flex-start; --posu-sf-action-flex: 0 1 auto;',
                'center' => 'justify-content: center; --posu-sf-action-flex: 0 1 auto;',
                'right' => 'justify-content: flex-end; --posu-sf-action-flex: 0 1 auto;',
                'stretch' => 'justify-content: flex-start; --posu-sf-action-flex: 1 1 0;',
            ),
            'selectors' => array( '{{WRAPPER}} .posu-sf__actions' => '{{VALUE}}' ),
        ) );
        $this->add_control( 'show_heading', array(
            'label' => posu_t( 'Mostrar título del panel', 'Show panel heading' ),
            'type' => Controls::SWITCHER, 'return_value' => 'yes', 'default' => 'yes',
        ) );
        foreach ( array(
            'active_filters' => posu_t( 'Mostrar filtros activos', 'Show active filters' ),
            'result_count' => posu_t( 'Mostrar contador de resultados', 'Show results count' ),
            'ajax_pagination' => posu_t( 'Paginar el Loop Grid con AJAX', 'Paginate the Loop Grid with AJAX' ),
        ) as $key => $label ) {
            $this->add_control( $key, array( 'label' => $label, 'type' => Controls::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );
        }
        foreach ( array(
            'filter_heading' => array( posu_t( 'Título del panel', 'Panel heading' ), posu_t( 'Filtrar productos', 'Filter products' ) ),
            'all_label' => array( posu_t( 'Etiqueta sin selección', 'No selection label' ), posu_t( 'Todas las opciones', 'All options' ) ),
            'search_placeholder' => array( posu_t( 'Texto del buscador', 'Search placeholder' ), posu_t( 'Buscar productos…', 'Search products…' ) ),
            'apply_label' => array( posu_t( 'Botón Aplicar', 'Apply button' ), posu_t( 'Aplicar', 'Apply' ) ),
            'reset_label' => array( posu_t( 'Botón Limpiar', 'Reset button' ), posu_t( 'Limpiar', 'Clear' ) ),
        ) as $key => list( $label, $default ) ) {
            $this->add_control( $key, array( 'label' => $label, 'type' => Controls::TEXT, 'default' => $default ) );
        }
        $this->end_controls_section();

        $this->style_section( 'panel', posu_t( 'Panel y distribución', 'Panel and layout' ) );
        $this->add_responsive_control( 'field_columns', array(
            'label' => posu_t( 'Columnas de filtros', 'Filter columns' ), 'type' => Controls::SELECT,
            'options' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' ), 'default' => '1', 'mobile_default' => '1',
            'selectors' => array( '{{WRAPPER}} .posu-sf__fields' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ),
        ) );
        $this->size_control( 'field_gap', posu_t( 'Espacio entre filtros', 'Space between filters' ), '.posu-sf__fields', 'gap' );
        $this->size_control( 'action_gap', posu_t( 'Espacio entre botones', 'Space between buttons' ), '.posu-sf__actions', 'gap' );
        $this->dimensions( 'panel_padding', posu_t( 'Relleno', 'Padding' ), '.posu-sf', 'padding' );
        $this->surface( 'panel', '.posu-sf' );
        $this->end_controls_section();

        $this->style_section( 'labels', posu_t( 'Título y etiquetas', 'Heading and labels' ) );
        $this->text_style( 'heading', posu_t( 'Título del panel', 'Panel heading' ), '.posu-sf__heading' );
        $this->size_control( 'heading_spacing', posu_t( 'Espacio debajo del título', 'Space below heading' ), '.posu-sf__heading', 'margin-block-end' );
        $this->text_style( 'legend', posu_t( 'Etiquetas de filtros', 'Filter labels' ), '.posu-sf__field legend' );
        $this->size_control( 'legend_spacing', posu_t( 'Espacio debajo de la etiqueta', 'Space below label' ), '.posu-sf__field legend', 'margin-block-end' );
        $this->end_controls_section();

        $this->style_section( 'fields', posu_t( 'Campos y desplegables', 'Inputs and dropdowns' ) );
        $this->text_style( 'input', posu_t( 'Texto del campo', 'Field text' ), '.posu-sf__input' );
        $this->color( 'placeholder', posu_t( 'Texto de ayuda', 'Placeholder text' ), '.posu-sf__input::placeholder, {{WRAPPER}} .posu-sf__range label', 'color' );
        $this->size_control( 'input_height', posu_t( 'Altura mínima', 'Minimum height' ), '.posu-sf__input', 'min-height' );
        $this->dimensions( 'input_padding', posu_t( 'Relleno', 'Padding' ), '.posu-sf__input', 'padding' );
        $this->surface( 'input', '.posu-sf__input' );
        $this->end_controls_section();

        $this->style_section( 'slider', posu_t( 'Barra de precio', 'Price slider' ) );
        $this->color( 'slider_track', posu_t( 'Color del carril', 'Track color' ), '.posu-sf__slider', '--posu-sf-track' );
        $this->color( 'slider_active', posu_t( 'Color del tramo seleccionado', 'Selected range color' ), '.posu-sf__slider', '--posu-sf-track-active' );
        $this->color( 'slider_thumb', posu_t( 'Color de los tiradores', 'Thumb color' ), '.posu-sf__slider', '--posu-sf-thumb' );
        $this->color( 'slider_thumb_border', posu_t( 'Borde de los tiradores', 'Thumb border' ), '.posu-sf__slider', '--posu-sf-thumb-border' );
        $this->size_control( 'slider_thumb_size', posu_t( 'Tamaño de los tiradores', 'Thumb size' ), '.posu-sf__slider', '--posu-sf-thumb-size' );
        $this->text_style( 'slider_value', posu_t( 'Importes de la barra', 'Slider prices' ), '.posu-sf__slider-value' );
        $this->end_controls_section();

        $this->style_section( 'choices', posu_t( 'Casillas y selección única', 'Checkboxes and radio buttons' ) );
        $this->text_style( 'choice', posu_t( 'Texto de la opción', 'Option text' ), '.posu-sf__choice' );
        $this->color( 'choice_active', posu_t( 'Texto seleccionado', 'Selected text' ), '.posu-sf__choice input:checked ~ .posu-sf__choice-text', 'color' );
        $this->color( 'choice_accent', posu_t( 'Color de selección', 'Selection color' ), '.posu-sf__choice input', 'accent-color' );
        $this->size_control( 'choice_gap', posu_t( 'Espacio entre opciones', 'Space between options' ), '.posu-sf__choices', '--posu-sf-choice-gap' );
        $this->add_responsive_control( 'choice_layout', array(
            'label' => posu_t( 'Distribución', 'Layout' ), 'type' => Controls::SELECT,
            'options' => array( 'column' => posu_t( 'Vertical', 'Vertical' ), 'row' => posu_t( 'En línea', 'Inline' ) ),
            'selectors' => array( '{{WRAPPER}} .posu-sf__choices:not(.is-horizontal):not(.is-vertical)' => 'flex-direction: {{VALUE}};' ),
        ) );
        $this->end_controls_section();

        $this->style_section( 'term_buttons', posu_t( 'Botones de términos', 'Term buttons' ) );
        $this->size_control( 'term_button_column_gap', posu_t( 'Separación horizontal', 'Horizontal gap' ), '.posu-sf__choices.is-buttons', 'column-gap' );
        $this->size_control( 'term_button_row_gap', posu_t( 'Separación vertical', 'Vertical gap' ), '.posu-sf__choices.is-buttons', 'row-gap' );
        $button = '.posu-sf__choices.is-buttons .posu-sf__choice-text';
        $this->text_style( 'term_button', posu_t( 'Texto del botón', 'Button text' ), $button );
        $this->dimensions( 'term_button_padding', posu_t( 'Relleno', 'Padding' ), $button, 'padding' );
        $this->surface( 'term_button', $button );
        $this->color( 'term_button_selected_text', posu_t( 'Texto seleccionado', 'Selected text' ), '.posu-sf__choices.is-buttons input:checked ~ .posu-sf__choice-text', 'color' );
        $this->color( 'term_button_selected_bg', posu_t( 'Fondo seleccionado', 'Selected background' ), '.posu-sf__choices.is-buttons input:checked ~ .posu-sf__choice-text', 'background' );
        $this->color( 'term_button_selected_border', posu_t( 'Borde seleccionado', 'Selected border' ), '.posu-sf__choices.is-buttons input:checked ~ .posu-sf__choice-text', 'border-color' );
        $this->end_controls_section();

        $this->style_section( 'swatches', posu_t( 'Muestras de color', 'Color swatches' ) );
        $this->add_control( 'swatch_shape', array(
            'label' => posu_t( 'Forma', 'Shape' ), 'type' => Controls::SELECT, 'default' => 'circle',
            'options' => array(
                'square' => posu_t( 'Cuadrada', 'Square' ),
                'rounded' => posu_t( 'Redondeada', 'Rounded' ),
                'circle' => posu_t( 'Circular', 'Circle' ),
            ),
            'selectors_dictionary' => array( 'square' => '0', 'rounded' => '6px', 'circle' => '50%' ),
            'selectors' => array( '{{WRAPPER}} .posu-sf__swatch' => 'border-radius: {{VALUE}};' ),
        ) );
        $this->size_control( 'swatch_column_gap', posu_t( 'Separación horizontal', 'Horizontal gap' ), '.posu-sf__choices.is-swatches', '--posu-sf-swatch-column-gap' );
        $this->size_control( 'swatch_row_gap', posu_t( 'Separación vertical', 'Vertical gap' ), '.posu-sf__choices.is-swatches', 'row-gap' );
        $this->size_control( 'swatch_size', posu_t( 'Tamaño de la muestra', 'Swatch size' ), '.posu-sf__choices.is-swatches', '--posu-sf-swatch-size' );
        $this->color( 'swatch_selected', posu_t( 'Borde seleccionado', 'Selected outline' ), '.posu-sf__choices.is-swatches input:checked ~ .posu-sf__swatch', 'outline-color' );
        $this->text_style( 'swatch_tooltip', posu_t( 'Texto del tooltip', 'Tooltip text' ), '.posu-sf__tooltip' );
        $this->color( 'swatch_tooltip_bg', posu_t( 'Fondo del tooltip', 'Tooltip background' ), '.posu-sf__tooltip', 'background' );
        $this->end_controls_section();

        $this->button_style( 'apply', posu_t( 'Botón Aplicar', 'Apply button' ) );
        $this->button_style( 'reset', posu_t( 'Botón Limpiar', 'Reset button' ) );

        $this->style_section( 'status', posu_t( 'Avisos', 'Notices' ) );
        $this->text_style( 'status', posu_t( 'Texto del aviso', 'Notice text' ), '.posu-sf__status' );
        $this->text_style( 'count', posu_t( 'Texto del contador', 'Results count text' ), '.posu-sf__count' );
        $this->add_control( 'chips_heading', array(
            'label' => posu_t( 'Filtros activos', 'Active filters' ), 'type' => Controls::HEADING, 'separator' => 'before',
        ) );
        $this->start_controls_tabs( 'chips_tabs' );
        $this->start_controls_tab( 'chips_normal_tab', array( 'label' => posu_t( 'Normal', 'Normal' ) ) );
        $this->text_style( 'chips', posu_t( 'Texto de filtros activos', 'Active filter text' ), '.posu-sf__chip' );
        $this->color( 'chips_bg', posu_t( 'Fondo de filtros activos', 'Active filter background' ), '.posu-sf__chip', 'background-color' );
        $this->end_controls_tab();
        $this->start_controls_tab( 'chips_hover_tab', array( 'label' => 'Hover' ) );
        $this->color( 'chips_hover_text', posu_t( 'Color del texto', 'Text color' ), '.posu-sf__chip:hover', 'color' );
        $this->color( 'chips_hover_bg', posu_t( 'Color del fondo', 'Background color' ), '.posu-sf__chip:hover', 'background-color' );
        $this->color( 'chips_hover_border', posu_t( 'Color del borde', 'Border color' ), '.posu-sf__chip:hover', 'border-color' );
        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }

    private function style_section( $key, $title ) {
        $this->start_controls_section( 'style_' . $key, array( 'label' => $title, 'tab' => Controls::TAB_STYLE ) );
    }

    private function color( $key, $label, $selector, $property ) {
        $this->add_control( $key, array(
            'label' => $label, 'type' => Controls::COLOR, 'selectors' => array( '{{WRAPPER}} ' . $selector => $property . ': {{VALUE}};' ),
        ) );
    }

    private function text_style( $key, $label, $selector ) {
        $this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => $key . '_typography', 'selector' => '{{WRAPPER}} ' . $selector ) );
        $this->color( $key . '_color', $label, $selector, 'color' );
    }

    private function size_control( $key, $label, $selector, $property ) {
        $this->add_responsive_control( $key, array(
            'label' => $label, 'type' => Controls::SLIDER, 'size_units' => array( 'px', 'em', 'rem' ),
            'range' => array( 'px' => array( 'min' => 0, 'max' => 100 ), 'em' => array( 'min' => 0, 'max' => 6, 'step' => 0.1 ), 'rem' => array( 'min' => 0, 'max' => 6, 'step' => 0.1 ) ),
            'selectors' => array( '{{WRAPPER}} ' . $selector => $property . ': {{SIZE}}{{UNIT}};' ),
        ) );
    }

    private function dimensions( $key, $label, $selector, $property ) {
        $this->add_responsive_control( $key, array(
            'label' => $label, 'type' => Controls::DIMENSIONS, 'size_units' => array( 'px', 'em', 'rem', '%' ),
            'selectors' => array( '{{WRAPPER}} ' . $selector => $property . ': {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
    }

    private function surface( $key, $selector ) {
        $args = array( 'selector' => '{{WRAPPER}} ' . $selector );
        $this->add_group_control( Group_Control_Background::get_type(), $args + array(
            'name' => $key . '_background', 'types' => array( 'classic', 'gradient' ),
            'include' => array( 'background', 'color', 'gradient_notice', 'color_stop', 'color_b', 'color_b_stop', 'gradient_type', 'gradient_angle', 'gradient_position' ),
        ) );
        $this->add_group_control( Group_Control_Border::get_type(), $args + array( 'name' => $key . '_border' ) );
        $this->dimensions( $key . '_radius', posu_t( 'Radio del borde', 'Border radius' ), $selector, 'border-radius' );
        $this->add_group_control( Group_Control_Box_Shadow::get_type(), $args + array( 'name' => $key . '_shadow' ) );
    }

    private function button_style( $key, $title ) {
        $selector = '.posu-sf__' . $key;
        $this->style_section( $key, $title );
        $this->text_style( $key, posu_t( 'Color del texto', 'Text color' ), $selector );
        $this->dimensions( $key . '_padding', posu_t( 'Relleno', 'Padding' ), $selector, 'padding' );
        $this->surface( $key, $selector );
        $this->color( $key . '_hover_text', posu_t( 'Texto al pasar el cursor', 'Hover text' ), $selector . ':hover', 'color' );
        $this->color( $key . '_hover_background', posu_t( 'Fondo al pasar el cursor', 'Hover background' ), $selector . ':hover', 'background' );
        $this->color( $key . '_hover_border', posu_t( 'Borde al pasar el cursor', 'Hover border' ), $selector . ':hover', 'border-color' );
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $id = absint( $settings['group_id'] ?? 0 );
        $rows = posu_sf_group( $id );
        if ( $rows ) {
            posu_sf_form( $id, $rows, $settings );
        } elseif ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
            echo '<p>' . esc_html( posu_t( 'Publica un grupo con filtros en Smart Filter y selecciónalo aquí.', 'Publish a group with filters in Smart Filter and select it here.' ) ) . '</p>';
        }
    }
}
