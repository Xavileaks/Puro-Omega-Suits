<?php
/** Controles nativos de Elementor, aislados por instancia del widget. */
if ( ! defined( 'ABSPATH' ) || ! class_exists( '\Elementor\Widget_Base' ) ) { exit; }

abstract class POSU_Wishlist_Widget extends \Elementor\Widget_Base {
    public function get_categories() { return array( 'posu-suite' ); }
    public function get_keywords() { return array( 'wishlist', 'desires', 'deseos', 'heart', 'woocommerce', 'puro omega suits' ); }
    public function get_style_depends() { return array( 'posu-wishlist' ); }
    public function get_script_depends() { return array( 'posu-wishlist' ); }
    protected function is_dynamic_content(): bool { return true; }
    protected function editing() { return \Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode(); }
    protected function section( $id, $label, $style = false ) {
        $this->start_controls_section( $id, array( 'label' => $label, 'tab' => $style ? \Elementor\Controls_Manager::TAB_STYLE : \Elementor\Controls_Manager::TAB_CONTENT ) );
    }
    protected function text( $id, $label, $default ) {
        $this->add_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::TEXT, 'default' => $default, 'label_block' => true, 'dynamic' => array( 'active' => true ) ) );
    }
    protected function toggle( $id, $label, $default = 'yes' ) {
        $this->add_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => $default, 'return_value' => 'yes' ) );
    }
    protected function icon_control( $id, $label, $icon = 'fas fa-heart', $library = 'fa-solid' ) {
        $this->add_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::ICONS, 'default' => array( 'value' => $icon, 'library' => $library ) ) );
    }
    protected function alignment( $id, $label, $selector, $property = 'text-align' ) {
        $choices = array(
            'left' => array( 'title' => posu_t( 'Izquierda', 'Left' ), 'icon' => 'eicon-text-align-left' ),
            'center' => array( 'title' => posu_t( 'Centro', 'Center' ), 'icon' => 'eicon-text-align-center' ),
            'right' => array( 'title' => posu_t( 'Derecha', 'Right' ), 'icon' => 'eicon-text-align-right' ),
        );
        $control = array( 'label' => $label, 'type' => \Elementor\Controls_Manager::CHOOSE, 'options' => $choices, 'selectors' => array( $selector => $property . ': {{VALUE}};' ) );
        if ( 'justify-content' === $property ) { $control['selectors_dictionary'] = array( 'left' => 'flex-start', 'center' => 'center', 'right' => 'flex-end' ); }
        $this->add_responsive_control( $id, $control );
    }
    protected function color( $id, $label, $selector, $property = 'color' ) {
        $this->add_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array( $selector => $property . ': {{VALUE}};' ) ) );
    }
    protected function dimensions( $id, $label, $selector, $property = 'padding', $units = array( 'px', 'em', '%' ) ) {
        $this->add_responsive_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::DIMENSIONS, 'size_units' => $units,
            'selectors' => array( $selector => $property . ': {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
    }
    protected function slider( $id, $label, $selector, $css, $min = 0, $max = 200, $default = null, $units = array( 'px' ) ) {
        $control = array( 'label' => $label, 'type' => \Elementor\Controls_Manager::SLIDER, 'size_units' => $units,
            'range' => array( 'px' => array( 'min' => $min, 'max' => $max ), '%' => array( 'min' => $min, 'max' => $max ) ), 'selectors' => array( $selector => $css ) );
        if ( null !== $default ) { $control['default'] = array( 'size' => $default, 'unit' => 'px' ); }
        $this->add_responsive_control( $id, $control );
    }
    protected function typography( $id, $selector ) {
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array( 'name' => $id, 'selector' => $selector ) );
    }
    protected function border( $id, $selector ) {
        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), array( 'name' => $id, 'selector' => $selector ) );
        $this->dimensions( $id . '_radius', posu_t( 'Redondeo', 'Border radius' ), $selector, 'border-radius' );
    }
    protected function surface( $id, $selector, $type = true ) {
        if ( $type ) { $this->typography( $id . '_typography', $selector ); }
        $this->color( $id . '_color', posu_t( 'Color', 'Color' ), $selector );
        $this->color( $id . '_background', posu_t( 'Fondo', 'Background' ), $selector, 'background-color' );
        $this->dimensions( $id . '_padding', 'Padding', $selector );
        $this->border( $id . '_border', $selector );
    }
    protected function states( $id, $selector, $added = false ) {
        $this->start_controls_tabs( $id . '_states' );
        foreach ( array( 'normal' => posu_t( 'Normal', 'Normal' ), 'hover' => 'Hover' ) + ( $added ? array( 'added' => posu_t( 'Añadido', 'Added' ) ) : array() ) as $state => $label ) {
            $this->start_controls_tab( $id . '_' . $state . '_tab', array( 'label' => $label ) );
            $target = 'normal' === $state ? $selector : $selector . ( 'hover' === $state ? ':hover' : '.is-added' );
            $this->color( $id . '_' . $state . '_color', posu_t( 'Color del texto / icono', 'Text / icon color' ), $target );
            $this->color( $id . '_' . $state . '_bg', posu_t( 'Fondo', 'Background' ), $target, 'background-color' );
            $this->color( $id . '_' . $state . '_border', posu_t( 'Color del borde', 'Border color' ), $target, 'border-color' );
            $this->end_controls_tab();
        }
        $this->end_controls_tabs();
    }
    protected function icon_markup( $icon, $class = 'posu-wl-glyph' ) {
        if ( empty( $icon['value'] ) ) { return; }
        // An empty flex item would still reserve the icon/text gap.
        ob_start();
        \Elementor\Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) );
        $markup = ob_get_clean();
        if ( '' === trim( $markup ) ) { return; }
        echo '<span class="' . esc_attr( $class ) . '" aria-hidden="true">';
        // Trusted markup from Elementor's native icon/SVG renderer.
        echo $markup;
        echo '</span>';
    }
    protected function root_attributes( $settings, $type ) {
        echo ' class="posu-wl posu-wl-' . esc_attr( $type ) . '" data-posu-wl="' . esc_attr( $type ) . '"';
        if ( $this->editing() ) { echo ' data-posu-wl-editor="1"'; }
    }
}

