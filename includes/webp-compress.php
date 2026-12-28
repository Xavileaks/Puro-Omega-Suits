<?php
/**
 * Conversión y entrega WebP para Puro Omega Suits.
 *
 * El flujo se inspira en QuickWebP 4.1.2 (GPL-2.0+), pero está implementado
 * específicamente para la suite, sin AVIF, licencias ni servicios externos.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Devuelve los ajustes normalizados del módulo.
 *
 * @return array
 */
function posu_webp_get_settings() {
    $settings = posu_get_settings();

    return isset( $settings['webp'] ) && is_array( $settings['webp'] )
        ? $settings['webp']
        : array();
}

/**
 * Traduce la opción visual a calidad WebP.
 *
 * @return int
 */
function posu_webp_get_quality() {
    $settings = posu_webp_get_settings();
    $quality  = isset( $settings['quality'] ) ? $settings['quality'] : 'high';
    $values   = array(
        'low'        => 50,
        'medium'     => 60,
        'high'       => 75,
        'extra_high' => 90,
    );

    return isset( $values[ $quality ] ) ? $values[ $quality ] : 75;
}

/**
 * Comprueba si otro optimizador podría procesar la misma subida.
 *
 * @return bool
 */
function posu_webp_has_quickwebp_conflict() {
    return defined( 'QUICKWEBP_VERSION' ) || class_exists( 'Quickwebp_Image_Optimizer', false );
}

/**
 * Comprueba si el editor de imágenes disponible puede escribir WebP.
 *
 * @return bool
 */
function posu_webp_is_supported() {
    return function_exists( 'wp_image_editor_supports' )
        && wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) );
}

/**
 * Estado efectivo del módulo en cada petición.
 *
 * @return bool
 */
function posu_webp_runtime_active() {
    return posu_feature_enabled( 'webp_compress' )
        && posu_webp_is_supported()
        && ! posu_webp_has_quickwebp_conflict();
}

/**
 * Limpia el nombre conservando su extensión.
 *
 * @param string $filename Nombre recibido.
 * @return string
 */
function posu_webp_clean_filename( $filename ) {
    $extension = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
    $basename  = pathinfo( $filename, PATHINFO_FILENAME );
    $basename  = sanitize_title( $basename );

    if ( '' === $basename ) {
        $basename = 'image';
    }

    return $extension ? $basename . '.' . $extension : $basename;
}

/**
 * Crea un archivo WebP con la calidad configurada.
 *
 * @param string $source      Archivo origen.
 * @param string $destination Archivo WebP de salida.
 * @param bool   $compare     Comparar pesos antes de aceptar, cuando proceda.
 * @return bool
 */
function posu_webp_create_file( $source, $destination, $compare = true ) {
    if ( ! is_readable( $source ) ) {
        return false;
    }

    $editor = wp_get_image_editor( $source );

    if ( is_wp_error( $editor ) ) {
        return false;
    }

    if ( method_exists( $editor, 'maybe_exif_rotate' ) ) {
        $editor->maybe_exif_rotate();
    }

    $editor->set_quality( posu_webp_get_quality() );
    $saved = $editor->save( $destination, 'image/webp' );

    if ( is_wp_error( $saved ) || empty( $saved['path'] ) || ! is_file( $saved['path'] ) ) {
        return false;
    }

    if ( $compare && filesize( $saved['path'] ) >= filesize( $source ) ) {
        wp_delete_file( $saved['path'] );
        return false;
    }

    return true;
}

/**
 * Procesa el original antes de que WordPress lo mueva a uploads.
 *
 * @param array $file Datos de la subida.
 * @return array
 */
