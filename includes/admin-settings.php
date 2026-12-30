<?php
/**
 * Pantalla y utilidades de configuración de Puro Omega Suits.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Devuelve el idioma de interfaz compatible con el plugin.
 *
 * @return string
 */
function posu_interface_language() {
    $locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();

    return 0 === strpos( strtolower( (string) $locale ), 'es' ) ? 'es' : 'en';
}

/**
 * Selecciona un texto en español o inglés según el idioma de WordPress.
 *
 * @param string $spanish Texto en español.
 * @param string $english Texto en inglés.
 * @return string
 */
function posu_t( $spanish, $english ) {
    return 'es' === posu_interface_language() ? $spanish : $english;
}

function posu_get_feature_definitions() {
    return array(
        'assets_styles' => array(
            'title'       => posu_t( 'Estilos CSS globales', 'Global CSS styles' ),
            'description' => posu_t( 'Elige qué estilos CSS de la suite se aplican en la web.', 'Choose which CSS styles from the suite are applied to the website.' ),
            'settings'    => true,
        ),
        'classic_editor' => array(
            'title'       => posu_t( 'Editor clásico', 'Classic editor' ),
            'description' => posu_t( 'Desactiva el editor de bloques para entradas, páginas y widgets.', 'Disables the block editor for posts, pages, and widgets.' ),
        ),
        'duplicate_page' => array(
            'title'       => 'Duplicate page',
            'description' => posu_t( 'Duplica páginas, entradas y contenido compatible conservando el diseño y sus campos.', 'Duplicates pages, posts and supported content while preserving their layout and fields.' ),
            'settings'    => true,
        ),
        'comments_control' => array(
            'title'       => posu_t( 'Comentarios', 'Comments' ),
            'description' => posu_t( 'Controla dónde se permiten comentarios y reseñas, sin borrar los existentes.', 'Control where comments and reviews are allowed without deleting existing ones.' ),
            'settings'    => true,
        ),
        'hide_wp_version' => array(
            'title'       => posu_t( 'Ocultar versión de WordPress', 'Hide WordPress version' ),
            'description' => posu_t( 'Elimina la etiqueta generator del código fuente público.', 'Removes the generator tag from the public source code.' ),
        ),
        'webp_compress' => array(
            'title'       => 'WebP - Compress',
            'description' => posu_t( 'Convierte, comprime y redimensiona imágenes nuevas en WebP sin servicios externos.', 'Converts, compresses, and resizes new images to WebP without external services.' ),
            'settings'    => true,
        ),
        'login_customization' => array(
            'title'       => posu_t( 'Personalizar acceso', 'Customize login' ),
            'description' => posu_t( 'Aplica el logotipo, los colores y el estilo personalizado a wp-login.php.', 'Applies the logo, colors, and custom styling to wp-login.php.' ),
            'settings'    => true,
        ),
        'hide_admin_bar' => array(
            'title'       => posu_t( 'Ocultar barra a no administradores', 'Hide admin bar for non-administrators' ),
            'description' => posu_t( 'Oculta la barra superior en la web para usuarios que no son administradores.', 'Hides the top admin bar on the website for non-administrator users.' ),
        ),
        'admin_bar_style' => array(
            'title'       => posu_t( 'Estilo compacto de la barra superior', 'Compact admin bar style' ),
            'description' => posu_t( 'Compacta la barra de administración en escritorio y alinea iconos, avatar y menús en móvil.', 'Compacts the desktop admin bar and aligns icons, avatar and menus on mobile.' ),
        ),
        'admin_branding' => array(
            'title'       => posu_t( 'Marca del administrador', 'Admin branding' ),
            'description' => posu_t( 'Oculta el logo de WordPress y personaliza el texto enlazado del pie del administrador.', 'Hides the WordPress logo and customizes the linked admin footer text.' ),
            'settings'    => true,
        ),
        'back_to_top' => array(
            'title'       => posu_t( 'Volver arriba', 'Back to top' ),
            'description' => posu_t( 'Muestra un botón con progreso de lectura que regresa suavemente al inicio de la página.', 'Displays a reading-progress button that smoothly returns to the top of the page.' ),
            'settings'    => true,
        ),
        'whatsapp_button' => array(
            'title'       => posu_t( 'Botón flotante de WhatsApp', 'Floating WhatsApp button' ),
            'description' => posu_t( 'Muestra un acceso flotante configurable que abre una conversación con el número indicado.', 'Displays a configurable floating shortcut that opens a conversation with the specified number.' ),
            'settings'    => true,
        ),
        'elementor_email_admin_style' => array(
            'title'       => posu_t( 'Form Elementor: correo del administrador', 'Form Elementor: admin email styles' ),
            'description' => posu_t( 'Organiza el correo del formulario con sus campos y metadatos activados. Solo para el mensaje predeterminado [all-fields].', 'Organizes the form email with its fields and enabled metadata. Only for the default [all-fields] message.' ),
            'settings'    => true,
        ),
        'elementor_email_customer_style' => array(
            'title'       => posu_t( 'Form Elementor: correo del cliente', 'Form Elementor: customer email styles' ),
            'description' => posu_t( 'Da estilo a la confirmación de Email 2 ya configurado en Elementor, con un mensaje breve editable.', 'Styles the confirmation from Email 2 already configured in Elementor, with an editable short message.' ),
            'settings'    => true,
        ),
        'elementor_table' => array(
            'title'       => posu_t( 'Tabla', 'Table' ),
            'description' => posu_t( 'Añade un widget de Elementor para crear tablas con cabeceras, filas alternas y opciones para móvil.', 'Adds an Elementor widget for tables with headers, alternating rows, and mobile layout options.' ),
        ),
        'elementor_wishlist' => array(
            'title'       => 'Wishlist',
            'description' => posu_t( 'Añade tres widgets a Elementor: tabla de deseos, icono con contador y botón para guardar productos.', 'Adds three Elementor widgets: wishlist table, counter icon, and save-product button.' ),
            'settings'    => true,
        ),
        'elementor_messages' => array(
            'title'       => posu_t( 'Form Elementor: mensajes flotantes', 'Form Elementor: floating messages' ),
            'description' => posu_t( 'Muestra avisos flotantes con los mensajes predeterminados en el idioma de WordPress. Respeta los textos personalizados en Elementor.', 'Shows floating notices with default messages in the WordPress site language. Keeps custom text set in Elementor.' ),
        ),
        'elementor_phone_mask' => array(
            'title'       => posu_t( 'Form Elementor: máscara de teléfono', 'Form Elementor: phone mask' ),
            'description' => posu_t( 'Formatea y valida números telefónicos en formularios de Elementor.', 'Formats and validates phone numbers in Elementor forms.' ),
            'settings'    => true,
        ),
        'elementor_date_input' => array(
            'title'       => posu_t( 'Form Elementor: fecha', 'Form Elementor: date' ),
            'description' => posu_t( 'Permite escribir dd/mm/aaaa con teclado numérico y elegir mes y año juntos en el calendario.', 'Allows typing dd/mm/yyyy with a numeric keyboard and choosing month and year together in the calendar.' ),
        ),
        'elementor_appointments' => array(
            'title'       => posu_t( 'Form Elementor: citas', 'Form Elementor: appointments' ),
            'description' => posu_t( 'Añade el campo Cita a los formularios y una agenda privada con horarios, días bloqueados y reservas.', 'Adds an Appointment form field and a private schedule with working hours, blocked dates and bookings.' ),
            'settings'    => true,
        ),
        'elementor_email_mask' => array(
            'title'       => posu_t( 'Form Elementor: limpieza de correo', 'Form Elementor: email cleanup' ),
            'description' => posu_t( 'Evita espacios y caracteres no válidos en campos de correo de Elementor.', 'Prevents spaces and invalid characters in Elementor email fields.' ),
        ),
        'elementor_message_mask' => array(
            'title'       => posu_t( 'Form Elementor: validación de mensajes', 'Form Elementor: message validation' ),
            'description' => posu_t( 'Acepta letras del español e inglés y bloquea enlaces y otros alfabetos en los mensajes, también en el servidor.', 'Accepts Spanish and English letters and blocks links and other alphabets in messages, including server validation.' ),
        ),
        'elementor_form_security' => array(
            'title'       => posu_t( 'Form Elementor: seguridad de formularios', 'Form Elementor: form security' ),
            'description' => posu_t( 'Limita la frecuencia de envío por dirección IP en los formularios de Elementor del sitio.', 'Limits how often each IP address can submit Elementor forms on this site.' ),
            'settings'    => true,
        ),
        'woocommerce_embedded_store' => array(
            'title'       => posu_t( 'Tienda embebida', 'Embedded Store' ),
            'description' => posu_t( 'Personaliza el carrito en Elementor y elige qué sitios pueden mostrar cada tienda.', 'Customize the Elementor cart and choose which sites can embed each store.' ),
            'settings'    => true,
        ),
        'woocommerce_smart_filter' => array(
            'title'       => 'Smart Filter',
            'description' => posu_t( 'Crea grupos de filtros de WooCommerce y conéctalos a tu Loop Grid de productos en Elementor.', 'Build WooCommerce filter groups and connect them to your Elementor product Loop Grid.' ),
            'settings'    => true,
        ),
        'woocommerce_product_price' => array(
            'title'       => posu_t( 'Precio en oferta', 'Sale price' ),
            'description' => posu_t( 'Añade un widget de precios de WooCommerce con estilos independientes para el precio actual y el original tachado.', 'Adds a WooCommerce price widget with independent styles for the current and crossed-out original price.' ),
            'settings'    => true,
        ),
        'woocommerce_product_savings' => array(
            'title'       => posu_t( 'Valor relativo y absoluto', 'Relative and absolute savings' ),
            'description' => posu_t( 'Añade un widget de Elementor que muestra el ahorro de la oferta como porcentaje o importe.', 'Adds an Elementor widget showing sale savings as a percentage or amount.' ),
            'settings'    => true,
        ),
        'woocommerce_quantity_buttons' => array(
            'title'       => 'Quantity Plus Minus Button',
            'description' => posu_t( 'Añade botones + y − a los campos de cantidad de WooCommerce, con colores y dimensiones configurables.', 'Adds + and − buttons to WooCommerce quantity inputs, with configurable colors and dimensions.' ),
            'settings'    => true,
        ),
        'woocommerce_orders_menu' => array(
            'title'       => posu_t( 'WooCommerce: Pedidos en el menú principal', 'WooCommerce: Orders in the main menu' ),
            'description' => posu_t( 'Mueve Pedidos fuera del submenú y lo coloca justo debajo de WooCommerce, conservando su contador y permisos.', 'Moves Orders out of the submenu and places it directly below WooCommerce, preserving its count and permissions.' ),
        ),
        'woocommerce_auto_cart' => array(
            'title'       => posu_t( 'WooCommerce: actualizar carrito automáticamente', 'WooCommerce: update cart automatically' ),
            'description' => posu_t( 'Actualiza el importe del carrito después de cambiar la cantidad de un producto.', 'Updates the cart total after changing a product quantity.' ),
            'settings'    => true,
        ),
        'woocommerce_checkout_product_images' => array(
            'title'       => posu_t( 'WooCommerce: mostrar imágenes en el checkout', 'WooCommerce: show product images at checkout' ),
            'description' => posu_t( 'Muestra una miniatura del producto junto a su nombre en el resumen del pedido.', 'Displays a product thumbnail next to its name in the order summary.' ),
        ),
        'woocommerce_cart_css' => array(
            'title'       => posu_t( 'WooCommerce: CSS del carrito', 'WooCommerce: cart CSS' ),
            'description' => posu_t( 'Separa las variaciones del título en el carrito y mini carrito sin sobrescribir la tipografía configurada en Elementor.', 'Separates variations from the product title in the cart and mini cart without overriding typography configured in Elementor.' ),
        ),
        'woocommerce_checkout_css' => array(
            'title'       => posu_t( 'WooCommerce: CSS checkout', 'WooCommerce: checkout CSS' ),
            'description' => posu_t( 'Mejora el espacio de productos, cantidades, subtotales y métodos de envío en el resumen del pedido.', 'Improves the layout of products, quantities, subtotals, and shipping methods in the order summary.' ),
        ),
        'woocommerce_shipping' => array(
            'title'       => 'WooCommerce Shipping',
            'description' => posu_t( 'Ordena los métodos de envío, selecciona el más económico y permite añadir cargos por rangos del subtotal.', 'Sorts shipping methods, selects the lowest-priced option, and can add fees based on subtotal ranges.' ),
            'settings'    => true,
        ),
        'variation_swatches' => array(
            'title'       => 'Variation Swatches',
            'description' => posu_t( 'Convierte las variaciones del producto individual en botones, colores o imágenes configurables.', 'Turns single-product variations into configurable buttons, colors, or images.' ),
            'settings'    => true,
        ),
        'woocommerce_product_hover_image' => array(
            'title'       => posu_t( 'WooCommerce: segunda imagen al pasar el cursor', 'WooCommerce: second image on hover' ),
            'description' => posu_t( 'Cambia la imagen principal por la primera imagen de la galería en los listados de productos.', 'Changes the main image to the first gallery image in product listings.' ),
            'settings'    => true,
        ),
        'woocommerce_hide_cart_shipping' => array(
            'title'       => posu_t( 'WooCommerce: ocultar envío en el carrito', 'WooCommerce: hide shipping in the cart' ),
            'description' => posu_t( 'Oculta el cálculo y los costes de envío únicamente en el carrito; se mantienen en el checkout.', 'Hides shipping calculations and costs only in the cart; they remain available at checkout.' ),
        ),
        'woocommerce_require_account_email' => array(
            'title'       => posu_t( 'WooCommerce: correo de cuenta obligatorio', 'WooCommerce: require account email' ),
            'description' => posu_t( 'Para usuarios conectados, usa el correo de la cuenta en el checkout y evita que sea modificado.', 'For logged-in users, uses the account email at checkout and prevents it from being changed.' ),
        ),
        'woocommerce_hide_success_messages' => array(
            'title'       => posu_t( 'WooCommerce: ocultar mensajes de confirmación', 'WooCommerce: hide confirmation messages' ),
            'description' => posu_t( 'Oculta únicamente los avisos de éxito como “producto añadido” o “carrito actualizado”; mantiene visibles los errores y la información.', 'Hides only success notices such as “product added” or “cart updated”; errors and information remain visible.' ),
        ),
        'woocommerce_delete_product_images' => array(
            'title'       => posu_t( 'WooCommerce: eliminar imágenes con el producto', 'WooCommerce: delete images with product' ),
            'description' => posu_t( 'Elimina permanentemente sus imágenes al borrar un producto y conserva las usadas por otro producto.', 'Permanently deletes its images with the product while preserving images used by another product.' ),
        ),
        'checkout_field_layout' => array(
            'title'       => posu_t( 'Arreglo label checkout', 'Checkout field layout' ),
            'settings'    => true,
            'description' => posu_t(
                'Ajusta los campos al cambiar de país y amplía Dirección si hay un número impar. En móvil, cada campo ocupa una fila.',
                'Reflow fields when the country changes. With an odd count, Street address spans both columns. On mobile, each field fills one row.'
            ),
        ),
        'admin_notices' => array(
            'title'       => posu_t( 'Organizar anuncios del escritorio', 'Organize dashboard notices' ),
            'description' => posu_t( 'Oculta avisos fuera del escritorio y los agrupa allí en un acordeón.', 'Hides notices outside the dashboard and groups them there in an accordion.' ),
        ),
    );
}

