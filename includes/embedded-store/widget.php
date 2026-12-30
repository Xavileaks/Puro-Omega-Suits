<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager as C;
use Elementor\Icons_Manager;

class POSU_Embedded_Cart_Widget extends \Elementor\Widget_Base {
    public function get_name() { return 'posu-embedded-cart'; }
    public function get_title() { return posu_t( 'Carrito de tienda embebida', 'Embedded store cart' ); }
    public function get_icon() { return 'eicon-woocommerce-cart'; }
    public function get_categories() { return array( 'posu-suite' ); }
    public function get_keywords() { return array( 'carrito', 'tienda', 'woocommerce', 'iframe', 'cart', 'checkout' ); }
    public function get_style_depends() { return array( 'posu-embedded-cart' ); }
    public function get_script_depends() { return array( 'posu-embedded-cart' ); }
    protected function is_dynamic_content(): bool { return true; }

    private function labels() {
        return array(
            'subtotal' => posu_t( 'Subtotal', 'Subtotal' ),
            'pay' => posu_t( 'Proceder al pago', 'Proceed to checkout' ),
            'count' => posu_t( 'Artículos en el carrito', 'Items in cart' ),
            'coupon' => posu_t( 'Código de descuento', 'Coupon code' ),
            'apply' => posu_t( 'Aplicar', 'Apply' ),
            'free_shipping' => posu_t( 'Envío gratuito', 'Free shipping' ),
            'shipping' => posu_t( 'Envío', 'Shipping' ),
            'estimate' => posu_t( 'Se calcula al pagar', 'Calculated at checkout' ),
            'total' => 'Total',
            'share' => posu_t( 'Compartir carrito', 'Share cart' ),
            'empty' => posu_t( 'Tu carrito está vacío.', 'Your cart is empty.' ),
            'back' => posu_t( 'Volver a la tienda', 'Return to shop' ),
            'remove' => posu_t( 'Eliminar producto', 'Remove item' ),
            'plus' => posu_t( 'Sumar unidad', 'Increase quantity' ),
            'minus' => posu_t( 'Restar unidad', 'Decrease quantity' ),
        );
    }