function posu_webp_prepare_upload( $file ) {
    if ( ! posu_webp_runtime_active() || ! is_array( $file ) || empty( $file['tmp_name'] ) || ! empty( $file['error'] ) ) {
        return $file;
    }

    $settings = posu_webp_get_settings();

    if ( ! empty( $settings['cleanup_filename'] ) && ! empty( $file['name'] ) ) {
        $file['name'] = posu_webp_clean_filename( $file['name'] );
    }

    $mime = wp_get_image_mime( $file['tmp_name'] );

    if ( ! in_array( $mime, array( 'image/jpeg', 'image/png', 'image/webp' ), true ) ) {
        return $file;
    }

    if ( 'image/webp' === $mime && ! empty( $settings['ignore_webp'] ) ) {
        return $file;
    }

    // Al conservar originales, los WebP alternativos se crean después de generar los tamaños.
    if ( ! empty( $settings['save_original'] ) ) {
        return $file;
    }

    $destination = trailingslashit( dirname( $file['tmp_name'] ) )
        . wp_unique_filename( dirname( $file['tmp_name'] ), pathinfo( $file['name'], PATHINFO_FILENAME ) . '.webp' );

    if ( ! posu_webp_create_file( $file['tmp_name'], $destination, false ) ) {
        return $file;
    }

    // Conserva la ruta temporal original para superar la validación is_uploaded_file().
    if ( ! copy( $destination, $file['tmp_name'] ) ) {
        wp_delete_file( $destination );
        return $file;
    }

    wp_delete_file( $destination );
    $file['name']     = pathinfo( $file['name'], PATHINFO_FILENAME ) . '.webp';
    $file['type']     = 'image/webp';
    $file['size']     = filesize( $file['tmp_name'] );

    return $file;
}
add_filter( 'wp_handle_upload_prefilter', 'posu_webp_prepare_upload', 20 );

/**
 * Lista el original y todos sus tamaños generados.
 *
 * @param int   $attachment_id ID del adjunto.
 * @param array $metadata      Metadatos de WordPress.
 * @return array
 */
function posu_webp_attachment_files( $attachment_id, $metadata ) {
    $attached = get_attached_file( $attachment_id );

    if ( ! $attached ) {
        return array();
    }

    $directory = dirname( $attached );
    $files     = array( $attached );

    if ( ! empty( $metadata['sizes'] ) && is_array( $metadata['sizes'] ) ) {
        foreach ( $metadata['sizes'] as $size ) {
            if ( ! empty( $size['file'] ) ) {
                $files[] = trailingslashit( $directory ) . wp_basename( $size['file'] );
            }
        }
    }

    if ( ! empty( $metadata['original_image'] ) ) {
        $files[] = trailingslashit( $directory ) . wp_basename( $metadata['original_image'] );
    }

    return array_values( array_unique( array_filter( $files, 'is_file' ) ) );
}

/**
 * Elimina los WebP alternativos registrados para un adjunto.
 *
 * @param int $attachment_id ID del adjunto.
 * @return void
 */
function posu_webp_delete_sidecars( $attachment_id ) {
    $uploads = wp_get_upload_dir();
    $stored  = get_post_meta( $attachment_id, '_posu_webp_sidecars', true );

    if ( ! is_array( $stored ) ) {
        return;
    }

    $base = wp_normalize_path( trailingslashit( $uploads['basedir'] ) );

    foreach ( $stored as $relative ) {
        $path = wp_normalize_path( $base . ltrim( (string) $relative, '/\\' ) );

        if ( 0 === strpos( $path, $base ) && is_file( $path ) ) {
            wp_delete_file( $path );
        }
    }

    delete_post_meta( $attachment_id, '_posu_webp_sidecars' );
}

/**
 * Crea archivos .webp paralelos cuando se conservan los originales.
 *
 * @param array  $metadata      Metadatos del adjunto.
 * @param int    $attachment_id ID del adjunto.
 * @param string $context       Contexto de generación.
 * @return array
 */