/**
 * Organiza las funciones en las secciones visibles de la pantalla de ajustes.
 *
 * @return array
 */
function posu_get_feature_groups() {
    return array(
        'wordpress' => array(
            'title'       => 'WordPress',
            'description' => posu_t( 'Funciones generales del sitio y del administrador.', 'General website and administrator features.' ),
            'features'    => array(
                'assets_styles',
                'classic_editor',
                'duplicate_page',
                'comments_control',
                'hide_wp_version',
                'webp_compress',
                'login_customization',
                'hide_admin_bar',
                'admin_bar_style',
                'admin_branding',
                'back_to_top',
                'whatsapp_button',
                'admin_notices',
            ),
        ),
        'elementor' => array(
            'title'       => 'Elementor',
            'description' => posu_t( 'Widgets y funciones para Elementor.', 'Widgets and features for Elementor.' ),
            'features'    => array(
                'elementor_email_admin_style',
                'elementor_email_customer_style',
                'elementor_table',
                'elementor_messages',
                'elementor_phone_mask',
                'elementor_date_input',
                'elementor_appointments',
                'elementor_email_mask',
                'elementor_message_mask',
                'elementor_form_security',
            ),
        ),
        'woocommerce' => array(
            'title'       => 'WooCommerce',
            'description' => posu_t( 'Funciones específicas para tiendas WooCommerce.', 'Features specifically for WooCommerce stores.' ),
            'features'    => array(
                'woocommerce_product_savings',
                'woocommerce_product_price',
                'woocommerce_embedded_store',
                'elementor_wishlist',
                'woocommerce_smart_filter',
                'woocommerce_quantity_buttons',
                'woocommerce_orders_menu',
                'woocommerce_auto_cart',
                'woocommerce_checkout_product_images',
                'woocommerce_cart_css',
                'woocommerce_checkout_css',
                'woocommerce_shipping',
                'variation_swatches',
                'woocommerce_product_hover_image',
                'woocommerce_hide_cart_shipping',
                'woocommerce_require_account_email',
                'woocommerce_hide_success_messages',
                'woocommerce_delete_product_images',
            ),
        ),
        'provisional' => array(
            'title'       => posu_t( 'Provisional', 'Provisional' ),
            'description' => posu_t( 'Funciones en prueba antes de incorporarlas a su sección definitiva.', 'Features being tested before they move to their permanent section.' ),
            'features'    => array( 'checkout_field_layout' ),
        ),
    );
}

function posu_get_default_settings() {
    $features = array();

    foreach ( posu_get_feature_definitions() as $key => $definition ) {
        if ( ! empty( $definition['standalone'] ) ) { continue; }
        $features[ $key ] = 0;
    }

    return array(
        'features' => $features,
        'embedded_store' => array( 'managed' => 0, 'rules' => array(), 'access' => array() ),
        'comments' => array( 'global' => 0, 'posts' => 0, 'products' => 0, 'pages' => 0 ),
        'duplicate_page' => posu_duplicate_defaults(),
        'wishlist' => array( 'page_id' => 0 ),
        'quantity_buttons' => posu_quantity_defaults(),
        'login'    => array(
            'primary_color'     => '',
            'button_text_color' => '',
            'logo_url'          => '',
            'logo_width'       => 200,
        ),
        'styles'   => array(
            'primary_color'         => '',
            'scrollbar_width'       => '',
            'scrollbar_track_color' => '',
            'scrollbar_thumb_color' => '',
            'scrollbar_radius'      => '',
            'rules'                 => array_fill_keys( array_keys( posu_global_style_files() ), 1 ),
        ),
        'admin_branding' => array(
            'footer_html' => posu_t(
                'Gracias por crear con <a href="https://wordpress.org/" target="_blank" rel="noopener noreferrer">WordPress</a>.',
                'Thank you for creating with <a href="https://wordpress.org/" target="_blank" rel="noopener noreferrer">WordPress</a>.'
            ),
        ),
        'back_to_top' => array(
            'icon'              => 'arrow-up',
            'position'          => 'bottom-right',
            'shape'             => 'circle',
            'vertical_margin'   => 20,
            'horizontal_margin' => 20,
            'offset'            => 300,
            'duration'          => 500,
            'button_size'       => 46,
            'border_size'       => 1,
            'icon_size'         => 20,
            'progress_size'     => 3,
            'background_color'  => '',
            'border_color'      => '',
            'icon_color'        => '',
            'progress_color'    => '',
            'hide_mobile'       => 0,
            'hide_tablet'       => 0,
            'hide_desktop'      => 0,
        ),
        'whatsapp_button' => array(
            'phone_number'      => '',
            'position'          => 'bottom-right',
            'shape'             => 'circle',
            'vertical_margin'   => 20,
            'horizontal_margin' => 20,
            'offset'            => 300,
            'duration'          => 500,
            'button_size'       => 46,
            'border_size'       => 1,
            'icon_size'         => 20,
            'background_color'  => '#25D366',
            'border_color'      => '#25D366',
            'icon_color'        => '#FFFFFF',
            'hide_mobile'       => 0,
            'hide_tablet'       => 0,
            'hide_desktop'      => 0,
        ),
        'elementor_emails' => array( 'customer_message' => '' ),
        'form_security' => posu_form_security_sanitize( array() ),
        'phone' => array(
            'mode'              => 'area_code',
            'language'          => posu_interface_language(),
            'allowed_countries' => array(),
            'primary_countries' => array(),
        ),
        'webp' => array(
            'quality'          => 'high',
            'ignore_webp'      => 1,
            'save_original'    => 0,
            'resize_enabled'   => 1,
            'max_width'        => 2000,
            'cleanup_filename' => 1,
        ),
        'woocommerce' => array(
            'checkout_default_country'  => '',
            'cart_update_delay'         => 1,
            'product_hover_fade_seconds' => 0.4,
            'extra_fees_enabled'         => 0,
            'extra_fee_label'            => 'Extra Fees',
            'extra_fee_mode'             => 'fixed',
            'extra_fee_rules'            => array(
                array(
                    'min'    => 0,
                    'max'    => 100,
                    'amount' => 3,
                ),
            ),
        ),
        'variation_swatches' => array(
            'auto_label'                   => 1,
            'variation_images'             => 1,
            'clear_on_reselect'            => 1,
            'auto_select'                  => 'none',
            'hide_reset'                   => 0,
            'show_selected_label'          => 0,
            'alignment'                    => 'left',
            'attribute_label_alignment'    => 'center',
            'attribute_label_padding_left' => 20,
            'attribute_label_padding_right'=> 20,
            'label_position'               => 'inherit',
            'disabled_behavior'            => 'blur-cross',
            'container_padding_top'        => 0,
            'container_padding_right'      => 0,
            'container_padding_bottom'     => 20,
            'container_padding_left'       => 0,
            'horizontal_gap'               => 10,
            'vertical_gap'                 => 10,
            'attribute_gap'                => 20,
            'label_shape'                  => 'square',
            'label_flex'                   => 0,
            'label_min_width'              => 40,
            'label_height'                 => 40,
            'label_font_size'              => 13,
            'label_text_color'             => '#666666',
            'label_hover_text_color'       => '#1D2327',
            'label_selected_text_color'    => '#FFFFFF',
            'label_background'             => '#FFFFFF',
            'label_hover_background'       => '#F6F7F7',
            'label_selected_background'    => '#7A1C0B',
            'label_border_color'           => '#DCDCDE',
            'label_hover_border_color'     => '#A7AAAD',
            'label_selected_border_color'  => '#7A1C0B',
            'color_shape'                  => 'circle',
            'color_width'                  => 40,
            'color_height'                 => 40,
            'color_padding'                => 2,
            'color_border_color'           => '#DCDCDE',
            'color_hover_border_color'     => '#A7AAAD',
            'color_selected_border_color'  => '#7A1C0B',
            'image_shape'                  => 'circle',
            'image_size'                   => 40,
            'image_padding'                => 2,
            'image_border_color'           => '#DCDCDE',
            'image_hover_border_color'     => '#A7AAAD',
            'image_selected_border_color'  => '#7A1C0B',
            'tooltip_enabled'              => 1,
            'tooltip_content'              => 'text_image',
            'tooltip_image_size'           => 50,
            'tooltip_padding'              => 8,
            'tooltip_radius'               => 5,
            'tooltip_background'           => '#1D2327',
            'tooltip_text_color'           => '#FFFFFF',
            'clear_color'                  => '#7A1C0B',
            'clear_hover_color'            => '#1D2327',
        ),
    );
}

function posu_get_settings() {
    $saved = get_option( 'posu_settings', array() );

    if ( ! is_array( $saved ) ) {
        $saved = array();
    }

    // Convierte una configuración anterior de tres campos al nuevo editor visual.
    if ( isset( $saved['admin_branding']['footer_text'] ) && ! isset( $saved['admin_branding']['footer_html'] ) ) {
        $text      = (string) $saved['admin_branding']['footer_text'];
        $link_text = isset( $saved['admin_branding']['link_text'] ) ? (string) $saved['admin_branding']['link_text'] : '';
        $url       = isset( $saved['admin_branding']['footer_url'] ) ? (string) $saved['admin_branding']['footer_url'] : '';
        $position  = '' !== $link_text ? strpos( $text, $link_text ) : false;

        if ( false !== $position && '' !== $url ) {
            $saved['admin_branding']['footer_html'] = esc_html( substr( $text, 0, $position ) )
                . '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">'
                . esc_html( $link_text )
                . '</a>'
                . esc_html( substr( $text, $position + strlen( $link_text ) ) );
        } else {
            $saved['admin_branding']['footer_html'] = esc_html( $text );
        }
    }

    $settings = array_replace_recursive( posu_get_default_settings(), $saved );
    // Preserve the off state of the removed switches as empty controls.
    $rules = $settings['styles']['rules'] ?? null;
    if ( is_array( $rules ) ) {
        if ( array_key_exists( 'elementor-extra', $rules ) && ! $rules['elementor-extra'] ) {
            $settings['styles']['primary_color'] = '';
        }
        if ( array_key_exists( 'global-scrollbar', $rules ) && ! $rules['global-scrollbar'] ) {
            foreach ( array( 'scrollbar_width', 'scrollbar_track_color', 'scrollbar_thumb_color', 'scrollbar_radius' ) as $control ) {
                $settings['styles'][ $control ] = '';
            }
        }
        unset( $settings['styles']['rules']['elementor-extra'], $settings['styles']['rules']['global-scrollbar'] );
    }
    if ( is_array( $settings['features'] ) ) { unset( $settings['features']['preloader'], $settings['features']['plugin_export'] ); }
    if ( isset( $saved['quantity_buttons'] ) && is_array( $saved['quantity_buttons'] ) && ! array_key_exists( 'button_shape', $saved['quantity_buttons'] ) ) {
        $settings['quantity_buttons']['button_shape'] = posu_quantity_sanitize( $saved['quantity_buttons'] )['button_shape'];
    }

    // Older versions had only four scope switches: preserve their active policy.
    if ( is_array( $settings['features'] ) && ( ! isset( $saved['features'] ) || ! is_array( $saved['features'] ) || ! array_key_exists( 'comments_control', $saved['features'] ) ) ) {
        foreach ( array( 'global', 'posts', 'products', 'pages' ) as $scope ) {
            if ( ! empty( $settings['comments'][ $scope ] ) ) { $settings['features']['comments_control'] = 1; break; }
        }
    }

    // Las listas dinámicas deben poder guardarse vacías sin recuperar las filas predeterminadas.
    if ( isset( $saved['woocommerce'] ) && is_array( $saved['woocommerce'] ) && array_key_exists( 'extra_fee_rules', $saved['woocommerce'] ) ) {
        $settings['woocommerce']['extra_fee_rules'] = is_array( $saved['woocommerce']['extra_fee_rules'] )
            ? array_values( $saved['woocommerce']['extra_fee_rules'] )
            : array();
    }

    return $settings;
}

/**
 * Crea los ajustes iniciales sin sobrescribir una configuración existente.
 *
 * @return void
 */
function posu_activate_plugin() {
    if ( null === get_option( 'posu_settings', null ) ) {
        add_option( 'posu_settings', posu_get_default_settings() );
    }
}

function posu_feature_enabled( $feature ) {
    $settings = posu_get_settings();

    return ! empty( $settings['features'][ $feature ] );
}

