<?php

if ( ! defined( 'ABSPATH' ) ) { exit; }

class POSU_Elementor_Table_Text_Control extends Elementor\Base_Data_Control {
    public const TYPE = 'posu_table_text';
    private const PREFIX = 'posu-table-rich-v1:';

    public function get_type() { return self::TYPE; }

    public static function format( $value ) {
        // Match Figma's empty clipboard wrappers, including HTML-escaped copies.
        $figma_clipboard_span = '~(?:<|&(?:amp;)*lt;)span\s+data-(?:metadata|buffer)\s*=\s*(?:"|\'|&(?:amp;)*(?:quot|#0?39|#34);)(?:<|&(?:amp;)*lt;)!--\((figmeta|figma)\)[A-Za-z0-9+/=\s]*\(/\1\)--(?:>|&(?:amp;)*gt;)(?:"|\'|&(?:amp;)*(?:quot|#0?39|#34);)(?:>|&(?:amp;)*gt;)\s*(?:<|&(?:amp;)*lt;)/span\s*(?:>|&(?:amp;)*gt;)~i';
        $value = preg_replace( $figma_clipboard_span, '', (string) $value ) ?? (string) $value;
        if ( 0 !== strpos( $value, self::PREFIX ) ) {
            return esc_html( $value );
        }

        return wp_kses( substr( $value, strlen( self::PREFIX ) ), array(
            'b' => array(), 'i' => array(), 'u' => array(), 'br' => array(),
        ) );
    }

    public function content_template() {
        $buttons = array(
            'bold' => array( posu_t( 'Negrita', 'Bold' ), posu_t( 'N', 'B' ) ),
            'italic' => array( posu_t( 'Cursiva', 'Italic' ), posu_t( 'C', 'I' ) ),
            'underline' => array( posu_t( 'Subrayado', 'Underline' ), posu_t( 'S', 'U' ) ),
        );
        ?>
        <div class="elementor-control-field posu-table-text-field">
            <# if ( data.show_label !== false ) { #>
                <span class="elementor-control-title">{{ data.label }}</span>
            <# } #>
            <# if ( data.show_formatting !== false ) { #>
                <div class="posu-table-text-buttons" role="group" aria-label="<# if ( data.show_image ) { #><?php echo esc_attr( posu_t( 'Herramientas de la celda', 'Cell tools' ) ); ?><# } else { #><?php echo esc_attr( posu_t( 'Formato del texto', 'Text formatting' ) ); ?><# } #>">
                    <?php foreach ( $buttons as $command => $button ) : ?>
                        <button type="button" class="posu-table-text-button" data-format="<?php echo esc_attr( $command ); ?>" aria-pressed="false" aria-label="<?php echo esc_attr( $button[0] ); ?>" title="<?php echo esc_attr( $button[0] ); ?>"><?php echo esc_html( $button[1] ); ?></button>
                    <?php endforeach; ?>
                    <# if ( data.show_image ) { #>
                        <button type="button" class="posu-table-text-button posu-table-image-choose"
                                data-add="<?php echo esc_attr( posu_t( 'Añadir imagen', 'Add image' ) ); ?>"
                                data-replace="<?php echo esc_attr( posu_t( 'Cambiar imagen', 'Replace image' ) ); ?>"
                                data-insert="<?php echo esc_attr( posu_t( 'Usar imagen', 'Use image' ) ); ?>"
                                aria-label="<?php echo esc_attr( posu_t( 'Añadir imagen', 'Add image' ) ); ?>"
                                title="<?php echo esc_attr( posu_t( 'Añadir imagen', 'Add image' ) ); ?>">
                            <i class="eicon-image" aria-hidden="true"></i>
                        </button>
                    <# } #>
                </div>
            <# } #>
            <div class="posu-table-text-input" contenteditable="true" role="textbox" aria-label="{{ data.label }}" aria-multiline="true" style="--posu-text-lines: {{ data.rows || 2 }}"></div>
            <# if ( data.show_image ) { #>
                <div class="posu-table-image-preview" hidden>
                    <img alt="">
                    <button type="button" class="posu-table-image-remove"><?php echo esc_html( posu_t( 'Quitar imagen', 'Remove image' ) ); ?></button>
                </div>
            <# } #>
        </div>
        <?php
    }
}