function posu_webp_generate_sidecars( $metadata, $attachment_id, $context = '' ) {
    if ( ! posu_webp_runtime_active() ) {
        return $metadata;
    }

    $settings = posu_webp_get_settings();

    if ( empty( $settings['save_original'] ) ) {
        return $metadata;
    }

    posu_webp_delete_sidecars( $attachment_id );
    $created = array();

    foreach ( posu_webp_attachment_files( $attachment_id, $metadata ) as $source ) {
        $mime = wp_get_image_mime( $source );

        if ( ! in_array( $mime, array( 'image/jpeg', 'image/png', 'image/webp' ), true ) ) {
            continue;
        }

        if ( 'image/webp' === $mime && ! empty( $settings['ignore_webp'] ) ) {
            continue;
        }

        $destination = $source . '.webp';

        if ( is_file( $destination ) ) {
            wp_delete_file( $destination );
        }

        if ( posu_webp_create_file( $source, $destination, false ) ) {
            $relative = _wp_relative_upload_path( $destination );

            if ( $relative ) {
                $created[] = $relative;
            }
        }
    }

    if ( $created ) {
        update_post_meta( $attachment_id, '_posu_webp_sidecars', array_values( array_unique( $created ) ) );
    }

    return $metadata;
}
add_filter( 'wp_generate_attachment_metadata', 'posu_webp_generate_sidecars', 20, 3 );
add_action( 'delete_attachment', 'posu_webp_delete_sidecars', 5 );

/**
 * Aplica el ancho máximo configurado al escalado grande de WordPress.
 *
 * @param int|false $threshold Umbral actual.
 * @param array     $imagesize Dimensiones.
 * @return int|false
 */
function posu_webp_big_image_threshold( $threshold, $imagesize ) {
    if ( ! posu_webp_runtime_active() ) {
        return $threshold;
    }

    $settings = posu_webp_get_settings();

    if ( empty( $settings['resize_enabled'] ) ) {
        return $threshold;
    }

    return ! empty( $imagesize[0] ) && $imagesize[0] > absint( $settings['max_width'] )
        ? absint( $settings['max_width'] )
        : $threshold;
}
add_filter( 'big_image_size_threshold', 'posu_webp_big_image_threshold', 20, 2 );

/**
 * Mantiene la calidad elegida al crear tamaños WebP.
 *
 * @param int    $quality   Calidad propuesta.
 * @param string $mime_type Tipo MIME de salida.
 * @return int
 */
function posu_webp_editor_quality( $quality, $mime_type ) {
    if ( posu_webp_runtime_active() && 'image/webp' === $mime_type ) {
        return posu_webp_get_quality();
    }

    return $quality;
}
add_filter( 'wp_editor_set_quality', 'posu_webp_editor_quality', 20, 2 );

/**
 * Indica si deben entregarse los WebP paralelos en el frontend.
 *
 * @return bool
 */
function posu_webp_frontend_delivery_active() {
    $settings = posu_webp_get_settings();

    if ( ! posu_webp_runtime_active() || empty( $settings['save_original'] ) ) {
        return false;
    }

    if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
        return false;
    }

    return ! is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() );
}

/**
 * Cambia una URL local por su archivo paralelo si existe.
 *
 * @param string $url URL original.
 * @return string
 */
function posu_webp_sidecar_url( $url ) {
    if ( ! posu_webp_frontend_delivery_active() || ! is_string( $url ) || ! preg_match( '/\.(?:jpe?g|png)(?:\?.*)?$/i', $url ) ) {
        return $url;
    }

    $uploads  = wp_get_upload_dir();
    $base_url = untrailingslashit( $uploads['baseurl'] );
    $base_dir = wp_normalize_path( untrailingslashit( $uploads['basedir'] ) );
    $parts    = explode( '?', $url, 2 );
    $plain    = $parts[0];
    $query    = isset( $parts[1] ) ? '?' . $parts[1] : '';
    $relative = '';

    if ( 0 === stripos( set_url_scheme( $plain ), set_url_scheme( $base_url ) ) ) {
        $relative = substr( set_url_scheme( $plain ), strlen( set_url_scheme( $base_url ) ) );
    } else {
        $base_path = wp_parse_url( $base_url, PHP_URL_PATH );
        $url_path  = wp_parse_url( $plain, PHP_URL_PATH );

        if ( $base_path && $url_path && 0 === strpos( $url_path, $base_path ) ) {
            $relative = substr( $url_path, strlen( $base_path ) );
        }
    }

    if ( '' === $relative ) {
        return $url;
    }

    $path = wp_normalize_path( $base_dir . '/' . ltrim( rawurldecode( $relative ), '/' ) );

    if ( 0 !== strpos( $path, $base_dir . '/' ) || ! is_file( $path . '.webp' ) ) {
        return $url;
    }

    return $plain . '.webp' . $query;
}