function posu_sanitize_settings( $input ) {
    $defaults  = posu_get_default_settings();
    $sanitized = $defaults;
    $input     = is_array( $input ) ? $input : array();
    $features  = isset( $input['features'] ) && is_array( $input['features'] ) ? $input['features'] : array();
    $login     = isset( $input['login'] ) && is_array( $input['login'] ) ? $input['login'] : array();
    $styles    = isset( $input['styles'] ) && is_array( $input['styles'] ) ? $input['styles'] : array();
    $branding  = isset( $input['admin_branding'] ) && is_array( $input['admin_branding'] ) ? $input['admin_branding'] : array();
    $back_to_top = isset( $input['back_to_top'] ) && is_array( $input['back_to_top'] ) ? $input['back_to_top'] : array();
    $whatsapp_button = isset( $input['whatsapp_button'] ) && is_array( $input['whatsapp_button'] ) ? $input['whatsapp_button'] : array();
    $phone     = isset( $input['phone'] ) && is_array( $input['phone'] ) ? $input['phone'] : array();
    $webp      = isset( $input['webp'] ) && is_array( $input['webp'] ) ? $input['webp'] : array();
    $woocommerce = isset( $input['woocommerce'] ) && is_array( $input['woocommerce'] ) ? $input['woocommerce'] : array();
    $variation_swatches = isset( $input['variation_swatches'] ) && is_array( $input['variation_swatches'] ) ? $input['variation_swatches'] : array();

    foreach ( posu_get_feature_definitions() as $key => $definition ) {
        if ( ! empty( $definition['standalone'] ) ) { continue; }
        $sanitized['features'][ $key ] = empty( $features[ $key ] ) ? 0 : 1;
    }
    $sanitized['embedded_store'] = posu_store_settings( $input['embedded_store'] ?? null, $sanitized['features']['woocommerce_embedded_store'] );
    $comments = isset( $input['comments'] ) && is_array( $input['comments'] ) ? $input['comments'] : array();
    foreach ( array( 'global', 'posts', 'products', 'pages' ) as $scope ) {
        $sanitized['comments'][ $scope ] = isset( $comments[ $scope ] ) && is_scalar( $comments[ $scope ] ) && ! empty( $comments[ $scope ] ) ? 1 : 0;
    }

    $sanitized['duplicate_page'] = posu_duplicate_sanitize( $input['duplicate_page'] ?? array() );
    $customer_email_message = $input['elementor_emails']['customer_message'] ?? '';
    $sanitized['elementor_emails']['customer_message'] = is_scalar( $customer_email_message ) ? sanitize_textarea_field( (string) $customer_email_message ) : '';
    $sanitized['form_security'] = posu_form_security_sanitize( $input['form_security'] ?? array() );
    $sanitized['quantity_buttons'] = posu_quantity_sanitize( $input['quantity_buttons'] ?? array() );
    $wishlist_page = absint( $input['wishlist']['page_id'] ?? 0 );
    $sanitized['wishlist']['page_id'] = $wishlist_page && 'page' === get_post_type( $wishlist_page ) && 'publish' === get_post_status( $wishlist_page ) ? $wishlist_page : 0;

    $primary_color = isset( $login['primary_color'] ) ? sanitize_hex_color( $login['primary_color'] ) : '';
    $button_text_color = isset( $login['button_text_color'] ) ? sanitize_hex_color( $login['button_text_color'] ) : '';
    $logo_width       = isset( $login['logo_width'] ) ? absint( $login['logo_width'] ) : $defaults['login']['logo_width'];

    $sanitized['login']['primary_color']     = $primary_color ? $primary_color : '';
    $sanitized['login']['button_text_color'] = $button_text_color ? $button_text_color : '';
    $sanitized['login']['logo_url']         = isset( $login['logo_url'] ) ? esc_url_raw( trim( $login['logo_url'] ) ) : '';
    $sanitized['login']['logo_width']       = max( 50, min( 600, $logo_width ) );

    $styles_primary = isset( $styles['primary_color'] ) ? sanitize_hex_color( $styles['primary_color'] ) : '';
    $track_color   = isset( $styles['scrollbar_track_color'] ) ? sanitize_hex_color( $styles['scrollbar_track_color'] ) : '';
    $thumb_color   = isset( $styles['scrollbar_thumb_color'] ) ? sanitize_hex_color( $styles['scrollbar_thumb_color'] ) : '';

    $sanitized['styles']['primary_color']         = $styles_primary ? $styles_primary : '';
    $sanitized['styles']['scrollbar_width']       = posu_global_optional_pixels( $styles['scrollbar_width'] ?? '', 40 );
    $sanitized['styles']['scrollbar_track_color'] = $track_color ? $track_color : '';
    $sanitized['styles']['scrollbar_thumb_color'] = $thumb_color ? $thumb_color : '';
    $sanitized['styles']['scrollbar_radius']      = posu_global_optional_pixels( $styles['scrollbar_radius'] ?? '', 50 );
    foreach ( $defaults['styles']['rules'] as $rule => $default ) {
        $value = $styles['rules'][ $rule ] ?? $default;
        $sanitized['styles']['rules'][ $rule ] = '1' === $value || 1 === $value || true === $value ? 1 : 0;
    }

    $allowed_footer_html = array(
        'a' => array(
            'href'   => true,
            'target' => true,
            'rel'    => true,
        ),
    );
    $footer_html = isset( $branding['footer_html'] ) ? $branding['footer_html'] : $defaults['admin_branding']['footer_html'];
    $sanitized['admin_branding']['footer_html'] = trim( wp_kses( $footer_html, $allowed_footer_html ) );

    $back_to_top_icons = function_exists( 'posu_get_back_to_top_icon_options' )
        ? array_keys( posu_get_back_to_top_icon_options() )
        : array( 'arrow-up' );
    $back_to_top_icon = isset( $back_to_top['icon'] ) ? sanitize_key( $back_to_top['icon'] ) : $defaults['back_to_top']['icon'];
    $back_to_top_position = isset( $back_to_top['position'] ) ? sanitize_key( $back_to_top['position'] ) : $defaults['back_to_top']['position'];
    $back_to_top_shape = isset( $back_to_top['shape'] ) ? sanitize_key( $back_to_top['shape'] ) : $defaults['back_to_top']['shape'];
    $back_to_top_button_size = isset( $back_to_top['button_size'] ) ? absint( $back_to_top['button_size'] ) : $defaults['back_to_top']['button_size'];

    $sanitized['back_to_top']['icon'] = in_array( $back_to_top_icon, $back_to_top_icons, true )
        ? $back_to_top_icon
        : $defaults['back_to_top']['icon'];
    $sanitized['back_to_top']['position'] = in_array( $back_to_top_position, array( 'bottom-right', 'bottom-left' ), true )
        ? $back_to_top_position
        : $defaults['back_to_top']['position'];
    $sanitized['back_to_top']['shape'] = in_array( $back_to_top_shape, array( 'circle', 'rounded', 'square' ), true )
        ? $back_to_top_shape
        : $defaults['back_to_top']['shape'];
    $sanitized['back_to_top']['vertical_margin'] = max( 0, min( 200, isset( $back_to_top['vertical_margin'] ) ? absint( $back_to_top['vertical_margin'] ) : $defaults['back_to_top']['vertical_margin'] ) );
    $sanitized['back_to_top']['horizontal_margin'] = max( 0, min( 200, isset( $back_to_top['horizontal_margin'] ) ? absint( $back_to_top['horizontal_margin'] ) : $defaults['back_to_top']['horizontal_margin'] ) );
    $sanitized['back_to_top']['offset'] = max( 0, min( 5000, isset( $back_to_top['offset'] ) ? absint( $back_to_top['offset'] ) : $defaults['back_to_top']['offset'] ) );
    $sanitized['back_to_top']['duration'] = max( 0, min( 3000, isset( $back_to_top['duration'] ) ? absint( $back_to_top['duration'] ) : $defaults['back_to_top']['duration'] ) );
    $sanitized['back_to_top']['button_size'] = max( 32, min( 100, $back_to_top_button_size ) );
    $sanitized['back_to_top']['border_size'] = max( 0, min( 10, isset( $back_to_top['border_size'] ) ? absint( $back_to_top['border_size'] ) : $defaults['back_to_top']['border_size'] ) );
    $sanitized['back_to_top']['icon_size'] = max( 12, min( $sanitized['back_to_top']['button_size'] - 8, isset( $back_to_top['icon_size'] ) ? absint( $back_to_top['icon_size'] ) : $defaults['back_to_top']['icon_size'] ) );
    $sanitized['back_to_top']['progress_size'] = max( 1, min( 10, isset( $back_to_top['progress_size'] ) ? absint( $back_to_top['progress_size'] ) : $defaults['back_to_top']['progress_size'] ) );

    foreach ( array( 'background_color', 'border_color', 'icon_color', 'progress_color' ) as $color_key ) {
        $color = isset( $back_to_top[ $color_key ] ) ? sanitize_hex_color( $back_to_top[ $color_key ] ) : '';
        $sanitized['back_to_top'][ $color_key ] = $color ? $color : '';
    }

    foreach ( array( 'hide_mobile', 'hide_tablet', 'hide_desktop' ) as $visibility_key ) {
        $sanitized['back_to_top'][ $visibility_key ] = empty( $back_to_top[ $visibility_key ] ) ? 0 : 1;
    }

    $whatsapp_phone = isset( $whatsapp_button['phone_number'] ) && is_scalar( $whatsapp_button['phone_number'] )
        ? preg_replace( '/\D+/', '', (string) $whatsapp_button['phone_number'] )
        : '';
    $whatsapp_position = isset( $whatsapp_button['position'] ) ? sanitize_key( $whatsapp_button['position'] ) : $defaults['whatsapp_button']['position'];
    $whatsapp_shape = isset( $whatsapp_button['shape'] ) ? sanitize_key( $whatsapp_button['shape'] ) : $defaults['whatsapp_button']['shape'];
    $whatsapp_button_size = isset( $whatsapp_button['button_size'] ) ? absint( $whatsapp_button['button_size'] ) : $defaults['whatsapp_button']['button_size'];

    $sanitized['whatsapp_button']['phone_number'] = substr( $whatsapp_phone, 0, 15 );
    $sanitized['whatsapp_button']['position'] = in_array( $whatsapp_position, array( 'bottom-right', 'bottom-left' ), true )
        ? $whatsapp_position
        : $defaults['whatsapp_button']['position'];
    $sanitized['whatsapp_button']['shape'] = in_array( $whatsapp_shape, array( 'circle', 'rounded', 'square' ), true )
        ? $whatsapp_shape
        : $defaults['whatsapp_button']['shape'];
    $sanitized['whatsapp_button']['vertical_margin'] = max( 0, min( 200, isset( $whatsapp_button['vertical_margin'] ) ? absint( $whatsapp_button['vertical_margin'] ) : $defaults['whatsapp_button']['vertical_margin'] ) );
    $sanitized['whatsapp_button']['horizontal_margin'] = max( 0, min( 200, isset( $whatsapp_button['horizontal_margin'] ) ? absint( $whatsapp_button['horizontal_margin'] ) : $defaults['whatsapp_button']['horizontal_margin'] ) );
    $sanitized['whatsapp_button']['offset'] = max( 0, min( 5000, isset( $whatsapp_button['offset'] ) ? absint( $whatsapp_button['offset'] ) : $defaults['whatsapp_button']['offset'] ) );
    $sanitized['whatsapp_button']['duration'] = max( 0, min( 3000, isset( $whatsapp_button['duration'] ) ? absint( $whatsapp_button['duration'] ) : $defaults['whatsapp_button']['duration'] ) );
    $sanitized['whatsapp_button']['button_size'] = max( 32, min( 100, $whatsapp_button_size ) );
    $sanitized['whatsapp_button']['border_size'] = max( 0, min( 10, isset( $whatsapp_button['border_size'] ) ? absint( $whatsapp_button['border_size'] ) : $defaults['whatsapp_button']['border_size'] ) );
    $sanitized['whatsapp_button']['icon_size'] = max( 12, min( $sanitized['whatsapp_button']['button_size'] - 8, isset( $whatsapp_button['icon_size'] ) ? absint( $whatsapp_button['icon_size'] ) : $defaults['whatsapp_button']['icon_size'] ) );

    foreach ( array( 'background_color', 'border_color', 'icon_color' ) as $color_key ) {
        $color = isset( $whatsapp_button[ $color_key ] ) ? sanitize_hex_color( $whatsapp_button[ $color_key ] ) : '';
        $sanitized['whatsapp_button'][ $color_key ] = $color ? $color : '';
    }

    foreach ( array( 'hide_mobile', 'hide_tablet', 'hide_desktop' ) as $visibility_key ) {
        $sanitized['whatsapp_button'][ $visibility_key ] = empty( $whatsapp_button[ $visibility_key ] ) ? 0 : 1;
    }

    if ( function_exists( 'posu_sanitize_variation_swatches_settings' ) ) {
        $sanitized['variation_swatches'] = posu_sanitize_variation_swatches_settings(
            $variation_swatches,
            $defaults['variation_swatches']
        );
    }

    $phone_mode = isset( $phone['mode'] ) && 'international' === $phone['mode'] ? 'international' : 'area_code';
    $phone_language = isset( $phone['language'] ) && 'en' === $phone['language'] ? 'en' : 'es';
    $allowed_countries = isset( $phone['allowed_countries'] ) && is_array( $phone['allowed_countries'] ) ? $phone['allowed_countries'] : array();
    $primary_countries = isset( $phone['primary_countries'] ) && is_array( $phone['primary_countries'] ) ? $phone['primary_countries'] : array();

    $allowed_countries = array_values(
        array_unique(
            array_filter(
                array_map( 'sanitize_key', $allowed_countries ),
                function ( $country ) {
                    return 1 === preg_match( '/^[a-z]{2}$/', $country );
                }
            )
        )
    );
    $primary_countries = array_values(
        array_unique(
            array_filter(
                array_map( 'sanitize_key', $primary_countries ),
                function ( $country ) use ( $allowed_countries ) {
                    return 1 === preg_match( '/^[a-z]{2}$/', $country )
                        && ( empty( $allowed_countries ) || in_array( $country, $allowed_countries, true ) );
                }
            )
        )
    );

    $sanitized['phone']['mode']              = $phone_mode;
    $sanitized['phone']['language']          = $phone_language;
    $sanitized['phone']['allowed_countries'] = $allowed_countries;
    $sanitized['phone']['primary_countries'] = array_slice( $primary_countries, 0, 2 );

    $webp_quality = isset( $webp['quality'] ) ? sanitize_key( $webp['quality'] ) : $defaults['webp']['quality'];
    $sanitized['webp']['quality'] = in_array( $webp_quality, array( 'low', 'medium', 'high', 'extra_high' ), true )
        ? $webp_quality
        : $defaults['webp']['quality'];
    $sanitized['webp']['ignore_webp'] = empty( $webp['ignore_webp'] ) ? 0 : 1;
    $sanitized['webp']['save_original'] = empty( $webp['save_original'] ) ? 0 : 1;
    $sanitized['webp']['resize_enabled'] = empty( $webp['resize_enabled'] ) ? 0 : 1;
    $sanitized['webp']['cleanup_filename'] = empty( $webp['cleanup_filename'] ) ? 0 : 1;
    $sanitized['webp']['max_width'] = max(
        320,
        min( 10000, isset( $webp['max_width'] ) ? absint( $webp['max_width'] ) : $defaults['webp']['max_width'] )
    );

    $country = $woocommerce['checkout_default_country'] ?? '';
    $country = is_string( $country ) ? strtoupper( trim( $country ) ) : '';
    if ( '' !== $country && isset( posu_checkout_selling_countries()[ $country ] ) ) {
        $sanitized['woocommerce']['checkout_default_country'] = $country;
    }

    $cart_update_delay = isset( $woocommerce['cart_update_delay'] ) && is_scalar( $woocommerce['cart_update_delay'] )
        ? (float) str_replace( ',', '.', (string) $woocommerce['cart_update_delay'] )
        : $defaults['woocommerce']['cart_update_delay'];
    $sanitized['woocommerce']['cart_update_delay'] = max( 0, min( 30, round( $cart_update_delay, 1 ) ) );

    $product_hover_fade_seconds = isset( $woocommerce['product_hover_fade_seconds'] ) && is_scalar( $woocommerce['product_hover_fade_seconds'] )
        ? (float) str_replace( ',', '.', (string) $woocommerce['product_hover_fade_seconds'] )
        : $defaults['woocommerce']['product_hover_fade_seconds'];
    $sanitized['woocommerce']['product_hover_fade_seconds'] = max( 0, min( 5, round( $product_hover_fade_seconds, 1 ) ) );

    $sanitized['woocommerce']['extra_fees_enabled'] = empty( $woocommerce['extra_fees_enabled'] ) ? 0 : 1;
    $extra_fee_label = isset( $woocommerce['extra_fee_label'] ) && is_scalar( $woocommerce['extra_fee_label'] )
        ? trim( sanitize_text_field( (string) $woocommerce['extra_fee_label'] ) )
        : $defaults['woocommerce']['extra_fee_label'];
    if ( function_exists( 'mb_substr' ) ) {
        $extra_fee_label = mb_substr( $extra_fee_label, 0, 60 );
    } else {
        $extra_fee_label = substr( $extra_fee_label, 0, 60 );
    }
    $sanitized['woocommerce']['extra_fee_label'] = '' !== $extra_fee_label
        ? $extra_fee_label
        : $defaults['woocommerce']['extra_fee_label'];
    $extra_fee_mode = isset( $woocommerce['extra_fee_mode'] ) && 'percentage' === $woocommerce['extra_fee_mode']
        ? 'percentage'
        : 'fixed';
    $extra_fee_rules = isset( $woocommerce['extra_fee_rules'] ) && is_array( $woocommerce['extra_fee_rules'] )
        ? $woocommerce['extra_fee_rules']
        : array();
    $sanitized_rules = array();
    $price_decimals  = function_exists( 'wc_get_price_decimals' ) ? wc_get_price_decimals() : 2;

    foreach ( array_slice( $extra_fee_rules, 0, 50 ) as $rule ) {
        if ( ! is_array( $rule ) || ! isset( $rule['min'], $rule['max'], $rule['amount'] ) ) {
            continue;
        }

        if (
            ! is_scalar( $rule['min'] ) ||
            ! is_scalar( $rule['max'] ) ||
            ! is_scalar( $rule['amount'] ) ||
            '' === trim( (string) $rule['min'] ) ||
            '' === trim( (string) $rule['max'] ) ||
            '' === trim( (string) $rule['amount'] )
        ) {
            continue;
        }

        $minimum = is_scalar( $rule['min'] )
            ? (float) str_replace( ',', '.', (string) $rule['min'] )
            : -1;
        $maximum = is_scalar( $rule['max'] )
            ? (float) str_replace( ',', '.', (string) $rule['max'] )
            : -1;
        $amount = is_scalar( $rule['amount'] )
            ? (float) str_replace( ',', '.', (string) $rule['amount'] )
            : -1;

        if ( $minimum < 0 || $maximum < 0 || $amount < 0 ) {
            continue;
        }

        $minimum = min( 999999999, $minimum );
        $maximum = min( 999999999, max( $minimum, $maximum ) );

        $sanitized_rules[] = array(
            'min'    => round( $minimum, $price_decimals ),
            'max'    => round( $maximum, $price_decimals ),
            'amount' => round( min( 'percentage' === $extra_fee_mode ? 100 : 999999999, $amount ), $price_decimals ),
        );
    }

    usort(
        $sanitized_rules,
        static function ( $left, $right ) {
            if ( $left['min'] === $right['min'] ) {
                return $left['max'] <=> $right['max'];
            }

            return $left['min'] <=> $right['min'];
        }
    );

    $sanitized['woocommerce']['extra_fee_mode']  = $extra_fee_mode;
    $sanitized['woocommerce']['extra_fee_rules'] = $sanitized_rules;

    return $sanitized;
}