class POSU_Wishlist_Table_Widget extends POSU_Wishlist_Widget {
    public function get_name() { return 'posu-wishlist-table'; }
    public function get_title() { return 'Wishlist — ' . posu_t( 'Tabla', 'Table' ); }
    public function get_icon() { return 'eicon-table'; }
    protected function register_controls() {
        $this->section( 'content', posu_t( 'Lista y columnas', 'List and columns' ) );
        $this->text( 'title', posu_t( 'Título', 'Title' ), posu_t( 'Mi lista de deseos', 'My wishlist' ) );
        $this->add_control( 'title_tag', array( 'label' => posu_t( 'Etiqueta HTML', 'HTML tag' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'h2', 'options' => array_combine( array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ), array( 'H1', 'H2', 'H3', 'H4', 'H5', 'H6', 'div' ) ) ) );
        $this->toggle( 'show_heading', posu_t( 'Encabezados de tabla', 'Table headings' ) );
        foreach ( array( 'image' => posu_t( 'Foto', 'Image' ), 'select' => posu_t( 'Selección', 'Selection' ), 'date' => posu_t( 'Fecha', 'Date' ), 'stock' => posu_t( 'Disponibilidad', 'Stock' ) ) as $id => $label ) { $this->toggle( 'show_' . $id, $label ); }
        foreach ( array( 'name_heading' => array( 'Producto', 'Product name' ), 'price_heading' => array( 'Precio', 'Unit price' ), 'date_heading' => array( 'Fecha añadida', 'Date added' ), 'stock_heading' => array( 'Disponibilidad', 'Stock status' ), 'actions_heading' => array( 'Acciones', 'Actions' ) ) as $id => $label ) { $this->text( $id, posu_t( $label[0], $label[1] ), posu_t( $label[0], $label[1] ) ); }
        $this->end_controls_section();
        $this->section( 'content_actions', posu_t( 'Botones y eliminación', 'Buttons and removal' ) );
        $this->text( 'cart_text', posu_t( 'Añadir al carrito', 'Add to cart' ), posu_t( 'Añadir al carrito', 'Add to cart' ) );
        $this->text( 'options_text', posu_t( 'Elegir opciones', 'Select options' ), posu_t( 'Elegir opciones', 'Select options' ) );
        $this->text( 'view_text', posu_t( 'Ver producto', 'View product' ), posu_t( 'Ver producto', 'View product' ) );
        $this->toggle( 'show_bulk', posu_t( 'Botones de selección / añadir todos', 'Selected / add-all buttons' ) );
        $this->text( 'selected_text', posu_t( 'Añadir seleccionados', 'Add selected' ), posu_t( 'Añadir seleccionados al carrito', 'Add selected to cart' ) );
        $this->text( 'all_text', posu_t( 'Añadir todos', 'Add all' ), posu_t( 'Añadir todos al carrito', 'Add all to cart' ) );
        $this->icon_control( 'remove_icon', posu_t( 'Icono de eliminar', 'Remove icon' ), 'fas fa-times' );
        $this->icon_control( 'cart_icon', posu_t( 'Icono del botón', 'Button icon' ), 'fas fa-shopping-cart' );
        $this->icon_control( 'stock_icon', posu_t( 'Icono disponible', 'In-stock icon' ), 'fas fa-check' );
        $this->icon_control( 'unavailable_icon', posu_t( 'Icono agotado', 'Out-of-stock icon' ), 'fas fa-times' );
        $this->text( 'stock_text', posu_t( 'Texto disponible', 'In-stock text' ), posu_t( 'Disponible', 'In stock' ) );
        $this->text( 'unavailable_text', posu_t( 'Texto agotado', 'Out-of-stock text' ), posu_t( 'Agotado', 'Out of stock' ) );
        $this->end_controls_section();
        $this->section( 'content_sharing', posu_t( 'Compartir', 'Sharing' ) );
        $this->toggle( 'show_share', posu_t( 'Mostrar compartir', 'Show sharing' ) );
        $this->text( 'share_text', posu_t( 'Texto', 'Text' ), posu_t( 'Compartir en', 'Share on' ) );
        $this->add_control( 'share_help', array( 'type' => \Elementor\Controls_Manager::RAW_HTML, 'raw' => esc_html( posu_t( 'Compartir crea un enlace público de solo lectura. No muestra datos de la cuenta. Configura la página de Wishlist en la suite.', 'Sharing creates a public read-only link. Account details are not exposed. Configure the Wishlist page in the suite.' ) ) ) );
        $repeater = new \Elementor\Repeater();
        $networks = array( 'facebook' => 'Facebook', 'x' => 'X / Twitter', 'pinterest' => 'Pinterest', 'whatsapp' => 'WhatsApp', 'telegram' => 'Telegram', 'linkedin' => 'LinkedIn', 'reddit' => 'Reddit', 'email' => 'Email', 'copy' => posu_t( 'Copiar enlace', 'Copy link' ) );
        $repeater->add_control( 'network', array( 'label' => posu_t( 'Servicio', 'Service' ), 'type' => \Elementor\Controls_Manager::SELECT, 'options' => $networks, 'default' => 'copy' ) );
        $repeater->add_control( 'label', array( 'label' => posu_t( 'Nombre accesible', 'Accessible name' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => posu_t( 'Copiar enlace', 'Copy link' ) ) );
        $repeater->add_control( 'icon', array( 'label' => posu_t( 'Icono', 'Icon' ), 'type' => \Elementor\Controls_Manager::ICONS, 'default' => array( 'value' => 'fas fa-copy', 'library' => 'fa-solid' ) ) );
        foreach ( array( 'color' => array( 'Color', 'Color', '', 'color' ), 'background' => array( 'Fondo', 'Background', '', 'background-color' ), 'hover_color' => array( 'Color hover', 'Hover color', ':hover', 'color' ), 'hover_background' => array( 'Fondo hover', 'Hover background', ':hover', 'background-color' ) ) as $key => $style ) {
            $repeater->add_control( $key, array( 'label' => posu_t( $style[0], $style[1] ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .posu-wl-share-button{{CURRENT_ITEM}}' . $style[2] => $style[3] . ': {{VALUE}};' ) ) );
        }
        $default = array();
        foreach ( array( 'facebook' => 'facebook-f', 'x' => 'twitter', 'pinterest' => 'pinterest-p', 'whatsapp' => 'whatsapp', 'telegram' => 'telegram-plane', 'linkedin' => 'linkedin-in', 'reddit' => 'reddit-alien', 'copy' => 'copy', 'email' => 'envelope' ) as $network => $icon ) {
            $brand = ! in_array( $network, array( 'copy', 'email' ), true );
            $default[] = array( 'network' => $network, 'label' => $networks[ $network ], 'icon' => array( 'value' => ( $brand ? 'fab' : 'fas' ) . ' fa-' . $icon, 'library' => $brand ? 'fa-brands' : 'fa-solid' ) );
        }
        $this->add_control( 'share_icons', array( 'label' => posu_t( 'Servicios e iconos', 'Services and icons' ), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'default' => $default, 'title_field' => '{{{ label }}}' ) );
        $this->end_controls_section();
        $this->section( 'content_empty', posu_t( 'Lista vacía', 'Empty list' ) );
        $this->text( 'empty_text', posu_t( 'Mensaje', 'Message' ), posu_t( 'Aún no has guardado productos.', 'You have not saved any products yet.' ) );
        $this->text( 'shop_text', posu_t( 'Botón de tienda', 'Shop button' ), posu_t( 'Explorar la tienda', 'Explore the shop' ) );
        $this->end_controls_section();

        $this->section( 'style_container', posu_t( 'Caja', 'Container' ), true );
        $this->surface( 'container', '{{WRAPPER}} .posu-wl-table' );
        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), array( 'name' => 'container_shadow', 'selector' => '{{WRAPPER}} .posu-wl-table' ) );
        $this->end_controls_section();
        $this->section( 'style_table', posu_t( 'Tabla y tarjetas', 'Table and cards' ), true );
        $this->dimensions( 'table_radius', posu_t( 'Redondeo de la tabla', 'Table border radius' ), '{{WRAPPER}} .posu-wl-table', '--posu-wl-table-radius' );
        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), array( 'name' => 'table_frame_border', 'selector' => '{{WRAPPER}} .posu-wl-table-frame' ) );
        $this->dimensions( 'card_padding', posu_t( 'Padding de tarjetas (tablet y móvil)', 'Card padding (tablet and mobile)' ), '{{WRAPPER}} .posu-wl-table', '--posu-wl-card-padding' );
        $this->slider( 'card_gap', posu_t( 'Separación de tarjetas (tablet y móvil)', 'Card gap (tablet and mobile)' ), '{{WRAPPER}} .posu-wl-table', '--posu-wl-card-gap: {{SIZE}}{{UNIT}};', 0, 80 );
        $this->end_controls_section();
        $this->section( 'style_title', posu_t( 'Título', 'Title' ), true );
        $this->typography( 'title_typography', '{{WRAPPER}} .posu-wl-title' );
        $this->color( 'title_color', posu_t( 'Color', 'Color' ), '{{WRAPPER}} .posu-wl-title' );
        $this->alignment( 'title_align', posu_t( 'Alineación', 'Alignment' ), '{{WRAPPER}} .posu-wl-title' );
        $this->dimensions( 'title_margin', posu_t( 'Margen', 'Margin' ), '{{WRAPPER}} .posu-wl-title', 'margin' );
        $this->end_controls_section();
        $this->section( 'style_headers', posu_t( 'Encabezados', 'Headings' ), true );
        $this->surface( 'header', '{{WRAPPER}} .posu-wl-grid th' );
        $this->end_controls_section();
        $this->section( 'style_rows', posu_t( 'Filas y celdas', 'Rows and cells' ), true );
        $this->surface( 'cells', '{{WRAPPER}} .posu-wl-grid td' );
        // Mobile separators reuse the cell border color without boxing each cell.
        $this->update_control( 'cells_border_color', array( 'selectors' => array( '{{WRAPPER}} .posu-wl-grid td' => 'border-color: {{VALUE}};', '{{WRAPPER}} .posu-wl-table' => '--posu-wl-cell-line: {{VALUE}};' ) ) );
        // Reuse the saved colors for the entire responsive card, not separate cell boxes.
        $this->update_control( 'cells_background', array( 'selectors' => array( '{{WRAPPER}} .posu-wl-grid td' => '--posu-wl-cell-surface: {{VALUE}};', '{{WRAPPER}} .posu-wl-grid tbody tr' => '--posu-wl-row-surface: {{VALUE}};' ) ) );
        $this->color( 'row_alt', posu_t( 'Fondo alterno', 'Alternate background' ), '{{WRAPPER}} .posu-wl-grid tbody tr:nth-child(even)', '--posu-wl-row-alt' );
        $this->color( 'row_hover', posu_t( 'Fondo hover', 'Hover background' ), '{{WRAPPER}} .posu-wl-grid tbody tr:hover', '--posu-wl-row-hover' );
        $this->slider( 'row_height', posu_t( 'Altura mínima de filas', 'Minimum row height' ), '{{WRAPPER}} .posu-wl-grid tbody tr', 'height: {{SIZE}}{{UNIT}};', 0, 250 );
        $this->color( 'check_color', posu_t( 'Color de selección', 'Checkbox color' ), '{{WRAPPER}} .posu-wl-grid input[type="checkbox"]', 'accent-color' );
        $this->end_controls_section();
        foreach ( array( 'name' => posu_t( 'Nombre del producto', 'Product name' ), 'price' => posu_t( 'Precio', 'Price' ), 'date' => posu_t( 'Fecha', 'Date' ), 'stock' => posu_t( 'Disponibilidad', 'Stock' ), 'actions' => posu_t( 'Columna de botones', 'Button column' ) ) as $column => $label ) {
            $selector = '{{WRAPPER}} .posu-wl-col-' . $column;
            $this->section( 'style_col_' . $column, $label, true );
            $this->alignment( $column . '_align', posu_t( 'Alineación', 'Alignment' ), $selector );
            $this->typography( $column . '_typography', $selector . ' [data-posu-wl-field]' );
            $this->color( $column . '_color', posu_t( 'Color', 'Color' ), $selector . ' [data-posu-wl-field]' );
            $this->dimensions( $column . '_padding', 'Padding', $selector );
            $this->slider( $column . '_width', posu_t( 'Ancho', 'Width' ), $selector, 'width: {{SIZE}}{{UNIT}};', 0, 800, null, array( 'px', '%' ) );
            if ( 'name' === $column ) {
                $this->color( 'name_hover', posu_t( 'Color hover', 'Hover color' ), $selector . ' a:hover' );
                $this->add_control( 'variation_style_heading', array( 'label' => posu_t( 'Opciones de la variación', 'Variation options' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ) );
                // Reuse the previous typography size IDs so saved responsive sizes survive.
                $this->slider( 'variation_typography_font_size', posu_t( 'Tamaño de fuente', 'Font size' ), $selector . ' .posu-wl-variation', 'font-size: {{SIZE}}{{UNIT}};', 0, 200, null, array( 'px', 'em', 'rem' ) );
                $this->color( 'variation_color', posu_t( 'Color de la variación', 'Variation color' ), $selector . ' .posu-wl-variation' );
            }
            if ( 'stock' === $column ) {
                $this->color( 'stock_available', posu_t( 'Disponible', 'Available' ), '{{WRAPPER}} .posu-wl-stock.is-available' );
                $this->color( 'stock_unavailable', posu_t( 'Agotado', 'Unavailable' ), '{{WRAPPER}} .posu-wl-stock.is-unavailable' );
            }
            $this->end_controls_section();
        }
        $this->section( 'style_image', posu_t( 'Foto', 'Image' ), true );
        $this->slider( 'image_size', posu_t( 'Tamaño', 'Size' ), '{{WRAPPER}} .posu-wl-image', 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};', 20, 300, 74 );
        $this->update_control( 'image_size', array( 'selectors' => array( '{{WRAPPER}} .posu-wl-image' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};', '{{WRAPPER}} .posu-wl-table' => '--posu-wl-image-size: {{SIZE}}{{UNIT}};' ) ) );
        $this->add_control( 'image_shape', array( 'label' => posu_t( 'Forma', 'Shape' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'square', 'options' => array( 'square' => posu_t( 'Cuadrada', 'Square' ), 'rounded' => posu_t( 'Bordes redondeados', 'Rounded corners' ), 'circle' => posu_t( 'Redonda', 'Circle' ) ), 'selectors_dictionary' => array( 'square' => '0', 'rounded' => '12px', 'circle' => '50%' ), 'selectors' => array( '{{WRAPPER}} .posu-wl-image' => 'border-radius: {{VALUE}};' ) ) );
        $this->add_control( 'image_fit', array( 'label' => posu_t( 'Ajuste', 'Fit' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'contain', 'options' => array( 'contain' => posu_t( 'Contener', 'Contain' ), 'cover' => posu_t( 'Cubrir', 'Cover' ) ), 'selectors' => array( '{{WRAPPER}} .posu-wl-image' => 'object-fit: {{VALUE}};' ) ) );
        $this->surface( 'image', '{{WRAPPER}} .posu-wl-image', false );
        $this->end_controls_section();
        $this->section( 'style_remove', posu_t( 'Eliminar', 'Remove' ), true );
        $this->slider( 'remove_size', posu_t( 'Tamaño del icono', 'Icon size' ), '{{WRAPPER}} .posu-wl-remove', 'font-size: {{SIZE}}{{UNIT}};', 8, 80, 16 );
        $this->dimensions( 'remove_padding', 'Padding', '{{WRAPPER}} .posu-wl-remove' );
        $this->slider( 'remove_min_size', posu_t( 'Tamaño mínimo (opcional)', 'Minimum size (optional)' ), '{{WRAPPER}} .posu-wl-remove', 'min-width: {{SIZE}}{{UNIT}}; min-height: {{SIZE}}{{UNIT}};', 0, 120 );
        $this->border( 'remove_border', '{{WRAPPER}} .posu-wl-remove' );
        $this->states( 'remove', '{{WRAPPER}} .posu-wl-remove' );
        $this->end_controls_section();
        foreach ( array( 'row_button' => array( posu_t( 'Botones de producto', 'Product buttons' ), '{{WRAPPER}} .posu-wl-row-action' ), 'bulk' => array( posu_t( 'Botones inferiores', 'Bottom buttons' ), '{{WRAPPER}} .posu-wl-bulk-button' ), 'share' => array( posu_t( 'Iconos de compartir', 'Sharing icons' ), '{{WRAPPER}} .posu-wl-share-button' ) ) as $id => $style ) {
            $this->section( 'style_' . $id, $style[0], true );
            $this->typography( $id . '_typography', $style[1] );
            $this->dimensions( $id . '_padding', 'Padding', $style[1] );
            $this->slider( $id . '_min_height', posu_t( 'Altura mínima (opcional)', 'Minimum height (optional)' ), $style[1], 'min-height: {{SIZE}}{{UNIT}};', 0, 180 );
            $this->border( $id . '_border', $style[1] );
            $this->slider( $id . '_icon_size', posu_t( 'Tamaño del icono', 'Icon size' ), $style[1] . ' .posu-wl-glyph', 'font-size: {{SIZE}}{{UNIT}};', 8, 80 );
            $this->states( $id, $style[1] );
            $this->end_controls_section();
        }
        $this->section( 'style_footer', posu_t( 'Espacios y alineación inferiores', 'Bottom spacing and alignment' ), true );
        foreach ( array( 'bulk' => '.posu-wl-bulk', 'share' => '.posu-wl-share' ) as $id => $selector ) {
            $this->alignment( $id . '_align', ucfirst( $id ), '{{WRAPPER}} ' . $selector, 'justify-content' );
            $this->dimensions( $id . '_area_padding', 'Padding ' . $id, '{{WRAPPER}} ' . $selector );
            $this->slider( $id . '_gap', posu_t( 'Separación', 'Gap' ) . ' ' . $id, '{{WRAPPER}} ' . $selector, 'gap: {{SIZE}}{{UNIT}};', 0, 80 );
        }
        $this->typography( 'share_label_typography', '{{WRAPPER}} .posu-wl-share-label' );
        $this->color( 'share_label_color', posu_t( 'Color del texto compartir', 'Share label color' ), '{{WRAPPER}} .posu-wl-share-label' );
        $this->end_controls_section();
        $this->section( 'style_empty', posu_t( 'Lista vacía y mensajes', 'Empty list and messages' ), true );
        $this->typography( 'empty_typography', '{{WRAPPER}} .posu-wl-empty' );
        $this->color( 'empty_color', posu_t( 'Color', 'Color' ), '{{WRAPPER}} .posu-wl-empty' );
        $this->dimensions( 'empty_padding', 'Padding', '{{WRAPPER}} .posu-wl-empty' );
        $this->typography( 'status_typography', '{{WRAPPER}} .posu-wl-status' );
        $this->color( 'status_color', posu_t( 'Color de mensajes', 'Message color' ), '{{WRAPPER}} .posu-wl-status' );
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $columns = array();
        if ( 'yes' === $s['show_select'] ) { $columns['select'] = ''; }
        $columns['remove'] = '';
        if ( 'yes' === $s['show_image'] ) { $columns['image'] = ''; }
        $columns['name'] = $s['name_heading']; $columns['price'] = $s['price_heading'];
        foreach ( array( 'date', 'stock' ) as $key ) { if ( 'yes' === $s[ 'show_' . $key ] ) { $columns[ $key ] = $s[ $key . '_heading' ]; } }
        $columns['actions'] = $s['actions_heading'];
        $labels = array();
        foreach ( array( 'cart', 'options', 'view', 'stock', 'unavailable' ) as $key ) { $labels[ $key ] = $s[ $key . '_text' ]; }
        echo '<section'; $this->root_attributes( $s, 'table' );
        echo ' data-posu-wl-labels="' . esc_attr( wp_json_encode( $labels ) ) . '"';
        echo ' data-posu-wl-image="' . esc_attr( $s['show_image'] ) . '"';
        if ( $this->editing() ) {
            $preview = array();
            foreach ( wc_get_products( array( 'limit' => 3, 'status' => 'publish' ) ) as $product ) {
                $id = $product->get_id();
                if ( $product->is_type( 'variable' ) ) {
                    foreach ( array_slice( $product->get_children(), 0, 10 ) as $child ) {
                        if ( posu_wishlist_product( $child ) ) { $id = $child; break; }
                    }
                }
                $preview[] = array( 'id' => $id, 'added' => time() );
            }
            echo ' data-posu-wl-preview="' . esc_attr( wp_json_encode( posu_wishlist_payload( $preview ) ) ) . '"';
        }
        echo '>';
        if ( $s['title'] ) { $tag = in_array( $s['title_tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ), true ) ? $s['title_tag'] : 'h2'; echo '<' . $tag . ' class="posu-wl-title">' . esc_html( $s['title'] ) . '</' . $tag . '>'; }
        echo '<p class="posu-wl-status" role="status" aria-live="polite"></p>';
        echo '<div class="posu-wl-empty" hidden><p>' . esc_html( $s['empty_text'] ) . '</p><a class="posu-wl-row-action" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html( $s['shop_text'] ) . '</a></div>';
        echo '<div class="posu-wl-data" aria-busy="true"><div class="posu-wl-table-frame"><table class="posu-wl-grid" role="table"><caption class="posu-wl-sr">' . esc_html( $s['title'] ?: posu_t( 'Lista de deseos', 'Wishlist' ) ) . '</caption>';
        if ( 'yes' === $s['show_heading'] ) {
            echo '<thead role="rowgroup"><tr role="row">';
            foreach ( $columns as $key => $label ) {
                echo '<th role="columnheader" scope="col" class="posu-wl-col-' . esc_attr( $key ) . '">';
                if ( 'select' === $key ) { echo '<label class="posu-wl-check"><input type="checkbox" data-posu-wl-select-all><span class="posu-wl-sr">' . esc_html( posu_t( 'Seleccionar todos', 'Select all' ) ) . '</span></label>'; }
                else { echo $label ? esc_html( $label ) : '<span class="posu-wl-sr">' . esc_html( 'image' === $key ? posu_t( 'Foto', 'Image' ) : posu_t( 'Eliminar', 'Remove' ) ) . '</span>'; }
                echo '</th>';
            }
            echo '</tr></thead>';
        }
        echo '<tbody role="rowgroup"></tbody></table></div></div><template data-posu-wl-row><tr role="row">';
        foreach ( $columns as $key => $label ) {
            echo '<td role="cell" class="posu-wl-col-' . esc_attr( $key ) . '" data-label="' . esc_attr( $label ) . '">';
            switch ( $key ) {
                case 'select': echo '<label class="posu-wl-check"><input type="checkbox" data-posu-wl-select><span class="posu-wl-sr" data-posu-wl-select-label></span></label>'; break;
                case 'remove': echo '<button type="button" class="posu-wl-remove" data-posu-wl-remove>'; $this->icon_markup( $s['remove_icon'] ); echo '</button>'; break;
                case 'image': echo '<a data-posu-wl-link><img class="posu-wl-image" width="74" height="74" loading="lazy" decoding="async" alt=""></a>'; break;
                case 'name': echo '<a class="posu-wl-product-name" data-posu-wl-field="name" data-posu-wl-link><span data-posu-wl-name-text></span><span class="posu-wl-variation" data-posu-wl-variation hidden></span></a>'; break;
                case 'stock': echo '<span class="posu-wl-stock" data-posu-wl-field="stock">'; $this->icon_markup( $s['stock_icon'], 'posu-wl-glyph posu-wl-stock-in' ); $this->icon_markup( $s['unavailable_icon'], 'posu-wl-glyph posu-wl-stock-out' ); echo '<span data-posu-wl-stock-text></span></span>'; break;
                case 'actions': echo '<button class="posu-wl-row-action" type="button" data-posu-wl-cart-row>'; $this->icon_markup( $s['cart_icon'] ); echo '<span data-posu-wl-action-text></span></button>'; break;
                default: echo '<span data-posu-wl-field="' . esc_attr( $key ) . '"></span>';
            }
            echo '</td>';
        }
        echo '</tr></template>';
        if ( 'yes' === $s['show_bulk'] ) { echo '<div class="posu-wl-bulk"><button type="button" class="posu-wl-bulk-button" data-posu-wl-cart-selected>' . esc_html( $s['selected_text'] ) . '</button><button type="button" class="posu-wl-bulk-button" data-posu-wl-cart-all>' . esc_html( $s['all_text'] ) . '</button></div>'; }
        if ( 'yes' === $s['show_share'] ) {
            echo '<div class="posu-wl-share"><span class="posu-wl-share-label">' . esc_html( $s['share_text'] ) . '</span>';
            foreach ( (array) $s['share_icons'] as $share ) {
                if ( ! in_array( $share['network'] ?? '', array( 'facebook', 'x', 'pinterest', 'whatsapp', 'telegram', 'linkedin', 'reddit', 'email', 'copy' ), true ) ) { continue; }
                echo '<button type="button" class="posu-wl-share-button elementor-repeater-item-' . esc_attr( $share['_id'] ?? '' ) . '" data-posu-wl-share="' . esc_attr( $share['network'] ) . '" aria-label="' . esc_attr( $share['label'] ) . '" title="' . esc_attr( $share['label'] ) . '">'; $this->icon_markup( $share['icon'] ); echo '</button>';
            }
            echo '</div>';
        }
        echo '<noscript>' . esc_html( posu_t( 'Activa JavaScript para ver tu lista de deseos.', 'Enable JavaScript to view your wishlist.' ) ) . '</noscript></section>';
    }
}

class POSU_Wishlist_Counter_Widget extends POSU_Wishlist_Widget {
    public function get_name() { return 'posu-wishlist-counter'; }
    public function get_title() { return 'Wishlist — ' . posu_t( 'Contador', 'Counter' ); }
    public function get_icon() { return 'eicon-counter'; }
    protected function register_controls() {
        $this->section( 'content', posu_t( 'Icono y enlace', 'Icon and link' ) );
        $this->icon_control( 'icon', posu_t( 'Icono', 'Icon' ) );
        $this->text( 'accessible_label', posu_t( 'Nombre accesible', 'Accessible name' ), posu_t( 'Ver lista de deseos', 'View wishlist' ) );
        $this->add_control( 'link', array( 'label' => posu_t( 'Enlace personalizado', 'Custom link' ), 'type' => \Elementor\Controls_Manager::URL, 'dynamic' => array( 'active' => true ), 'description' => posu_t( 'Vacío: usa la página elegida en la suite.', 'Empty: use the page selected in the suite.' ), 'options' => array( 'url' ) ) );
        $this->toggle( 'show_zero', posu_t( 'Mostrar contador en cero', 'Show zero count' ), '' );
        $this->add_control( 'preview_count', array( 'label' => posu_t( 'Cantidad de ejemplo en editor', 'Editor preview count' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 4, 'min' => 0, 'max' => 200, 'description' => posu_t( 'Fuera del editor se usa siempre la cantidad real.', 'The frontend always uses the actual count.' ) ) );
        $this->end_controls_section();
        $this->section( 'style_icon', posu_t( 'Icono', 'Icon' ), true );
        $this->alignment( 'align', posu_t( 'Alineación', 'Alignment' ), '{{WRAPPER}} .posu-wl-counter', 'justify-content' );
        $this->slider( 'icon_size', posu_t( 'Tamaño', 'Size' ), '{{WRAPPER}} .posu-wl-counter-link', 'font-size: {{SIZE}}{{UNIT}};', 8, 150, 24 );
        $this->dimensions( 'icon_padding', 'Padding', '{{WRAPPER}} .posu-wl-counter-link' );
        $this->slider( 'icon_min_size', posu_t( 'Tamaño mínimo (opcional)', 'Minimum size (optional)' ), '{{WRAPPER}} .posu-wl-counter-link', 'min-width: {{SIZE}}{{UNIT}}; min-height: {{SIZE}}{{UNIT}};', 0, 180 );
        $this->border( 'icon_border', '{{WRAPPER}} .posu-wl-counter-link' );
        $this->states( 'icon', '{{WRAPPER}} .posu-wl-counter-link' );
        $this->end_controls_section();
        $this->section( 'style_badge', posu_t( 'Contador', 'Counter' ), true );
        $this->typography( 'badge_typography', '{{WRAPPER}} .posu-wl-badge' );
        $this->color( 'badge_color', posu_t( 'Color del número', 'Number color' ), '{{WRAPPER}} .posu-wl-badge' );
        $this->color( 'badge_bg', posu_t( 'Fondo', 'Background' ), '{{WRAPPER}} .posu-wl-badge', 'background-color' );
        $this->slider( 'badge_x', posu_t( 'Desplazamiento horizontal', 'Horizontal offset' ), '{{WRAPPER}} .posu-wl-badge', '--posu-wl-badge-x: {{SIZE}}{{UNIT}};', -150, 150, 6 );
        $this->slider( 'badge_y', posu_t( 'Desplazamiento vertical', 'Vertical offset' ), '{{WRAPPER}} .posu-wl-badge', '--posu-wl-badge-y: {{SIZE}}{{UNIT}};', -150, 150, -6 );
        $this->dimensions( 'badge_padding', 'Padding', '{{WRAPPER}} .posu-wl-badge' );
        $this->border( 'badge_border', '{{WRAPPER}} .posu-wl-badge' );
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $url = $s['link']['url'] ?? '';
        if ( ! $url ) { $url = posu_wishlist_page_url(); }
        echo '<div'; $this->root_attributes( $s, 'counter' ); echo ' data-posu-wl-show-zero="' . esc_attr( $s['show_zero'] ) . '" data-posu-wl-preview-count="' . absint( $s['preview_count'] ) . '">';
        echo '<a class="posu-wl-counter-link"' . ( $url ? ' href="' . esc_url( $url ) . '"' : ' aria-disabled="true"' ) . ' data-posu-wl-counter-label="' . esc_attr( $s['accessible_label'] ) . '" aria-label="' . esc_attr( $s['accessible_label'] ) . '">';
        $this->icon_markup( $s['icon'] );
        echo '<span class="posu-wl-badge" data-posu-wl-count aria-hidden="true" hidden><span class="posu-wl-badge-value">0</span></span><span class="posu-wl-sr" data-posu-wl-count-label></span></a>';
        if ( $this->editing() && ! $url ) { echo '<small class="posu-wl-setup">' . esc_html( posu_t( 'Elige la página de Wishlist en la suite o introduce un enlace.', 'Choose the Wishlist page in the suite or enter a link.' ) ) . '</small>'; }
        echo '<span class="posu-wl-sr posu-wl-status" role="status" aria-live="polite"></span></div>';
    }
}

class POSU_Wishlist_Add_Widget extends POSU_Wishlist_Widget {
    public function get_name() { return 'posu-wishlist-add'; }
    public function get_title() { return 'Wishlist — ' . posu_t( 'Añadir', 'Add' ); }
    public function get_icon() { return 'eicon-heart'; }
    protected function register_controls() {
        $this->section( 'content', posu_t( 'Producto y contenido', 'Product and content' ) );
        $this->add_control( 'product_id', array( 'label' => posu_t( 'ID de producto (opcional)', 'Product ID (optional)' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'min' => 0, 'default' => 0, 'description' => posu_t( 'Deja 0 para detectar el producto del loop o de la ficha individual.', 'Leave 0 to detect the loop or single product.' ) ) );
        $this->add_control( 'display', array( 'label' => posu_t( 'Mostrar', 'Display' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'both', 'options' => array( 'icon' => posu_t( 'Solo icono', 'Icon only' ), 'text' => posu_t( 'Solo texto', 'Text only' ), 'both' => posu_t( 'Icono y texto', 'Icon and text' ) ) ) );
        $this->icon_control( 'icon', posu_t( 'Icono normal', 'Normal icon' ), 'far fa-heart', 'fa-regular' );
        $this->icon_control( 'added_icon', posu_t( 'Icono añadido', 'Added icon' ) );
        $this->text( 'label', posu_t( 'Texto normal', 'Normal text' ), posu_t( 'Añadir a Wishlist', 'Add to wishlist' ) );
        $this->text( 'added_label', posu_t( 'Texto añadido', 'Added text' ), posu_t( 'Ya está en Wishlist', 'Already in wishlist' ) );
        $this->add_control( 'icon_position', array( 'label' => posu_t( 'Posición del icono', 'Icon position' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'before', 'options' => array( 'before' => posu_t( 'Antes', 'Before' ), 'after' => posu_t( 'Después', 'After' ) ), 'selectors_dictionary' => array( 'before' => 'row', 'after' => 'row-reverse' ), 'selectors' => array( '{{WRAPPER}} .posu-wl-add-button' => 'flex-direction: {{VALUE}};' ) ) );
        $this->add_control( 'added_action', array( 'label' => posu_t( 'Al pulsar un producto añadido', 'When clicking an added product' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'remove', 'options' => array( 'remove' => posu_t( 'Quitar de Wishlist', 'Remove from wishlist' ), 'view' => posu_t( 'Abrir Wishlist', 'Open wishlist' ) ) ) );
        $this->end_controls_section();
        $this->section( 'style_button', posu_t( 'Botón / caja del icono', 'Button / icon box' ), true );
        $this->alignment( 'align', posu_t( 'Alineación', 'Alignment' ), '{{WRAPPER}} .posu-wl-add', 'justify-content' );
        $this->typography( 'button_typography', '{{WRAPPER}} .posu-wl-add-button' );
        $this->slider( 'icon_size', posu_t( 'Tamaño del icono', 'Icon size' ), '{{WRAPPER}} .posu-wl-add-button .posu-wl-glyph', 'font-size: {{SIZE}}{{UNIT}};', 8, 120, 20 );
        $this->slider( 'button_min_width', posu_t( 'Ancho mínimo', 'Minimum width' ), '{{WRAPPER}} .posu-wl-add-button', 'min-width: {{SIZE}}{{UNIT}};', 0, 600 );
        $this->slider( 'button_min_height', posu_t( 'Altura mínima', 'Minimum height' ), '{{WRAPPER}} .posu-wl-add-button', 'min-height: {{SIZE}}{{UNIT}};', 0, 180 );
        $this->slider( 'icon_gap', posu_t( 'Separación de icono y texto', 'Icon and text gap' ), '{{WRAPPER}} .posu-wl-add-button', 'gap: {{SIZE}}{{UNIT}};', 0, 60, 8 );
        $this->dimensions( 'button_padding', 'Padding', '{{WRAPPER}} .posu-wl-add-button' );
        $this->add_control( 'button_shape', array( 'label' => posu_t( 'Forma', 'Shape' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'rounded', 'options' => array( 'square' => posu_t( 'Cuadrada', 'Square' ), 'rounded' => posu_t( 'Redondeada', 'Rounded' ), 'circle' => posu_t( 'Circular / píldora', 'Circle / pill' ) ), 'selectors_dictionary' => array( 'square' => '0', 'rounded' => '6px', 'circle' => '999px' ), 'selectors' => array( '{{WRAPPER}} .posu-wl-add-button' => 'border-radius: {{VALUE}};' ) ) );
        $this->border( 'button_border', '{{WRAPPER}} .posu-wl-add-button' );
        $this->states( 'button', '{{WRAPPER}} .posu-wl-add-button', true );
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $product = absint( $s['product_id'] ) ? wc_get_product( absint( $s['product_id'] ) ) : wc_get_product( get_the_ID() );
        if ( ! $product && ! absint( $s['product_id'] ) && isset( $GLOBALS['product'] ) && $GLOBALS['product'] instanceof WC_Product ) { $product = $GLOBALS['product']; }
        if ( ! $product && $this->editing() ) { $products = wc_get_products( array( 'limit' => 1, 'status' => 'publish' ) ); $product = $products ? $products[0] : false; }
        if ( ! $product ) { if ( $this->editing() ) { echo '<p class="posu-wl-setup">' . esc_html( posu_t( 'Elige un producto de vista previa para el loop o la plantilla.', 'Choose a preview product for the loop or template.' ) ) . '</p>'; } return; }
        echo '<div'; $this->root_attributes( $s, 'add' ); echo '>';
        $single = is_product() && (int) get_queried_object_id() === $product->get_id();
        echo '<span hidden data-posu-wl-product-context="' . ( $single ? 'single' : 'loop' ) . '"></span>';
        echo '<button type="button" class="posu-wl-add-button posu-wl-display-' . esc_attr( $s['display'] ) . '" data-posu-wl-add="' . absint( $product->get_id() ) . '" data-posu-wl-label="' . esc_attr( $s['label'] ) . '" data-posu-wl-added-label="' . esc_attr( $s['added_label'] ) . '" data-posu-wl-product-name="' . esc_attr( $product->get_name() ) . '" data-posu-wl-added-action="' . esc_attr( $s['added_action'] ) . '" data-posu-wl-url="' . esc_url( posu_wishlist_page_url() ) . '" aria-pressed="false" aria-label="' . esc_attr( $s['label'] . ': ' . $product->get_name() ) . '">';
        $this->icon_markup( $s['icon'], 'posu-wl-glyph posu-wl-icon-normal' ); $this->icon_markup( $s['added_icon'], 'posu-wl-glyph posu-wl-icon-added' );
        echo '<span class="posu-wl-add-label">' . esc_html( $s['label'] ) . '</span></button><span class="posu-wl-sr posu-wl-status" role="status" aria-live="polite"></span></div>';
    }
}