/**
 * Sustituye la URL principal de un adjunto.
 *
 * @param string $url URL del adjunto.
 * @return string
 */
function posu_webp_filter_attachment_url( $url ) {
    return posu_webp_sidecar_url( $url );
}
add_filter( 'wp_get_attachment_url', 'posu_webp_filter_attachment_url', 20 );

/**
 * Sustituye la URL devuelta para un tamaño concreto.
 *
 * @param array|false $image Datos de imagen.
 * @return array|false
 */
function posu_webp_filter_image_src( $image ) {
    if ( is_array( $image ) && ! empty( $image[0] ) ) {
        $image[0] = posu_webp_sidecar_url( $image[0] );
    }

    return $image;
}
add_filter( 'wp_get_attachment_image_src', 'posu_webp_filter_image_src', 20 );

/**
 * Sustituye cada candidato de srcset.
 *
 * @param array $sources Candidatos.
 * @return array
 */
function posu_webp_filter_srcset( $sources ) {
    if ( ! is_array( $sources ) ) {
        return $sources;
    }

    foreach ( $sources as &$source ) {
        if ( ! empty( $source['url'] ) ) {
            $source['url'] = posu_webp_sidecar_url( $source['url'] );
        }
    }
    unset( $source );

    return $sources;
}
add_filter( 'wp_calculate_image_srcset', 'posu_webp_filter_srcset', 20 );

/**
 * Evita alterar la vista de edición de Elementor.
 *
 * @return bool
 */
function posu_webp_is_elementor_editor() {
    if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\\Elementor\\Plugin' ) ) {
        return false;
    }

    $plugin = \Elementor\Plugin::$instance;

    return ( isset( $plugin->editor ) && $plugin->editor->is_edit_mode() )
        || ( isset( $plugin->preview ) && $plugin->preview->is_preview_mode() );
}

/**
 * Sustituye URLs locales presentes directamente en el HTML final.
 *
 * @param string $html Documento generado.
 * @return string
 */
function posu_webp_replace_html_urls( $html ) {
    if ( ! is_string( $html ) || '' === $html ) {
        return $html;
    }

    return preg_replace_callback(
        '~(?:(?:https?:)?//[^\s\"\'<>(),]+|/[^\s\"\'<>(),]+)\.(?:jpe?g|png)(?:\?[^\s\"\'<>(),]*)?~i',
        static function ( $matches ) {
            return posu_webp_sidecar_url( $matches[0] );
        },
        $html
    );
}

/**
 * Inicia la sustitución final, incluida la imagen de fondo de constructores.
 *
 * @return void
 */
function posu_webp_start_delivery_buffer() {
    if ( ! posu_webp_frontend_delivery_active() || is_feed() || posu_webp_is_elementor_editor() ) {
        return;
    }

    ob_start( 'posu_webp_replace_html_urls' );
}
add_action( 'template_redirect', 'posu_webp_start_delivery_buffer', 0 );

/**
 * Renderiza el panel del módulo en Ajustes.
 *
 * @param array $settings Ajustes WebP.
 * @return void
 */