add_action( 'admin_init', 'posu_register_settings' );
function posu_register_settings() {
    register_setting(
        'posu_settings_group',
        'posu_settings',
        array(
            'type'              => 'array',
            'sanitize_callback' => 'posu_sanitize_settings',
            'default'           => posu_get_default_settings(),
        )
    );
}

/** Same option/sanitizer as options.php, without a redirect or loss of editor position. */
add_action( 'wp_ajax_posu_save_settings', 'posu_ajax_save_settings' );
function posu_ajax_save_settings() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( array( 'message' => posu_t( 'No tienes permisos para guardar estos ajustes.', 'You do not have permission to save these settings.' ) ), 403 );
    }
    if ( ! check_ajax_referer( 'posu_settings_group-options', '_wpnonce', false ) ) {
        wp_send_json_error( array( 'message' => posu_t( 'La verificación ha caducado; se ha renovado. Vuelve a pulsar Guardar cambios.', 'Verification expired and has been refreshed. Press Save changes again.' ), 'nonce' => wp_create_nonce( 'posu_settings_group-options' ) ), 403 );
    }
    if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['posu_settings_complete'] ) || ! isset( $_POST['posu_settings'] ) || ! is_array( $_POST['posu_settings'] ) ) {
        wp_send_json_error( array( 'message' => posu_t( 'La petición está incompleta. No se modificaron los ajustes.', 'The request is incomplete. Settings were not changed.' ) ), 400 );
    }
    $input = wp_unslash( $_POST['posu_settings'] );
    $error = posu_store_rules_error( $input );
    if ( $error ) {
        wp_send_json_error( array( 'message' => $error ), 400 );
    }
    $settings = posu_sanitize_settings( $input );
    update_option( 'posu_settings', $settings );
    if ( get_option( 'posu_settings' ) !== $settings ) {
        wp_send_json_error( array( 'message' => posu_t( 'No se pudo confirmar el guardado. Reinténtalo.', 'Saving could not be confirmed. Please try again.' ) ), 500 );
    }
    wp_send_json_success( array( 'settings' => $settings, 'nonce' => wp_create_nonce( 'posu_settings_group-options' ) ) );
}

add_action( 'admin_menu', 'posu_add_settings_page' );
function posu_add_settings_page() {
    add_options_page(
        'Puro Omega Suits',
        'Puro Omega Suits',
        'manage_options',
        'puro-omega-suits',
        'posu_render_settings_page'
    );
}

add_action( 'admin_enqueue_scripts', 'posu_settings_assets' );
function posu_admin_save_bar_assets() {
    wp_enqueue_style(
        'posu-admin-save-bar',
        plugin_dir_url( POSU_FUNCTIONS_FILE ) . 'assets/css/admin-save-bar.css',
        array(),
        filemtime( plugin_dir_path( POSU_FUNCTIONS_FILE ) . 'assets/css/admin-save-bar.css' )
    );
}

function posu_settings_assets( $hook_suffix ) {
    if ( 'settings_page_puro-omega-suits' !== $hook_suffix ) {
        return;
    }

    posu_admin_save_bar_assets();
    wp_enqueue_script( 'posu-store-admin', plugin_dir_url( POSU_FUNCTIONS_FILE ) . 'assets/embedded-store/admin.js', array(), POSU_FUNCTIONS_VERSION, true );
    wp_enqueue_media();
    if ( function_exists( 'WC' ) && wp_script_is( 'selectWoo', 'registered' ) ) {
        wp_enqueue_script( 'selectWoo' );
        wp_enqueue_style( 'posu-selectwoo', WC()->plugin_url() . '/assets/css/select2.css', array(), WC()->version );
    }
    wp_enqueue_script(
        'posu-country-data',
        plugin_dir_url( POSU_FUNCTIONS_FILE ) . 'assets/vendor/intl-tel-input/js/data.min.js',
        array(),
        '29.1.2',
        true
    );
    wp_enqueue_style(
        'posu-admin-settings',
        plugin_dir_url( POSU_FUNCTIONS_FILE ) . 'assets/css/admin-settings.css',
        array(),
        filemtime( plugin_dir_path( POSU_FUNCTIONS_FILE ) . 'assets/css/admin-settings.css' )
    );
    wp_enqueue_script(
        'posu-admin-settings',
        plugin_dir_url( POSU_FUNCTIONS_FILE ) . 'assets/js/admin-settings.js',
        array( 'jquery', 'posu-country-data' ),
        filemtime( plugin_dir_path( POSU_FUNCTIONS_FILE ) . 'assets/js/admin-settings.js' ),
        true
    );
    wp_enqueue_script(
        'posu-admin-settings-save',
        plugin_dir_url( POSU_FUNCTIONS_FILE ) . 'assets/js/admin-settings-save.js',
        array( 'posu-admin-settings' ),
        filemtime( plugin_dir_path( POSU_FUNCTIONS_FILE ) . 'assets/js/admin-settings-save.js' ),
        true
    );
    wp_localize_script(
        'posu-admin-settings',
        'posuAdminSettings',
        array(
            'phone' => posu_get_settings()['phone'],
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'save' => array(
                'idle' => posu_t( 'Sin cambios pendientes.', 'No unsaved changes.' ),
                'pending' => posu_t( 'Hay cambios pendientes de guardar.', 'You have unsaved changes.' ),
                'saving' => posu_t( 'Guardando…', 'Saving…' ),
                'saved' => posu_t( 'Cambios guardados.', 'Changes saved.' ),
                'error' => posu_t( 'No se pudo confirmar el guardado. Conservamos tus cambios; reinténtalo.', 'Saving could not be confirmed. Your edits are still here; please try again.' ),
            ),
            'i18n'  => array(
                'chooseLogo' => posu_t( 'Elegir logotipo', 'Choose logo' ),
                'useLogo'    => posu_t( 'Usar este logotipo', 'Use this logo' ),
            ),
        )
    );
}