    protected function register_controls() {
        $labels = $this->labels();
        $this->start_controls_section( 'layout', array( 'label' => posu_t( 'Contenido del carrito', 'Cart content' ) ) );
        $this->add_control( 'placement', array( 'type' => C::SELECT, 'label' => posu_t( 'Botón de pago', 'Checkout button' ),
            'default' => 'top', 'options' => array( 'top' => posu_t( 'Arriba', 'Top' ), 'bottom' => posu_t( 'Debajo del total', 'Below total' ) ) ) );
        foreach ( array(
            'subtotal' => $labels['subtotal'], 'count' => $labels['count'], 'image' => posu_t( 'Imagen del producto', 'Product image' ),
            'save' => posu_t( 'Guardar para después', 'Save for later' ), 'coupon' => $labels['coupon'],
            'shipping' => $labels['shipping'], 'total' => $labels['total'], 'share' => $labels['share'], 'back' => $labels['back'],
        ) as $id => $label ) {
            $this->add_control( 'show_' . $id, array( 'label' => $label, 'type' => C::SWITCHER, 'default' => 'count' === $id ? '' : 'yes' ) );
        }
        $this->add_responsive_control( 'product_columns', array(
            'label' => posu_t( 'Columnas de productos', 'Product columns' ),
            'type' => C::SELECT, 'separator' => 'before', 'options' => array( '1' => '1', '2' => '2' ),
            'default' => '1', 'tablet_default' => '2', 'mobile_default' => '1',
            'description' => posu_t( 'En carritos de menos de 460 px se usa una columna.', 'Carts narrower than 460 px use one column.' ),
            'selectors' => array( '{{WRAPPER}} .posu-cart .pc-list' => '--pc-columns: {{VALUE}};' ),
        ) );
        $this->add_responsive_control( 'visible_products', array(
            'label' => posu_t( 'Productos visibles antes del scroll', 'Products before scrolling' ),
            'type' => C::NUMBER, 'min' => 0, 'step' => 1,
            'default' => 3, 'tablet_default' => 2, 'mobile_default' => 2,
            'description' => posu_t( 'Se muestran filas completas. Usa 0 para aplicar la altura máxima de Estilo.', 'Full rows are shown. Use 0 for the maximum height under Style.' ),
            'selectors' => array( '{{WRAPPER}} .posu-cart .pc-list' => '--pc-visible: {{VALUE}};' ),
        ) );
        $this->add_control( 'usage', array( 'type' => C::RAW_HTML, 'raw' => esc_html( posu_t(
            'Usa un carrito por plantilla. Guardar y compartir dependen de las extensiones activas de la tienda.',
            'Use one cart per template. Saving and sharing depend on the active store extensions.' ) ) ) );
        $this->end_controls_section();
        $this->start_controls_section( 'texts', array( 'label' => posu_t( 'Textos y etiquetas', 'Text and labels' ) ) );
        $discount_label = posu_t( 'Cupón aplicado', 'Applied coupon' );
        foreach ( $labels as $key => $label ) {
            $this->add_control( 'text_' . $key, array( 'label' => $label, 'type' => C::TEXT, 'default' => $label, 'label_block' => true ) );
            if ( 'apply' === $key ) {
                $this->add_control( 'text_discount', array(
                    'label' => $discount_label, 'type' => C::TEXT, 'label_block' => true,
                    'placeholder' => posu_t( 'Cupón {codigo}', 'Coupon {codigo}' ),
                    'description' => posu_t( 'Usa {codigo} para mostrar el código real. Deja el campo vacío para mantener el texto original.', 'Use {codigo} to show the actual code. Leave blank to keep the original text.' ),
                ) );
            }
        }
        $this->end_controls_section();
        $this->start_controls_section( 'icons', array( 'label' => posu_t( 'Iconos de botones', 'Button icons' ) ) );
        foreach ( array( 'pay' => 'shopping-bag', 'minus' => 'minus', 'plus' => 'plus', 'remove' => 'trash-alt', 'apply' => '', 'share' => '', 'back' => '' ) as $role => $icon ) {
            $this->add_control( 'icon_' . $role, array( 'label' => $labels[ $role ], 'type' => C::ICONS,
                'default' => array( 'value' => $icon ? 'fas fa-' . $icon : '', 'library' => $icon ? 'fa-solid' : '' ) ) );
        }
        $this->add_control( 'icon_side', array( 'type' => C::SELECT, 'label' => posu_t( 'Posición del icono', 'Icon position' ),
            'default' => 'before', 'options' => array( 'before' => posu_t( 'Antes', 'Before' ), 'after' => posu_t( 'Después', 'After' ) ) ) );
        $this->end_controls_section();

        $sections = array(
            'box' => posu_t( 'Carrito y fondo', 'Cart and background' ), 'subtotal' => $labels['subtotal'],
            'count' => $labels['count'], 'pay' => $labels['pay'], 'list' => posu_t( 'Lista y desplazamiento', 'List and scrolling' ),
            'item' => posu_t( 'Ficha de producto', 'Product card' ), 'image' => posu_t( 'Imagen', 'Image' ),
            'name' => posu_t( 'Nombre y variante', 'Name and variation' ), 'save' => posu_t( 'Guardar para después', 'Save for later' ),
            'price' => posu_t( 'Precio del producto', 'Item price' ), 'quantity' => posu_t( 'Cantidad', 'Quantity' ),
            'minus' => $labels['minus'], 'plus' => $labels['plus'], 'remove' => $labels['remove'],
            'coupon' => $labels['coupon'], 'apply' => $labels['apply'], 'discount' => $discount_label, 'shipping' => $labels['shipping'],
            'total' => $labels['total'], 'share' => $labels['share'], 'empty' => $labels['empty'], 'back' => $labels['back'],
        );
        foreach ( $sections as $id => $label ) { $this->style_section( $id, $label ); }
    }

    private function slider( $key, $label, $target, $property, $max ) {
        $this->add_responsive_control( $key, array(
            'label' => $label, 'type' => C::SLIDER, 'size_units' => array( 'px', 'em', '%' ),
            'range' => array( 'px' => array( 'min' => 0, 'max' => $max ) ),
            'selectors' => array( $target => $property . ': {{SIZE}}{{UNIT}};' ),
        ) );
    }