function posu_render_webp_compress_settings( $settings ) {
    $supported = posu_webp_is_supported();
    $conflict  = posu_webp_has_quickwebp_conflict();
    $qualities = array(
        'low' => array(
            'title'       => posu_t( 'Baja', 'Low' ),
            'description' => posu_t( 'Menor tamaño', 'Smallest size' ),
            'value'       => 50,
        ),
        'medium' => array(
            'title'       => posu_t( 'Media', 'Medium' ),
            'description' => posu_t( 'Buen equilibrio', 'Good balance' ),
            'value'       => 60,
        ),
        'high' => array(
            'title'       => posu_t( 'Alta', 'High' ),
            'description' => posu_t( 'Buena calidad y tamaño', 'Good quality and size' ),
            'value'       => 75,
            'recommended' => true,
        ),
        'extra_high' => array(
            'title'       => posu_t( 'Extra alta', 'Extra High' ),
            'description' => posu_t( 'Máxima calidad', 'Maximum quality' ),
            'value'       => 90,
        ),
    );
    ?>
    <div class="posu-webp-settings posu-field-full" data-posu-webp-settings>
        <div class="posu-webp-status <?php echo $supported && ! $conflict ? 'is-ready' : 'is-warning'; ?>">
            <span class="dashicons <?php echo $supported && ! $conflict ? 'dashicons-yes-alt' : 'dashicons-warning'; ?>" aria-hidden="true"></span>
            <div>
                <strong>
                    <?php
                    echo esc_html(
                        $conflict
                            ? posu_t( 'Hay otro optimizador WebP activo', 'Another WebP optimizer is active' )
                            : ( $supported
                                ? posu_t( 'El servidor admite WebP', 'The server supports WebP' )
                                : posu_t( 'El servidor no puede crear WebP', 'The server cannot create WebP' ) )
                    );
                    ?>
                </strong>
                <p>
                    <?php
                    echo esc_html(
                        $conflict
                            ? posu_t( 'Desactive QuickWebP para evitar procesar cada imagen dos veces. Mientras exista el conflicto, este módulo permanecerá en pausa.', 'Deactivate QuickWebP to avoid processing every image twice. This module remains paused while the conflict exists.' )
                            : ( $supported
                                ? posu_t( 'Las imágenes nuevas se procesan localmente con el editor de WordPress. No se usa AVIF ni se envían archivos a servicios externos.', 'New images are processed locally with the WordPress image editor. AVIF is not used and files are not sent to external services.' )
                                : posu_t( 'Active WebP en GD o Imagick desde el alojamiento antes de usar esta función.', 'Enable WebP in GD or Imagick with your hosting provider before using this feature.' ) )
                    );
                    ?>
                </p>
            </div>
        </div>

        <section class="posu-webp-section" aria-labelledby="posu-webp-quality-title">
            <div class="posu-webp-section-heading">
                <h3 id="posu-webp-quality-title"><?php echo esc_html( posu_t( 'Calidad de imagen', 'Image quality' ) ); ?></h3>
                <p><?php echo esc_html( posu_t( 'Elija el equilibrio entre peso y detalle visual.', 'Choose the balance between file size and visual detail.' ) ); ?></p>
            </div>
            <fieldset class="posu-webp-quality-grid">
                <legend class="screen-reader-text"><?php echo esc_html( posu_t( 'Calidad WebP', 'WebP quality' ) ); ?></legend>
                <?php foreach ( $qualities as $key => $quality ) : ?>
                    <label>
                        <input type="radio" name="posu_settings[webp][quality]" value="<?php echo esc_attr( $key ); ?>" <?php checked( $settings['quality'], $key ); ?>>
                        <span>
                            <?php if ( ! empty( $quality['recommended'] ) ) : ?>
                                <em><?php echo esc_html( posu_t( 'Recomendado', 'Recommended' ) ); ?></em>
                            <?php endif; ?>
                            <strong><?php echo esc_html( $quality['title'] ); ?></strong>
                            <small><?php echo esc_html( $quality['description'] ); ?></small>
                            <b><?php echo esc_html( $quality['value'] ); ?>%</b>
                        </span>
                    </label>
                <?php endforeach; ?>
            </fieldset>
        </section>

        <section class="posu-webp-section" aria-labelledby="posu-webp-conversion-title">
            <div class="posu-webp-section-heading">
                <h3 id="posu-webp-conversion-title"><?php echo esc_html( posu_t( 'Conversión', 'Conversion' ) ); ?></h3>
                <p><?php echo esc_html( posu_t( 'Decida qué conservar al subir imágenes nuevas.', 'Choose what to preserve when uploading new images.' ) ); ?></p>
            </div>
            <div class="posu-webp-toggle-grid">
                <div class="posu-webp-toggle-card">
                    <div>
                        <strong><?php echo esc_html( posu_t( 'No recomprimir WebP', 'Do not recompress WebP' ) ); ?></strong>
                        <p><?php echo esc_html( posu_t( 'Omite imágenes que ya están en el formato WebP.', 'Skips images that are already in WebP format.' ) ); ?></p>
                    </div>
                    <label class="posu-switch">
                        <span class="screen-reader-text"><?php echo esc_html( posu_t( 'No recomprimir WebP', 'Do not recompress WebP' ) ); ?></span>
                        <input type="checkbox" name="posu_settings[webp][ignore_webp]" value="1" <?php checked( ! empty( $settings['ignore_webp'] ) ); ?>>
                        <span class="posu-switch-track" aria-hidden="true"><span></span></span>
                    </label>
                </div>
                <div class="posu-webp-toggle-card">
                    <div>
                        <strong><?php echo esc_html( posu_t( 'Conservar imágenes originales', 'Save original images' ) ); ?></strong>
                        <p><?php echo esc_html( posu_t( 'Guarda el archivo original y crea copias WebP paralelas para el frontend.', 'Keeps the original file and creates WebP sidecars for the frontend.' ) ); ?></p>
                    </div>
                    <label class="posu-switch">
                        <span class="screen-reader-text"><?php echo esc_html( posu_t( 'Conservar imágenes originales', 'Save original images' ) ); ?></span>
                        <input type="checkbox" name="posu_settings[webp][save_original]" value="1" <?php checked( ! empty( $settings['save_original'] ) ); ?> data-posu-webp-save-original>
                        <span class="posu-switch-track" aria-hidden="true"><span></span></span>
                    </label>
                </div>
            </div>
            <div
                class="posu-webp-guidance"
                data-posu-webp-guidance
                data-replace-text="<?php echo esc_attr( posu_t( 'El archivo subido se sustituye por WebP. La biblioteca y el frontend usarán directamente el archivo convertido.', 'The uploaded file is replaced with WebP. The media library and frontend will use the converted file directly.' ) ); ?>"
                data-preserve-text="<?php echo esc_attr( posu_t( 'El original se conserva. Se crea un WebP paralelo para cada tamaño y se entrega automáticamente en el frontend.', 'The original is preserved. A WebP sidecar is created for every size and delivered automatically on the frontend.' ) ); ?>"
            >
                <span class="dashicons dashicons-info-outline" aria-hidden="true"></span>
                <div>
                    <strong><?php echo esc_html( posu_t( 'Modo actual', 'Current mode' ) ); ?></strong>
                    <p data-posu-webp-guidance-text></p>
                    <small><?php echo esc_html( posu_t( 'Estos ajustes solo procesan imágenes nuevas; no modifican automáticamente la biblioteca existente.', 'These settings only process new images; they do not automatically modify the existing media library.' ) ); ?></small>
                </div>
            </div>
        </section>

        <section class="posu-webp-section" aria-labelledby="posu-webp-resize-title" data-posu-webp-resize>
            <div class="posu-webp-section-heading">
                <h3 id="posu-webp-resize-title"><?php echo esc_html( posu_t( 'Redimensionar', 'Resize' ) ); ?></h3>
                <p><?php echo esc_html( posu_t( 'Limita las imágenes muy grandes durante la subida.', 'Limits oversized images during upload.' ) ); ?></p>
            </div>
            <div class="posu-webp-inline-setting">
                <div>
                    <strong><?php echo esc_html( posu_t( 'Redimensionar imágenes', 'Resize images' ) ); ?></strong>
                    <p><?php echo esc_html( posu_t( 'WordPress conserva la proporción de la imagen.', 'WordPress preserves the image proportions.' ) ); ?></p>
                </div>
                <label class="posu-switch">
                    <span class="screen-reader-text"><?php echo esc_html( posu_t( 'Redimensionar imágenes', 'Resize images' ) ); ?></span>
                    <input type="checkbox" name="posu_settings[webp][resize_enabled]" value="1" <?php checked( ! empty( $settings['resize_enabled'] ) ); ?> data-posu-webp-resize-toggle>
                    <span class="posu-switch-track" aria-hidden="true"><span></span></span>
                </label>
            </div>
            <div class="posu-webp-max-width">
                <label for="posu-webp-max-width"><?php echo esc_html( posu_t( 'Ancho máximo', 'Maximum width' ) ); ?></label>
                <div class="posu-number-control">
                    <input id="posu-webp-max-width" type="number" name="posu_settings[webp][max_width]" value="<?php echo esc_attr( $settings['max_width'] ); ?>" min="320" max="10000" step="10" data-posu-webp-max-width>
                    <span>px</span>
                </div>
            </div>
        </section>

        <section class="posu-webp-section" aria-labelledby="posu-webp-filename-title" data-posu-webp-filename>
            <div class="posu-webp-section-heading">
                <h3 id="posu-webp-filename-title"><?php echo esc_html( posu_t( 'Nombres de archivo', 'File names' ) ); ?></h3>
                <p><?php echo esc_html( posu_t( 'Elimina espacios, apóstrofes y acentos para crear URLs limpias.', 'Removes spaces, apostrophes, and accents to create clean URLs.' ) ); ?></p>
            </div>
            <div class="posu-webp-inline-setting">
                <div>
                    <strong><?php echo esc_html( posu_t( 'Limpiar nombres al subir', 'Clean names on upload' ) ); ?></strong>
                    <p><?php echo esc_html( posu_t( 'Solo afecta a archivos nuevos; no renombra la biblioteca existente.', 'Only affects new files; it does not rename the existing library.' ) ); ?></p>
                </div>
                <label class="posu-switch">
                    <span class="screen-reader-text"><?php echo esc_html( posu_t( 'Limpiar nombres al subir', 'Clean names on upload' ) ); ?></span>
                    <input type="checkbox" name="posu_settings[webp][cleanup_filename]" value="1" <?php checked( ! empty( $settings['cleanup_filename'] ) ); ?> data-posu-webp-filename-toggle>
                    <span class="posu-switch-track" aria-hidden="true"><span></span></span>
                </label>
            </div>
            <div class="posu-webp-filename-preview" data-posu-webp-filename-preview>
                <label for="posu-webp-filename-example"><?php echo esc_html( posu_t( 'Pruebe un nombre', 'Try a file name' ) ); ?></label>
                <input id="posu-webp-filename-example" type="text" value="Men's Summer Shoes - Limited Edition 2026.jpg" maxlength="160" data-posu-webp-filename-input>
                <div class="posu-webp-filename-results">
                    <div>
                        <small><?php echo esc_html( posu_t( 'Nombre original', 'Original name' ) ); ?></small>
                        <output data-posu-webp-filename-original></output>
                    </div>
                    <div>
                        <small><?php echo esc_html( posu_t( 'Nombre limpio', 'Clean name' ) ); ?></small>
                        <output data-posu-webp-filename-clean></output>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php
}