function posu_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $settings = posu_get_settings();
    ?>
    <div class="wrap posu-settings-wrap">
        <div class="posu-settings-header">
            <div>
                <h1>Puro Omega Suits</h1>
                <p><?php echo esc_html( posu_t( 'Activa solo las funciones que necesita este sitio y ajusta las que admiten personalización.', 'Enable only the features this site needs and configure the ones that support customization.' ) ); ?></p>
            </div>
            <span class="posu-version">v<?php echo esc_html( POSU_FUNCTIONS_VERSION ); ?></span>
        </div>

        <?php settings_errors(); ?>

        <form action="options.php" method="post" data-posu-settings-form>
            <?php settings_fields( 'posu_settings_group' ); ?>

            <?php $feature_definitions = posu_get_feature_definitions(); ?>
            <div class="posu-feature-sections">
                <?php foreach ( posu_get_feature_groups() as $group_key => $group ) : ?>
                    <section class="posu-feature-section" aria-labelledby="posu-section-<?php echo esc_attr( $group_key ); ?>">
                        <header class="posu-feature-section-header">
                            <h2 id="posu-section-<?php echo esc_attr( $group_key ); ?>"><?php echo esc_html( $group['title'] ); ?></h2>
                            <p><?php echo esc_html( $group['description'] ); ?></p>
                        </header>

                        <?php if ( empty( $group['features'] ) ) : ?>
                            <div class="posu-feature-empty">
                                <?php echo esc_html( posu_t( 'Todavía no hay funciones disponibles en esta sección.', 'There are no features available in this section yet.' ) ); ?>
                            </div>
                        <?php else : ?>
                            <div class="posu-feature-grid">
                                <?php foreach ( $group['features'] as $key ) : ?>
                                    <?php
                                    if ( empty( $feature_definitions[ $key ] ) ) {
                                        continue;
                                    }

                                    $feature = $feature_definitions[ $key ];
                                    ?>
                    <?php $enabled = ! empty( $settings['features'][ $key ] ); ?>
                    <section class="posu-feature-card<?php echo $enabled ? ' is-enabled' : ''; ?>" data-posu-feature>
                        <div class="posu-feature-summary">
                            <div class="posu-feature-copy">
                                <h3><?php echo esc_html( $feature['title'] ); ?></h3>
                                <p><?php echo esc_html( $feature['description'] ); ?></p>
                            </div>
                            <label class="posu-switch">
                                <span class="screen-reader-text">
                                    <?php echo esc_html( sprintf( posu_t( 'Activar %s', 'Enable %s' ), $feature['title'] ) ); ?>
                                </span>
                                <input
                                    type="checkbox"
                                    name="posu_settings[features][<?php echo esc_attr( $key ); ?>]"
                                    value="1"
                                    <?php checked( $enabled ); ?>
                                    data-posu-toggle
                                >
                                <span class="posu-switch-track" aria-hidden="true"><span></span></span>
                            </label>
                        </div>

                        <?php if ( ! empty( $feature['settings'] ) ) : ?>
                            <button
                                type="button"
                                class="posu-options-toggle"
                                aria-expanded="false"
                                aria-controls="posu-options-<?php echo esc_attr( $key ); ?>"
                                data-posu-options-toggle
                            >
                                <span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span>
                                <span class="screen-reader-text"><?php echo esc_html( sprintf( posu_t( 'Mostrar u ocultar ajustes de %s', 'Show or hide %s settings' ), $feature['title'] ) ); ?></span>
                            </button>
                            <div
                                id="posu-options-<?php echo esc_attr( $key ); ?>"
                                class="posu-feature-options"
                                data-posu-options
                                hidden
                            >
                                <?php if ( 'checkout_field_layout' === $key ) : ?>
                                    <?php $countries = posu_checkout_selling_countries(); ?>
                                    <div class="posu-field-row posu-field-full">
                                        <label for="posu-checkout-country"><?php echo esc_html( posu_t( 'País por defecto', 'Default country' ) ); ?></label>
                                        <select id="posu-checkout-country" name="posu_settings[woocommerce][checkout_default_country]" <?php disabled( empty( $countries ) ); ?>>
                                            <option value=""><?php echo esc_html( posu_t( 'Usar el valor de WooCommerce', 'Use WooCommerce default' ) ); ?></option>
                                            <?php foreach ( $countries as $code => $name ) : ?>
                                                <option value="<?php echo esc_attr( $code ); ?>" <?php selected( $settings['woocommerce']['checkout_default_country'], $code ); ?>><?php echo esc_html( $name ); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <p><?php echo esc_html( $countries
                                            ? posu_t( 'Busca un país de venta. Se respetan las direcciones guardadas y la selección del cliente.', 'Search countries you sell to. Saved addresses and customer choices take priority.' )
                                            : posu_t( 'No hay países de venta disponibles en WooCommerce.', 'No selling countries are available in WooCommerce.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'assets_styles' === $key ) : ?>
                                    <div class="posu-field-row posu-field-full">
                                        <label for="posu-styles-primary-color"><?php echo esc_html( posu_t( 'Color global', 'Global color' ) ); ?> <code>--color-web</code></label>
                                        <div class="posu-color-control">
                                            <input id="posu-styles-primary-color" type="color" class="<?php echo empty( $settings['styles']['primary_color'] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['styles']['primary_color'] ?: '#000000' ); ?>" data-posu-color-picker>
                                            <input type="text" name="posu_settings[styles][primary_color]" class="posu-color-text" value="<?php echo esc_attr( $settings['styles']['primary_color'] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( posu_t( 'Código hexadecimal del color global', 'Global color hexadecimal code' ) ); ?>" data-posu-color-value>
                                        </div>
                                        <p><?php echo esc_html( posu_t( 'Este valor se usa en los estilos de color activos. Déjalo vacío para conservar los colores del sitio.', 'Enabled color styles use this value. Leave it empty to keep the site colors.' ) ); ?></p>
                                    </div>

                                    <h3 class="posu-options-heading"><?php echo esc_html( posu_t( 'Barra de desplazamiento', 'Scrollbar' ) ); ?></h3>
                                    <div class="posu-field-full posu-scrollbar-fields">
                                        <div class="posu-field-row">
                                            <label for="posu-scrollbar-width"><?php echo esc_html( posu_t( 'Ancho', 'Width' ) ); ?></label>
                                            <div class="posu-number-control">
                                                <input id="posu-scrollbar-width" type="number" name="posu_settings[styles][scrollbar_width]" value="<?php echo esc_attr( $settings['styles']['scrollbar_width'] ); ?>" min="0" max="40" step="1">
                                                <span>px</span>
                                            </div>
                                        </div>
                                        <div class="posu-field-row">
                                            <label for="posu-scrollbar-track-color"><?php echo esc_html( posu_t( 'Color del carril', 'Track color' ) ); ?></label>
                                            <div class="posu-color-control">
                                                <input id="posu-scrollbar-track-color" type="color" class="<?php echo empty( $settings['styles']['scrollbar_track_color'] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['styles']['scrollbar_track_color'] ?: '#000000' ); ?>" data-posu-color-picker>
                                                <input type="text" name="posu_settings[styles][scrollbar_track_color]" class="posu-color-text" value="<?php echo esc_attr( $settings['styles']['scrollbar_track_color'] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( posu_t( 'Código hexadecimal del color del carril', 'Track color hexadecimal code' ) ); ?>" data-posu-color-value>
                                            </div>
                                        </div>
                                        <div class="posu-field-row">
                                            <label for="posu-scrollbar-thumb-color"><?php echo esc_html( posu_t( 'Color de la barra', 'Thumb color' ) ); ?></label>
                                            <div class="posu-color-control">
                                                <input id="posu-scrollbar-thumb-color" type="color" class="<?php echo empty( $settings['styles']['scrollbar_thumb_color'] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['styles']['scrollbar_thumb_color'] ?: '#000000' ); ?>" data-posu-color-picker>
                                                <input type="text" name="posu_settings[styles][scrollbar_thumb_color]" class="posu-color-text" value="<?php echo esc_attr( $settings['styles']['scrollbar_thumb_color'] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( posu_t( 'Código hexadecimal del color de la barra', 'Thumb color hexadecimal code' ) ); ?>" data-posu-color-value>
                                            </div>
                                        </div>
                                        <div class="posu-field-row">
                                            <label for="posu-scrollbar-radius"><?php echo esc_html( posu_t( 'Redondeado', 'Corner radius' ) ); ?></label>
                                            <div class="posu-number-control">
                                                <input id="posu-scrollbar-radius" type="number" name="posu_settings[styles][scrollbar_radius]" value="<?php echo esc_attr( $settings['styles']['scrollbar_radius'] ); ?>" min="0" max="50" step="1">
                                                <span>px</span>
                                            </div>
                                        </div>
                                        <p class="posu-scrollbar-hint"><?php echo esc_html( posu_t( 'Deja los campos vacíos para usar la barra del sitio. Pon el ancho en 0 px para ocultarla.', 'Leave the fields empty to use the site scrollbar. Set the width to 0 px to hide it.' ) ); ?></p>
                                    </div>

                                    <h3 class="posu-options-heading" id="posu-global-rules-heading"><?php echo esc_html( posu_t( 'Estilos individuales', 'Individual styles' ) ); ?></h3>
                                    <div class="posu-field-full" data-posu-global-rules role="group" aria-labelledby="posu-global-rules-heading">
                                        <div class="posu-global-rule-actions">
                                            <button type="button" class="button" data-posu-set-global-rules="1"><?php echo esc_html( posu_t( 'Activar todos', 'Enable all' ) ); ?></button>
                                            <button type="button" class="button" data-posu-set-global-rules="0"><?php echo esc_html( posu_t( 'Desactivar todos', 'Disable all' ) ); ?></button>
                                        </div>
                                        <div class="posu-global-rule-grid">
                                            <?php $rule_labels = posu_global_style_labels(); ?>
                                            <?php foreach ( posu_global_style_files() as $rule_key => $rule_file ) : ?>
                                                <label class="posu-switch posu-global-rule-toggle">
                                                    <span class="posu-global-rule-label"><?php echo esc_html( $rule_labels[ $rule_key ] ?? pathinfo( $rule_file, PATHINFO_FILENAME ) ); ?></span>
                                                    <input type="hidden" name="posu_settings[styles][rules][<?php echo esc_attr( $rule_key ); ?>]" value="0">
                                                    <input type="checkbox" role="switch" name="posu_settings[styles][rules][<?php echo esc_attr( $rule_key ); ?>]" value="1" <?php checked( ! empty( $settings['styles']['rules'][ $rule_key ] ) ); ?> data-posu-global-rule>
                                                    <span class="posu-switch-track" aria-hidden="true"><span></span></span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php elseif ( 'comments_control' === $key ) : ?>
                                    <?php posu_render_comments_settings( $settings['comments'] ); ?>
                                <?php elseif ( 'duplicate_page' === $key ) : ?>
                                    <?php posu_render_duplicate_settings( $settings['duplicate_page'] ); ?>
                                <?php elseif ( 'elementor_wishlist' === $key ) : ?>
                                    <div class="posu-field-row">
                                        <label for="posu-wishlist-page"><?php echo esc_html( posu_t( 'Página de Wishlist', 'Wishlist page' ) ); ?></label>
                                        <?php wp_dropdown_pages( array( 'id' => 'posu-wishlist-page', 'name' => 'posu_settings[wishlist][page_id]', 'selected' => $settings['wishlist']['page_id'], 'show_option_none' => posu_t( 'Seleccionar página', 'Select a page' ), 'option_none_value' => 0 ) ); ?>
                                        <p><?php echo esc_html( posu_t( 'Coloca Wishlist — Tabla en esa página. El icono con contador enlazará a ella.', 'Place Wishlist — Table on that page. The counter icon will link to it.' ) ); ?></p>
                                    </div>
                                    <div class="posu-field-row">
                                        <strong><?php echo esc_html( posu_t( 'Tres widgets', 'Three widgets' ) ); ?></strong>
                                        <p>Wishlist — <?php echo esc_html( posu_t( 'Tabla · Contador · Añadir', 'Table · Counter · Add' ) ); ?></p>
                                        <p><?php echo esc_html( posu_t( 'WooCommerce y Elementor deben estar activos. Diseño, iconos y textos se editan dentro de cada widget. No sustituye listas ni plantillas de otros plugins.', 'WooCommerce and Elementor must be active. Edit design, icons, and texts in each widget. Existing lists and templates from other plugins are not replaced.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'webp_compress' === $key && function_exists( 'posu_render_webp_compress_settings' ) ) : ?>
                                    <?php posu_render_webp_compress_settings( $settings['webp'] ); ?>
                                <?php elseif ( 'back_to_top' === $key ) : ?>
                                    <fieldset class="posu-btt-icon-picker posu-field-full">
                                        <legend><?php echo esc_html( posu_t( 'Tipo de icono', 'Icon type' ) ); ?></legend>
                                        <div class="posu-btt-icon-grid">
                                            <?php foreach ( posu_get_back_to_top_icon_options() as $icon_key => $icon_label ) : ?>
                                                <label>
                                                    <input type="radio" name="posu_settings[back_to_top][icon]" value="<?php echo esc_attr( $icon_key ); ?>" <?php checked( $settings['back_to_top']['icon'], $icon_key ); ?>>
                                                    <span>
                                                        <?php echo posu_back_to_top_icon_svg( $icon_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG fijo de la lista permitida. ?>
                                                        <small><?php echo esc_html( $icon_label ); ?></small>
                                                    </span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </fieldset>

                                    <h3 class="posu-options-heading"><?php echo esc_html( posu_t( 'Posición y movimiento', 'Position and movement' ) ); ?></h3>
                                    <div class="posu-field-row">
                                        <label for="posu-btt-position"><?php echo esc_html( posu_t( 'Posición del botón', 'Button position' ) ); ?></label>
                                        <select id="posu-btt-position" name="posu_settings[back_to_top][position]">
                                            <option value="bottom-right" <?php selected( $settings['back_to_top']['position'], 'bottom-right' ); ?>><?php echo esc_html( posu_t( 'Abajo a la derecha', 'Bottom right' ) ); ?></option>
                                            <option value="bottom-left" <?php selected( $settings['back_to_top']['position'], 'bottom-left' ); ?>><?php echo esc_html( posu_t( 'Abajo a la izquierda', 'Bottom left' ) ); ?></option>
                                        </select>
                                    </div>
                                    <div class="posu-field-row">
                                        <label for="posu-btt-shape"><?php echo esc_html( posu_t( 'Forma del botón', 'Button shape' ) ); ?></label>
                                        <select id="posu-btt-shape" name="posu_settings[back_to_top][shape]">
                                            <option value="circle" <?php selected( $settings['back_to_top']['shape'], 'circle' ); ?>><?php echo esc_html( posu_t( 'Circular', 'Circle' ) ); ?></option>
                                            <option value="rounded" <?php selected( $settings['back_to_top']['shape'], 'rounded' ); ?>><?php echo esc_html( posu_t( 'Redondeado', 'Rounded' ) ); ?></option>
                                            <option value="square" <?php selected( $settings['back_to_top']['shape'], 'square' ); ?>><?php echo esc_html( posu_t( 'Cuadrado', 'Square' ) ); ?></option>
                                        </select>
                                    </div>
                                    <div class="posu-field-row posu-btt-compact-field">
                                        <label for="posu-btt-vertical-margin"><?php echo esc_html( posu_t( 'Margen vertical', 'Vertical margin' ) ); ?></label>
                                        <div class="posu-number-control">
                                            <input id="posu-btt-vertical-margin" type="number" name="posu_settings[back_to_top][vertical_margin]" value="<?php echo esc_attr( $settings['back_to_top']['vertical_margin'] ); ?>" min="0" max="200" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="posu-field-row posu-btt-compact-field">
                                        <label for="posu-btt-horizontal-margin"><?php echo esc_html( posu_t( 'Margen horizontal', 'Horizontal margin' ) ); ?></label>
                                        <div class="posu-number-control">
                                            <input id="posu-btt-horizontal-margin" type="number" name="posu_settings[back_to_top][horizontal_margin]" value="<?php echo esc_attr( $settings['back_to_top']['horizontal_margin'] ); ?>" min="0" max="200" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="posu-field-row posu-btt-compact-field">
                                        <label for="posu-btt-offset"><?php echo esc_html( posu_t( 'Aparecer después', 'Show after' ) ); ?></label>
                                        <div class="posu-number-control">
                                            <input id="posu-btt-offset" type="number" name="posu_settings[back_to_top][offset]" value="<?php echo esc_attr( $settings['back_to_top']['offset'] ); ?>" min="0" max="5000" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="posu-field-row posu-btt-compact-field">
                                        <label for="posu-btt-duration"><?php echo esc_html( posu_t( 'Duración', 'Duration' ) ); ?></label>
                                        <div class="posu-number-control">
                                            <input id="posu-btt-duration" type="number" name="posu_settings[back_to_top][duration]" value="<?php echo esc_attr( $settings['back_to_top']['duration'] ); ?>" min="0" max="3000" step="50">
                                            <span>ms</span>
                                        </div>
                                    </div>

                                    <div class="posu-field-row posu-btt-compact-field">
                                        <label for="posu-btt-button-size"><?php echo esc_html( posu_t( 'Botón', 'Button' ) ); ?></label>
                                        <div class="posu-number-control">
                                            <input id="posu-btt-button-size" type="number" name="posu_settings[back_to_top][button_size]" value="<?php echo esc_attr( $settings['back_to_top']['button_size'] ); ?>" min="32" max="100" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="posu-field-row posu-btt-compact-field">
                                        <label for="posu-btt-icon-size"><?php echo esc_html( posu_t( 'Icono', 'Icon' ) ); ?></label>
                                        <div class="posu-number-control">
                                            <input id="posu-btt-icon-size" type="number" name="posu_settings[back_to_top][icon_size]" value="<?php echo esc_attr( $settings['back_to_top']['icon_size'] ); ?>" min="12" max="92" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="posu-field-row posu-btt-compact-field">
                                        <label for="posu-btt-border-size"><?php echo esc_html( posu_t( 'Borde', 'Border' ) ); ?></label>
                                        <div class="posu-number-control">
                                            <input id="posu-btt-border-size" type="number" name="posu_settings[back_to_top][border_size]" value="<?php echo esc_attr( $settings['back_to_top']['border_size'] ); ?>" min="0" max="10" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="posu-field-row posu-btt-compact-field">
                                        <label for="posu-btt-progress-size"><?php echo esc_html( posu_t( 'Progreso', 'Progress' ) ); ?></label>
                                        <div class="posu-number-control">
                                            <input id="posu-btt-progress-size" type="number" name="posu_settings[back_to_top][progress_size]" value="<?php echo esc_attr( $settings['back_to_top']['progress_size'] ); ?>" min="1" max="10" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>

                                    <?php
                                    $back_to_top_colors = array(
                                        'background_color' => array( posu_t( 'Color de fondo', 'Background color' ), '#FFFFFF' ),
                                        'border_color'     => array( posu_t( 'Color del borde', 'Border color' ), '#DCDCDE' ),
                                        'icon_color'       => array( posu_t( 'Color del icono', 'Icon color' ), '#1D2327' ),
                                        'progress_color'   => array( posu_t( 'Color del progreso', 'Progress color' ), '#3858E9' ),
                                    );
                                    ?>
                                    <?php foreach ( $back_to_top_colors as $color_key => $color_data ) : ?>
                                        <div class="posu-field-row">
                                            <label for="posu-btt-<?php echo esc_attr( str_replace( '_', '-', $color_key ) ); ?>"><?php echo esc_html( $color_data[0] ); ?></label>
                                            <div class="posu-color-control">
                                                <input id="posu-btt-<?php echo esc_attr( str_replace( '_', '-', $color_key ) ); ?>" type="color" class="<?php echo empty( $settings['back_to_top'][ $color_key ] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['back_to_top'][ $color_key ] ?: $color_data[1] ); ?>" data-posu-color-picker>
                                                <input type="text" name="posu_settings[back_to_top][<?php echo esc_attr( $color_key ); ?>]" class="posu-color-text" value="<?php echo esc_attr( $settings['back_to_top'][ $color_key ] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( $color_data[0] ); ?>" data-posu-color-value>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <fieldset class="posu-btt-visibility posu-field-full">
                                        <legend><?php echo esc_html( posu_t( 'Ocultar visibilidad por dispositivo', 'Hide visibility by device' ) ); ?></legend>
                                        <div class="posu-btt-visibility-grid">
                                            <label class="posu-check-control">
                                                <input type="checkbox" name="posu_settings[back_to_top][hide_mobile]" value="1" <?php checked( ! empty( $settings['back_to_top']['hide_mobile'] ) ); ?>>
                                                <span><?php echo esc_html( posu_t( 'Móvil', 'Mobile' ) ); ?></span>
                                            </label>
                                            <label class="posu-check-control">
                                                <input type="checkbox" name="posu_settings[back_to_top][hide_tablet]" value="1" <?php checked( ! empty( $settings['back_to_top']['hide_tablet'] ) ); ?>>
                                                <span>Tablet</span>
                                            </label>
                                            <label class="posu-check-control">
                                                <input type="checkbox" name="posu_settings[back_to_top][hide_desktop]" value="1" <?php checked( ! empty( $settings['back_to_top']['hide_desktop'] ) ); ?>>
                                                <span><?php echo esc_html( posu_t( 'Escritorio', 'Desktop' ) ); ?></span>
                                            </label>
                                        </div>
                                    </fieldset>
                                <?php elseif ( 'whatsapp_button' === $key ) : ?>
                                    <div class="posu-field-row posu-field-full posu-text-control">
                                        <label for="posu-whatsapp-phone"><?php echo esc_html( posu_t( 'Número de WhatsApp', 'WhatsApp number' ) ); ?></label>
                                        <input id="posu-whatsapp-phone" type="tel" name="posu_settings[whatsapp_button][phone_number]" value="<?php echo esc_attr( $settings['whatsapp_button']['phone_number'] ); ?>" inputmode="tel" autocomplete="tel" placeholder="+1 217 581 7106">
                                        <p><?php echo esc_html( posu_t( 'Incluya el código del país. Se guardarán únicamente los números necesarios para el enlace de WhatsApp.', 'Include the country code. Only the digits required by the WhatsApp link will be saved.' ) ); ?></p>
                                    </div>

                                    <h3 class="posu-options-heading"><?php echo esc_html( posu_t( 'Posición y movimiento', 'Position and movement' ) ); ?></h3>
                                    <div class="posu-field-row">
                                        <label for="posu-whatsapp-position"><?php echo esc_html( posu_t( 'Posición del botón', 'Button position' ) ); ?></label>
                                        <select id="posu-whatsapp-position" name="posu_settings[whatsapp_button][position]">
                                            <option value="bottom-right" <?php selected( $settings['whatsapp_button']['position'], 'bottom-right' ); ?>><?php echo esc_html( posu_t( 'Abajo a la derecha', 'Bottom right' ) ); ?></option>
                                            <option value="bottom-left" <?php selected( $settings['whatsapp_button']['position'], 'bottom-left' ); ?>><?php echo esc_html( posu_t( 'Abajo a la izquierda', 'Bottom left' ) ); ?></option>
                                        </select>
                                    </div>
                                    <div class="posu-field-row">
                                        <label for="posu-whatsapp-shape"><?php echo esc_html( posu_t( 'Forma del botón', 'Button shape' ) ); ?></label>
                                        <select id="posu-whatsapp-shape" name="posu_settings[whatsapp_button][shape]">
                                            <option value="circle" <?php selected( $settings['whatsapp_button']['shape'], 'circle' ); ?>><?php echo esc_html( posu_t( 'Circular', 'Circle' ) ); ?></option>
                                            <option value="rounded" <?php selected( $settings['whatsapp_button']['shape'], 'rounded' ); ?>><?php echo esc_html( posu_t( 'Redondeado', 'Rounded' ) ); ?></option>
                                            <option value="square" <?php selected( $settings['whatsapp_button']['shape'], 'square' ); ?>><?php echo esc_html( posu_t( 'Cuadrado', 'Square' ) ); ?></option>
                                        </select>
                                    </div>

                                    <?php
                                    $whatsapp_number_fields = array(
                                        'vertical_margin'   => array( posu_t( 'Margen vertical', 'Vertical margin' ), 'px', 0, 200, 1 ),
                                        'horizontal_margin' => array( posu_t( 'Margen horizontal', 'Horizontal margin' ), 'px', 0, 200, 1 ),
                                        'offset'            => array( posu_t( 'Aparecer después', 'Show after' ), 'px', 0, 5000, 1 ),
                                        'duration'          => array( posu_t( 'Duración', 'Duration' ), 'ms', 0, 3000, 50 ),
                                        'button_size'       => array( posu_t( 'Botón', 'Button' ), 'px', 32, 100, 1 ),
                                        'icon_size'         => array( posu_t( 'Icono', 'Icon' ), 'px', 12, 92, 1 ),
                                        'border_size'       => array( posu_t( 'Borde', 'Border' ), 'px', 0, 10, 1 ),
                                    );
                                    ?>
                                    <?php foreach ( $whatsapp_number_fields as $field_key => $field_data ) : ?>
                                        <div class="posu-field-row posu-btt-compact-field">
                                            <label for="posu-whatsapp-<?php echo esc_attr( str_replace( '_', '-', $field_key ) ); ?>"><?php echo esc_html( $field_data[0] ); ?></label>
                                            <div class="posu-number-control">
                                                <input id="posu-whatsapp-<?php echo esc_attr( str_replace( '_', '-', $field_key ) ); ?>" type="number" name="posu_settings[whatsapp_button][<?php echo esc_attr( $field_key ); ?>]" value="<?php echo esc_attr( $settings['whatsapp_button'][ $field_key ] ); ?>" min="<?php echo esc_attr( $field_data[2] ); ?>" max="<?php echo esc_attr( $field_data[3] ); ?>" step="<?php echo esc_attr( $field_data[4] ); ?>">
                                                <span><?php echo esc_html( $field_data[1] ); ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <?php
                                    $whatsapp_colors = array(
                                        'background_color' => array( posu_t( 'Color de fondo', 'Background color' ), '#25D366' ),
                                        'border_color'     => array( posu_t( 'Color del borde', 'Border color' ), '#25D366' ),
                                        'icon_color'       => array( posu_t( 'Color del icono', 'Icon color' ), '#FFFFFF' ),
                                    );
                                    ?>
                                    <?php foreach ( $whatsapp_colors as $color_key => $color_data ) : ?>
                                        <div class="posu-field-row">
                                            <label for="posu-whatsapp-<?php echo esc_attr( str_replace( '_', '-', $color_key ) ); ?>"><?php echo esc_html( $color_data[0] ); ?></label>
                                            <div class="posu-color-control">
                                                <input id="posu-whatsapp-<?php echo esc_attr( str_replace( '_', '-', $color_key ) ); ?>" type="color" class="<?php echo empty( $settings['whatsapp_button'][ $color_key ] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['whatsapp_button'][ $color_key ] ?: $color_data[1] ); ?>" data-posu-color-picker>
                                                <input type="text" name="posu_settings[whatsapp_button][<?php echo esc_attr( $color_key ); ?>]" class="posu-color-text" value="<?php echo esc_attr( $settings['whatsapp_button'][ $color_key ] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( $color_data[0] ); ?>" data-posu-color-value>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <fieldset class="posu-btt-visibility posu-field-full">
                                        <legend><?php echo esc_html( posu_t( 'Ocultar visibilidad por dispositivo', 'Hide visibility by device' ) ); ?></legend>
                                        <div class="posu-btt-visibility-grid">
                                            <label class="posu-check-control">
                                                <input type="checkbox" name="posu_settings[whatsapp_button][hide_mobile]" value="1" <?php checked( ! empty( $settings['whatsapp_button']['hide_mobile'] ) ); ?>>
                                                <span><?php echo esc_html( posu_t( 'Móvil', 'Mobile' ) ); ?></span>
                                            </label>
                                            <label class="posu-check-control">
                                                <input type="checkbox" name="posu_settings[whatsapp_button][hide_tablet]" value="1" <?php checked( ! empty( $settings['whatsapp_button']['hide_tablet'] ) ); ?>>
                                                <span>Tablet</span>
                                            </label>
                                            <label class="posu-check-control">
                                                <input type="checkbox" name="posu_settings[whatsapp_button][hide_desktop]" value="1" <?php checked( ! empty( $settings['whatsapp_button']['hide_desktop'] ) ); ?>>
                                                <span><?php echo esc_html( posu_t( 'Escritorio', 'Desktop' ) ); ?></span>
                                            </label>
                                        </div>
                                    </fieldset>
                                <?php elseif ( 'admin_branding' === $key ) : ?>
                                    <div class="posu-field-row posu-field-full posu-footer-editor">
                                        <label for="posu-admin-footer-html"><?php echo esc_html( posu_t( 'Texto del pie', 'Footer text' ) ); ?></label>
                                        <?php
                                        wp_editor(
                                            $settings['admin_branding']['footer_html'],
                                            'posu-admin-footer-html',
                                            array(
                                                'textarea_name' => 'posu_settings[admin_branding][footer_html]',
                                                'textarea_rows' => 5,
                                                'editor_height' => 120,
                                                'media_buttons' => false,
                                                'quicktags'     => false,
                                                'tinymce'       => array(
                                                    'menubar'  => false,
                                                    'toolbar1' => 'link',
                                                    'toolbar2' => '',
                                                    'toolbar3' => '',
                                                    'toolbar4' => '',
                                                ),
                                            )
                                        );
                                        ?>
                                        <p><?php echo esc_html( posu_t( 'Escriba el mensaje, seleccione una palabra o frase y pulse el botón de enlace.', 'Write the message, select a word or phrase, and press the link button.' ) ); ?></p>
                                    </div>
                                <?php elseif ( in_array( $key, array( 'elementor_email_admin_style', 'elementor_email_customer_style' ), true ) ) : ?>
                                    <div class="posu-field-row posu-field-full">
                                        <p><?php echo esc_html( posu_t( 'Se aplica al correo HTML cuando Mensaje está vacío o contiene únicamente [all-fields]. Si personalizas ese contenido en Elementor, se conserva tu correo. Los metadatos se eligen en la acción Email correspondiente.', 'Applies to HTML email when Message is empty or contains only [all-fields]. If you customize that content in Elementor, your email is preserved. Choose metadata in the corresponding Email action.' ) ); ?></p>
                                        <?php if ( 'elementor_email_customer_style' === $key ) : ?>
                                            <p><?php echo esc_html( posu_t( 'Configura primero Email 2 y su destinatario en Elementor. Esta utilidad no añade envíos ni cambia destinatarios.', 'Configure Email 2 and its recipient in Elementor first. This utility does not add sends or change recipients.' ) ); ?></p>
                                            <label for="posu-customer-email-message"><?php echo esc_html( posu_t( 'Mensaje de confirmación', 'Confirmation message' ) ); ?></label>
                                            <textarea id="posu-customer-email-message" name="posu_settings[elementor_emails][customer_message]" rows="4" placeholder="<?php echo esc_attr( posu_t( 'Gracias por ponerte en contacto con nosotros. Hemos recibido tu mensaje correctamente.', 'Thank you for contacting us. We have received your message successfully.' ) ); ?>"><?php echo esc_textarea( $settings['elementor_emails']['customer_message'] ); ?></textarea>
                                            <p><?php echo esc_html( posu_t( 'Vacío: mensaje genérico según el idioma de WordPress. El texto personalizado se muestra tal como lo escribas, sin códigos de campo.', 'Empty: generic message in the WordPress language. Custom text is displayed as written, without field shortcodes.' ) ); ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif ( 'elementor_form_security' === $key ) : ?>
                                    <fieldset class="posu-field-full posu-form-security-settings" aria-describedby="posu-form-security-help">
                                        <legend><?php echo esc_html( posu_t( 'Tiempo entre envíos', 'Time between submissions' ) ); ?></legend>
                                        <div class="posu-form-security-fields">
                                            <?php foreach ( posu_form_security_fields() as $unit => $field ) : ?>
                                                <div class="posu-field-row">
                                                    <label for="posu-form-security-<?php echo esc_attr( $unit ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                                    <input id="posu-form-security-<?php echo esc_attr( $unit ); ?>" type="number" name="posu_settings[form_security][<?php echo esc_attr( $unit ); ?>]" value="<?php echo esc_attr( $settings['form_security'][ $unit ] ); ?>" min="0" max="<?php echo esc_attr( $field['max'] ); ?>" step="1" inputmode="numeric">
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <p id="posu-form-security-help"><?php echo esc_html( posu_t( 'La espera comienza al completar un envío y se comparte entre los formularios del sitio. Pon los tres valores en 0 para permitir envíos sin espera.', 'The wait starts after a successful submission and is shared across the site’s forms. Set all three values to 0 to allow submissions without a wait.' ) ); ?></p>
                                    </fieldset>
                                <?php elseif ( 'elementor_appointments' === $key ) : ?>
                                    <div class="posu-field-row posu-field-full">
                                        <p><?php echo esc_html( posu_t( 'Guarda los cambios y abre la agenda para configurar horarios, días libres y reservas. Añade después un campo Cita al formulario de Elementor.', 'Save changes and open the calendar to configure working hours, days off and bookings. Then add an Appointment field to your Elementor form.' ) ); ?></p>
                                        <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=posu-appointments' ) ); ?>"><?php echo esc_html( posu_t( 'Abrir agenda de citas', 'Open appointment calendar' ) ); ?></a>
                                    </div>
                                <?php elseif ( 'elementor_phone_mask' === $key ) : ?>
                                    <div class="posu-field-row posu-field-full">
                                        <fieldset class="posu-phone-modes">
                                            <legend><?php echo esc_html( posu_t( 'Tipo de campo telefónico', 'Phone field type' ) ); ?></legend>
                                            <label>
                                                <input type="radio" name="posu_settings[phone][mode]" value="area_code" <?php checked( $settings['phone']['mode'], 'area_code' ); ?> data-posu-phone-mode>
                                                <span>
                                                    <strong><?php echo esc_html( posu_t( 'Sin banderas', 'Without flags' ) ); ?></strong>
                                                    <small><?php echo esc_html( posu_t( 'Código de área y formato actual.', 'Area code with the current format.' ) ); ?></small>
                                                </span>
                                            </label>
                                            <label>
                                                <input type="radio" name="posu_settings[phone][mode]" value="international" <?php checked( $settings['phone']['mode'], 'international' ); ?> data-posu-phone-mode>
                                                <span>
                                                    <strong><?php echo esc_html( posu_t( 'Con bandera', 'With flag' ) ); ?></strong>
                                                    <small><?php echo esc_html( posu_t( 'Selector internacional con prefijo de país.', 'International selector with country calling code.' ) ); ?></small>
                                                </span>
                                            </label>
                                        </fieldset>
                                    </div>
                                    <div class="posu-phone-international posu-field-full" data-posu-phone-international<?php echo 'international' === $settings['phone']['mode'] ? '' : ' hidden'; ?>>
                                        <div class="posu-field-row posu-field-full">
                                            <label for="posu-phone-language"><?php echo esc_html( posu_t( 'Idioma predeterminado de países y buscador', 'Default language for countries and search' ) ); ?></label>
                                            <select id="posu-phone-language" name="posu_settings[phone][language]" data-posu-country-language>
                                                <option value="es" <?php selected( $settings['phone']['language'], 'es' ); ?>><?php echo esc_html( posu_t( 'Español', 'Spanish' ) ); ?></option>
                                                <option value="en" <?php selected( $settings['phone']['language'], 'en' ); ?>>English</option>
                                            </select>
                                            <p><?php echo esc_html( posu_t( 'Se usa como respaldo. Si la página declara español o inglés, el selector adopta automáticamente ese idioma.', 'Used as a fallback. If the page declares Spanish or English, the selector automatically adopts that language.' ) ); ?></p>
                                        </div>
                                        <div class="posu-primary-countries">
                                            <div class="posu-field-row">
                                                <label for="posu-primary-country-1"><?php echo esc_html( posu_t( 'País principal 1', 'Primary country 1' ) ); ?></label>
                                                <select id="posu-primary-country-1" name="posu_settings[phone][primary_countries][]" data-posu-primary-country data-selected="<?php echo esc_attr( $settings['phone']['primary_countries'][0] ?? '' ); ?>"></select>
                                            </div>
                                            <div class="posu-field-row">
                                                <label for="posu-primary-country-2"><?php echo esc_html( posu_t( 'País principal 2', 'Primary country 2' ) ); ?></label>
                                                <select id="posu-primary-country-2" name="posu_settings[phone][primary_countries][]" data-posu-primary-country data-selected="<?php echo esc_attr( $settings['phone']['primary_countries'][1] ?? '' ); ?>"></select>
                                            </div>
                                        </div>
                                        <div class="posu-country-selector-header">
                                            <div>
                                                <strong><?php echo esc_html( posu_t( 'Países disponibles', 'Available countries' ) ); ?></strong>
                                                <p><?php echo esc_html( posu_t( 'Los códigos seleccionados aparecerán en el selector del formulario.', 'The selected codes will appear in the form selector.' ) ); ?></p>
                                            </div>
                                            <label class="posu-select-all-countries">
                                                <input type="checkbox" data-posu-select-all-countries>
                                                <span><?php echo esc_html( posu_t( 'Seleccionar todos', 'Select all' ) ); ?></span>
                                            </label>
                                        </div>
                                        <div class="posu-country-code-grid" data-posu-country-grid></div>
                                    </div>
                                <?php elseif ( 'woocommerce_embedded_store' === $key ) : ?>
                                    <?php posu_store_admin( $settings['embedded_store'] ); ?>
                                <?php elseif ( 'woocommerce_smart_filter' === $key ) : ?>
                                    <div class="posu-field-row posu-field-full">
                                        <p><?php echo esc_html( posu_t( 'Activa y guarda para abrir Smart Filter en el menú de WordPress. Crea un grupo, publícalo y selecciónalo en el widget Smart Filter y en la consulta de tu Loop Grid de productos.', 'Enable and save to open Smart Filter in the WordPress menu. Create and publish a group, then select it in the Smart Filter widget and in your product Loop Grid query.' ) ); ?></p>
                                        <?php if ( class_exists( 'WooCommerce' ) && current_user_can( 'manage_woocommerce' ) ) : ?>
                                            <p data-posu-saved-feature-link="woocommerce_smart_filter"<?php echo $enabled ? '' : ' hidden'; ?>>
                                                <a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=posu_smart_filter' ) ); ?>"><?php echo esc_html( posu_t( 'Abrir Smart Filter', 'Open Smart Filter' ) ); ?></a>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif ( 'woocommerce_product_price' === $key ) : ?>
                                    <div class="posu-field-row posu-field-full">
                                        <p><?php echo esc_html( posu_t( 'Guarda y busca «Precio en oferta» en la categoría de la suite en Elementor. Configura alineación vertical y horizontal, separación y los estilos de cada precio en el widget. Requiere WooCommerce y Elementor.', 'Save and find “Sale price” in the suite category in Elementor. Configure vertical and horizontal alignment, gap and each price style in the widget. Requires WooCommerce and Elementor.' ) ); ?></p>
                                        <p><?php echo esc_html( posu_t( 'Con oferta muestra el original tachado. Sin oferta, el precio normal adopta el estilo del precio actual. Colócalo en plantillas de producto o Loops; los importes siguen la moneda y los impuestos de la tienda.', 'Shows the crossed-out original during a sale. Without a sale, the regular price takes the current-price style. Place it in product templates or Loops; amounts follow the shop currency and tax display.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'woocommerce_product_savings' === $key ) : ?>
                                    <div class="posu-field-row posu-field-full">
                                        <p><?php echo esc_html( posu_t( 'Guarda y busca el widget «Valor relativo y absoluto» en Elementor. Elige porcentaje o importe y configura el texto, fondo, borde y redondeado en el propio widget. Requiere WooCommerce y Elementor.', 'Save and find the “Relative and absolute savings” widget in Elementor. Choose percentage or amount and configure text, background, border and radius in the widget. Requires WooCommerce and Elementor.' ) ); ?></p>
                                        <p><?php echo esc_html( posu_t( 'Colócalo junto al precio en la plantilla de producto o en un Loop. Se oculta sin oferta; en productos variables espera a que se elija una variación. No modifica los precios ni añade descuentos.', 'Place it beside the price in a product template or Loop. Hidden without a sale; variable products wait for a variation to be selected. It does not change prices or apply discounts.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'woocommerce_quantity_buttons' === $key ) : ?>
                                    <?php posu_render_quantity_settings( $settings['quantity_buttons'] ); ?>
                                <?php elseif ( 'woocommerce_auto_cart' === $key ) : ?>
                                    <div class="posu-field-row posu-field-full">
                                        <label for="posu-cart-update-delay"><?php echo esc_html( posu_t( 'Espera antes de actualizar', 'Delay before updating' ) ); ?></label>
                                        <div class="posu-number-control">
                                            <input id="posu-cart-update-delay" type="number" name="posu_settings[woocommerce][cart_update_delay]" value="<?php echo esc_attr( $settings['woocommerce']['cart_update_delay'] ); ?>" min="0" max="30" step="0.1" inputmode="decimal">
                                            <span><?php echo esc_html( posu_t( 'segundos', 'seconds' ) ); ?></span>
                                        </div>
                                        <p><?php echo esc_html( posu_t( 'La espera comienza después del último cambio de cantidad. Use 0 para actualizar inmediatamente.', 'The delay starts after the last quantity change. Use 0 to update immediately.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'woocommerce_shipping' === $key ) : ?>
                                    <?php
                                    $extra_fees_enabled = ! empty( $settings['woocommerce']['extra_fees_enabled'] );
                                    $extra_fee_label = isset( $settings['woocommerce']['extra_fee_label'] ) ? (string) $settings['woocommerce']['extra_fee_label'] : 'Extra Fees';
                                    $extra_fee_mode = 'percentage' === $settings['woocommerce']['extra_fee_mode'] ? 'percentage' : 'fixed';
                                    $extra_fee_rules = is_array( $settings['woocommerce']['extra_fee_rules'] ) ? $settings['woocommerce']['extra_fee_rules'] : array();
                                    $currency_symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '$';
                                    ?>
                                    <div class="posu-extra-fee-master posu-field-full">
                                        <div>
                                            <strong><?php echo esc_html( posu_t( 'Extra Fees', 'Extra Fees' ) ); ?></strong>
                                            <p><?php echo esc_html( posu_t( 'Añade un cargo fijo o porcentual según el rango del subtotal.', 'Adds a fixed or percentage fee based on the subtotal range.' ) ); ?></p>
                                        </div>
                                        <label class="posu-switch">
                                            <span class="screen-reader-text"><?php echo esc_html( posu_t( 'Activar Extra Fees', 'Enable Extra Fees' ) ); ?></span>
                                            <input
                                                type="checkbox"
                                                name="posu_settings[woocommerce][extra_fees_enabled]"
                                                value="1"
                                                <?php checked( $extra_fees_enabled ); ?>
                                                data-posu-extra-fees-toggle
                                            >
                                            <span class="posu-switch-track" aria-hidden="true"><span></span></span>
                                        </label>
                                    </div>

                                    <div class="posu-extra-fee-settings posu-field-full" data-posu-extra-fee-settings<?php echo $extra_fees_enabled ? '' : ' hidden'; ?>>
                                    <fieldset class="posu-extra-fee-modes posu-field-full" data-posu-extra-fee-modes>
                                        <legend><?php echo esc_html( posu_t( 'Tipo de cargo', 'Fee type' ) ); ?></legend>
                                        <label>
                                            <input type="radio" name="posu_settings[woocommerce][extra_fee_mode]" value="fixed" <?php checked( $extra_fee_mode, 'fixed' ); ?> data-posu-extra-fee-mode>
                                            <span>
                                                <strong><?php echo esc_html( posu_t( 'Precio fijo', 'Fixed price' ) ); ?></strong>
                                                <small><?php echo esc_html( posu_t( 'Cobra el importe indicado para el tramo.', 'Charges the amount entered for the tier.' ) ); ?></small>
                                            </span>
                                        </label>
                                        <label>
                                            <input type="radio" name="posu_settings[woocommerce][extra_fee_mode]" value="percentage" <?php checked( $extra_fee_mode, 'percentage' ); ?> data-posu-extra-fee-mode>
                                            <span>
                                                <strong><?php echo esc_html( posu_t( 'Porcentaje', 'Percentage' ) ); ?></strong>
                                                <small><?php echo esc_html( posu_t( 'Calcula el porcentaje sobre el subtotal.', 'Calculates the percentage from the subtotal.' ) ); ?></small>
                                            </span>
                                        </label>
                                    </fieldset>

                                    <div
                                        class="posu-extra-fee-builder posu-field-full"
                                        data-posu-extra-fee-builder
                                        data-currency-symbol="<?php echo esc_attr( $currency_symbol ); ?>"
                                        data-fixed-label="<?php echo esc_attr( posu_t( 'Cargo fijo', 'Fixed fee' ) ); ?>"
                                        data-percentage-label="<?php echo esc_attr( posu_t( 'Porcentaje', 'Percentage' ) ); ?>"
                                    >
                                        <div class="posu-extra-fee-builder-header">
                                            <div>
                                                <strong><?php echo esc_html( posu_t( 'Tramos por subtotal', 'Subtotal tiers' ) ); ?></strong>
                                                <p><?php echo esc_html( posu_t( 'El cargo cambia cuando el subtotal entra en uno de los rangos configurados.', 'The fee changes when the subtotal falls within a configured range.' ) ); ?></p>
                                            </div>
                                            <button type="button" class="button" data-posu-extra-fee-add>
                                                <span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
                                                <?php echo esc_html( posu_t( 'Agregar otro', 'Add another' ) ); ?>
                                            </button>
                                        </div>

                                        <div class="posu-extra-fee-label-setting">
                                            <label for="posu-extra-fee-label"><?php echo esc_html( posu_t( 'Nombre en el frontend', 'Frontend label' ) ); ?></label>
                                            <input
                                                id="posu-extra-fee-label"
                                                type="text"
                                                name="posu_settings[woocommerce][extra_fee_label]"
                                                value="<?php echo esc_attr( $extra_fee_label ); ?>"
                                                maxlength="60"
                                                placeholder="<?php echo esc_attr( posu_t( 'Ej.: Cargo de manejo', 'Example: Handling fee' ) ); ?>"
                                            >
                                            <p><?php echo esc_html( posu_t( 'Este nombre aparecerá en el resumen del pedido. Máximo 60 caracteres.', 'This name appears in the order summary. Maximum 60 characters.' ) ); ?></p>
                                        </div>

                                        <div class="posu-extra-fee-rules" data-posu-extra-fee-rules>
                                            <?php foreach ( $extra_fee_rules as $rule_index => $rule ) : ?>
                                                <div class="posu-extra-fee-rule" data-posu-extra-fee-rule>
                                                    <div class="posu-field-row">
                                                        <label><?php echo esc_html( posu_t( 'Desde', 'From' ) ); ?></label>
                                                        <div class="posu-number-control">
                                                            <span><?php echo esc_html( $currency_symbol ); ?></span>
                                                            <input type="number" name="posu_settings[woocommerce][extra_fee_rules][<?php echo esc_attr( $rule_index ); ?>][min]" value="<?php echo esc_attr( $rule['min'] ); ?>" min="0" max="999999999" step="0.01" inputmode="decimal" data-posu-extra-fee-min>
                                                        </div>
                                                    </div>
                                                    <div class="posu-field-row">
                                                        <label><?php echo esc_html( posu_t( 'Hasta', 'To' ) ); ?></label>
                                                        <div class="posu-number-control">
                                                            <span><?php echo esc_html( $currency_symbol ); ?></span>
                                                            <input type="number" name="posu_settings[woocommerce][extra_fee_rules][<?php echo esc_attr( $rule_index ); ?>][max]" value="<?php echo esc_attr( $rule['max'] ); ?>" min="0" max="999999999" step="0.01" inputmode="decimal" data-posu-extra-fee-max>
                                                        </div>
                                                    </div>
                                                    <div class="posu-field-row">
                                                        <label data-posu-extra-fee-amount-label><?php echo esc_html( 'percentage' === $extra_fee_mode ? posu_t( 'Porcentaje', 'Percentage' ) : posu_t( 'Cargo fijo', 'Fixed fee' ) ); ?></label>
                                                        <div class="posu-number-control">
                                                            <input type="number" name="posu_settings[woocommerce][extra_fee_rules][<?php echo esc_attr( $rule_index ); ?>][amount]" value="<?php echo esc_attr( $rule['amount'] ); ?>" min="0" max="<?php echo 'percentage' === $extra_fee_mode ? '100' : '999999999'; ?>" step="0.01" inputmode="decimal" data-posu-extra-fee-amount>
                                                            <span data-posu-extra-fee-unit><?php echo esc_html( 'percentage' === $extra_fee_mode ? '%' : $currency_symbol ); ?></span>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="button-link-delete posu-extra-fee-remove" data-posu-extra-fee-remove aria-label="<?php echo esc_attr( posu_t( 'Eliminar este tramo', 'Remove this tier' ) ); ?>">
                                                        <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                                        <span><?php echo esc_html( posu_t( 'Eliminar', 'Remove' ) ); ?></span>
                                                    </button>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <p class="posu-extra-fee-empty" data-posu-extra-fee-empty<?php echo empty( $extra_fee_rules ) ? '' : ' hidden'; ?>>
                                            <?php echo esc_html( posu_t( 'Agregue al menos un tramo para aplicar el cargo.', 'Add at least one tier to apply the fee.' ) ); ?>
                                        </p>
                                    </div>

                                    <template data-posu-extra-fee-template>
                                        <div class="posu-extra-fee-rule" data-posu-extra-fee-rule>
                                            <div class="posu-field-row">
                                                <label><?php echo esc_html( posu_t( 'Desde', 'From' ) ); ?></label>
                                                <div class="posu-number-control">
                                                    <span><?php echo esc_html( $currency_symbol ); ?></span>
                                                    <input type="number" min="0" max="999999999" step="0.01" inputmode="decimal" data-posu-extra-fee-min>
                                                </div>
                                            </div>
                                            <div class="posu-field-row">
                                                <label><?php echo esc_html( posu_t( 'Hasta', 'To' ) ); ?></label>
                                                <div class="posu-number-control">
                                                    <span><?php echo esc_html( $currency_symbol ); ?></span>
                                                    <input type="number" min="0" max="999999999" step="0.01" inputmode="decimal" data-posu-extra-fee-max>
                                                </div>
                                            </div>
                                            <div class="posu-field-row">
                                                <label data-posu-extra-fee-amount-label><?php echo esc_html( posu_t( 'Cargo fijo', 'Fixed fee' ) ); ?></label>
                                                <div class="posu-number-control">
                                                    <input type="number" min="0" max="999999999" step="0.01" inputmode="decimal" data-posu-extra-fee-amount>
                                                    <span data-posu-extra-fee-unit><?php echo esc_html( $currency_symbol ); ?></span>
                                                </div>
                                            </div>
                                            <button type="button" class="button-link-delete posu-extra-fee-remove" data-posu-extra-fee-remove aria-label="<?php echo esc_attr( posu_t( 'Eliminar este tramo', 'Remove this tier' ) ); ?>">
                                                <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                                <span><?php echo esc_html( posu_t( 'Eliminar', 'Remove' ) ); ?></span>
                                            </button>
                                        </div>
                                    </template>
                                    </div>
                                <?php elseif ( 'variation_swatches' === $key && function_exists( 'posu_render_variation_swatches_settings' ) ) : ?>
                                    <?php posu_render_variation_swatches_settings( $settings['variation_swatches'] ); ?>
                                <?php elseif ( 'woocommerce_product_hover_image' === $key ) : ?>
                                    <div class="posu-field-row posu-field-full">
                                        <label for="posu-product-hover-fade-seconds"><?php echo esc_html( posu_t( 'Duración del fade', 'Fade duration' ) ); ?></label>
                                        <div class="posu-number-control">
                                            <input id="posu-product-hover-fade-seconds" type="number" name="posu_settings[woocommerce][product_hover_fade_seconds]" value="<?php echo esc_attr( $settings['woocommerce']['product_hover_fade_seconds'] ); ?>" min="0" max="5" step="0.1" inputmode="decimal">
                                            <span><?php echo esc_html( posu_t( 'segundos', 'seconds' ) ); ?></span>
                                        </div>
                                        <p><?php echo esc_html( posu_t( 'Controla el tiempo de desvanecimiento al mostrar y ocultar la imagen de la galería.', 'Controls the fade time when showing and hiding the gallery image.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'login_customization' === $key ) : ?>
                                <div class="posu-field-row">
                                    <label for="posu-primary-color"><?php echo esc_html( posu_t( 'Color principal', 'Primary color' ) ); ?></label>
                                    <div class="posu-color-control">
                                        <input id="posu-primary-color" type="color" class="<?php echo empty( $settings['login']['primary_color'] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['login']['primary_color'] ?: '#000000' ); ?>" data-posu-color-picker>
                                        <input type="text" name="posu_settings[login][primary_color]" class="posu-color-text" value="<?php echo esc_attr( $settings['login']['primary_color'] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( posu_t( 'Código hexadecimal del color principal', 'Primary color hexadecimal code' ) ); ?>" data-posu-color-value>
                                    </div>
                                    <p><?php echo esc_html( posu_t( 'Se usa en el botón, el foco de los campos y los controles seleccionados.', 'Used for the button, field focus, and selected controls.' ) ); ?></p>
                                </div>
                                <div class="posu-field-row">
                                    <label for="posu-button-text-color"><?php echo esc_html( posu_t( 'Color del texto del botón', 'Button text color' ) ); ?></label>
                                    <div class="posu-color-control">
                                        <input id="posu-button-text-color" type="color" class="<?php echo empty( $settings['login']['button_text_color'] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['login']['button_text_color'] ?: '#000000' ); ?>" data-posu-color-picker>
                                        <input type="text" name="posu_settings[login][button_text_color]" class="posu-color-text" value="<?php echo esc_attr( $settings['login']['button_text_color'] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( posu_t( 'Código hexadecimal del texto del botón', 'Button text color hexadecimal code' ) ); ?>" data-posu-color-value>
                                    </div>
                                    <p><?php echo esc_html( posu_t( 'Se aplica al texto “Log In” del botón de acceso.', 'Applied to the “Log In” button text.' ) ); ?></p>
                                </div>
                                <div class="posu-field-row posu-logo-field">
                                    <label for="posu-login-logo"><?php echo esc_html( posu_t( 'Logotipo', 'Logo' ) ); ?></label>
                                    <div class="posu-media-control">
                                        <input id="posu-login-logo" type="url" name="posu_settings[login][logo_url]" value="<?php echo esc_attr( $settings['login']['logo_url'] ); ?>" placeholder="https://...">
                                        <button type="button" class="button" data-posu-media><?php echo esc_html( posu_t( 'Elegir imagen', 'Choose image' ) ); ?></button>
                                        <button type="button" class="button posu-remove-image" data-posu-media-remove aria-label="<?php echo esc_attr( posu_t( 'Quitar logotipo', 'Remove logo' ) ); ?>" title="<?php echo esc_attr( posu_t( 'Quitar logotipo', 'Remove logo' ) ); ?>">
                                            <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                        </button>
                                    </div>
                                    <div class="posu-logo-preview" data-posu-logo-preview<?php echo empty( $settings['login']['logo_url'] ) ? ' hidden' : ''; ?>>
                                        <img src="<?php echo esc_url( $settings['login']['logo_url'] ); ?>" alt="<?php echo esc_attr( posu_t( 'Vista previa del logotipo', 'Logo preview' ) ); ?>">
                                    </div>
                                </div>
                                <div class="posu-field-row">
                                    <label for="posu-logo-width"><?php echo esc_html( posu_t( 'Ancho del logotipo', 'Logo width' ) ); ?></label>
                                    <div class="posu-number-control">
                                        <input id="posu-logo-width" type="number" name="posu_settings[login][logo_width]" value="<?php echo esc_attr( $settings['login']['logo_width'] ); ?>" min="50" max="600" step="1">
                                        <span>px</span>
                                    </div>
                                    <p><?php echo esc_html( posu_t( 'Puede ajustarse entre 50 y 600 píxeles.', 'It can be adjusted between 50 and 600 pixels.' ) ); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
            </div>

            <div class="posu-save-bar">
                <p data-posu-save-status role="status" aria-live="polite" aria-atomic="true"><?php echo esc_html( posu_t( 'Los cambios se aplican al guardar.', 'Changes are applied when saved.' ) ); ?></p>
                <?php submit_button( posu_t( 'Guardar cambios', 'Save changes' ), 'primary', 'submit', false ); ?>
            </div>
        </form>
    </div>
    <?php
}