    private function style_section( $id, $label ) {
        $selector = '{{WRAPPER}} .posu-cart' . ( 'box' === $id ? '.pc-box' : ' .pc-' . $id );
        $button = in_array( $id, array( 'pay', 'apply', 'back', 'share', 'plus', 'minus', 'remove' ), true );
        $this->start_controls_section( 'style_' . $id, array( 'label' => $label, 'tab' => C::TAB_STYLE ) );
        if ( 'list' === $id ) {
            $this->slider( 'height_list', posu_t( 'Altura máxima (0 productos visibles)', 'Maximum height (0 visible products)' ), $selector, 'max-height', 1800 );
            $this->add_control( 'scroll_color', array( 'label' => posu_t( 'Barra de desplazamiento', 'Scrollbar' ), 'type' => C::COLOR, 'selectors' => array( $selector => 'scrollbar-color: {{VALUE}} transparent;' ) ) );
        }
        if ( 'image' === $id ) {
            $this->slider( 'height_image', posu_t( 'Altura', 'Height' ), $selector, 'height', 450 );
        }
        if ( 'box' === $id || $button || 'image' === $id ) {
            $this->slider( $id . '_width', posu_t( 'Ancho', 'Width' ), $selector, 'width', 900 );
        }
        if ( ! in_array( $id, array( 'image', 'list', 'item' ), true ) ) {
            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array( 'name' => $id . '_font', 'selector' => $selector ) );
        }
        if ( 'discount' === $id ) {
            $amount = $selector . ' .pc-discount-value';
            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
                'name' => 'discount_value_font', 'label' => posu_t( 'Tipografía del importe', 'Amount typography' ), 'selector' => $amount,
            ) );
            $this->add_control( 'discount_value_color', array( 'label' => posu_t( 'Color del importe', 'Amount color' ),
                'type' => C::COLOR, 'selectors' => array( $amount => 'color: {{VALUE}};' ) ) );
        }
        if ( $button ) {
            $this->slider( $id . '_icon_size', posu_t( 'Tamaño del icono', 'Icon size' ), $selector . ' .pc-icon', 'font-size', 100 );
            $this->slider( $id . '_gap', posu_t( 'Separación', 'Spacing' ), $selector, 'gap', 80 );
        }
        if ( in_array( $id, array( 'name', 'empty', 'save', 'count' ), true ) ) {
            $this->add_responsive_control( $id . '_align', array( 'type' => C::CHOOSE, 'label' => posu_t( 'Alineación', 'Alignment' ),
                'options' => array( 'left' => array( 'title' => posu_t( 'Izquierda', 'Left' ), 'icon' => 'eicon-text-align-left' ),
                    'center' => array( 'title' => posu_t( 'Centro', 'Center' ), 'icon' => 'eicon-text-align-center' ),
                    'right' => array( 'title' => posu_t( 'Derecha', 'Right' ), 'icon' => 'eicon-text-align-right' ) ),
                'selectors' => array( $selector => 'text-align: {{VALUE}};' ) ) );
        }
        $this->start_controls_tabs( $id . '_states' );
        foreach ( array( 'normal' => 'Normal', 'hover' => posu_t( 'Al pasar el cursor', 'Hover' ) ) as $state => $title ) {
            $key = $id . '_' . $state;
            $target = $selector . ( 'hover' === $state ? ':hover' : '' );
            $this->start_controls_tab( $key . '_tab', array( 'label' => $title ) );
            $this->add_control( $key . '_color', array( 'label' => posu_t( 'Color', 'Color' ), 'type' => C::COLOR, 'selectors' => array( $target => 'color: {{VALUE}};' ) ) );
            if ( $button ) {
                $this->add_control( $key . '_icon', array( 'label' => posu_t( 'Color del icono', 'Icon color' ), 'type' => C::COLOR, 'selectors' => array( $target . ' .pc-icon' => 'color: {{VALUE}};' ) ) );
            }
            if ( 'box' === $id ) {
                $this->add_group_control( \Elementor\Group_Control_Background::get_type(), array( 'name' => $key . '_bg', 'types' => array( 'classic', 'gradient' ), 'selector' => $target ) );
            } else {
                $this->add_control( $key . '_bg', array( 'label' => posu_t( 'Fondo', 'Background' ), 'type' => C::COLOR, 'selectors' => array( $target => 'background-color: {{VALUE}};' ) ) );
            }
            $this->end_controls_tab();
        }
        $this->end_controls_tabs();
        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), array( 'name' => $id . '_border', 'selector' => $selector ) );
        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), array( 'name' => $id . '_shadow', 'selector' => $selector ) );
        foreach ( array( 'border-radius' => posu_t( 'Redondeado', 'Radius' ), 'padding' => posu_t( 'Relleno', 'Padding' ), 'margin' => posu_t( 'Margen', 'Margin' ) ) as $property => $title ) {
            $this->add_responsive_control( $id . '_' . str_replace( '-', '_', $property ), array( 'label' => $title,
                'type' => C::DIMENSIONS, 'size_units' => array( 'px', '%', 'em' ),
                'selectors' => array( $selector => $property . ': {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
        }
        $this->end_controls_section();
    }

    private function button( $role, $settings, $text, $fallback = '' ) {
        $icon = $settings[ 'icon_' . $role ] ?? array();
        if ( 'after' === $settings['icon_side'] ) { echo esc_html( $text ); }
        if ( ! empty( $icon['value'] ) ) {
            echo '<span class="pc-icon" aria-hidden="true">';
            Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) );
            echo '</span>';
        } elseif ( '' === $text ) {
            echo esc_html( $fallback );
        }
        if ( 'after' !== $settings['icon_side'] ) { echo esc_html( $text ); }
    }

    protected function render() {
        if ( ! function_exists( 'WC' ) || ! WC()->cart ) { return; }
        $cart = WC()->cart;
        $settings = $this->get_settings_for_display();
        $labels = $this->labels();
        foreach ( $labels as $key => $label ) {
            $labels[ $key ] = trim( (string) ( $settings[ 'text_' . $key ] ?? '' ) ) ?: $label;
        }
        require __DIR__ . '/cart.php';
    }
}
