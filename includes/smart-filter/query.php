<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function posu_sf_query_id( $id ) {
    return 'posu_smart_filter_' . $id;
}

function posu_sf_grid_id( $value ) {
    return is_string( $value ) && preg_match( '/^[A-Za-z0-9_-]{1,80}$/D', $value ) ? $value : '';
}

function posu_sf_target( $value ) {
    return is_string( $value ) && preg_match( '/^elementor:[a-z0-9]{1,40}$/D', $value ) ? $value : posu_sf_grid_id( $value );
}

function posu_sf_grid_targets() {
    $targets = $_GET['posusf_grid'] ?? array();
    return is_array( $targets ) ? array_filter( array_map( 'posu_sf_target', array_slice( $targets, 0, 20, true ) ) ) : array();
}

function posu_sf_loop_template_id( $widget ) {
    if ( 'loop-grid' !== $widget->get_name() ) { return 0; }
    $skin = $widget->get_settings( '_skin' );
    if ( 'product' !== $skin && ( 'post' !== $skin || ! in_array( $widget->get_settings( 'post_query_post_type' ), array( 'product', 'current_query' ), true ) ) ) {
        return 0;
    }
    return absint( $widget->get_settings_for_display( 'template_id' ) );
}

function posu_sf_grid_group( $widget ) {
    if ( 'loop-grid' !== $widget->get_name() || ! in_array( $widget->get_settings( '_skin' ), array( 'product', 'post' ), true ) ) { return 0; }
    $targets = posu_sf_grid_targets();
    $target = posu_sf_grid_id( $widget->get_settings_for_display( '_element_id' ) );
    $id = array_search( 'elementor:' . $widget->get_id(), $targets, true );
    if ( false === $id && $target ) { $id = array_search( $target, $targets, true ); }
    if ( is_int( $id ) && $id > 0 && posu_sf_group( $id ) ) {
        return $id;
    }
    if ( 'product' !== $widget->get_settings( '_skin' ) ) { return 0; }
    $query_id = $widget->get_settings( 'product_query_query_id' );
    $id = is_string( $query_id ) && preg_match( '/^posu_smart_filter_([1-9][0-9]*)$/D', $query_id, $match ) ? absint( $match[1] ) : 0;
    return isset( $targets[ $id ] ) ? 0 : $id;
}

function posu_sf_choices( $source ) {
    switch ( $source ) {
        case 'stock':
            return array(
                'instock' => posu_t( 'En stock', 'In stock' ),
                'onbackorder' => posu_t( 'Disponible para reserva', 'Available on backorder' ),
                'outofstock' => posu_t( 'Agotado', 'Out of stock' ),
            );
        case 'sort':
            return array(
                'newest' => posu_t( 'Más recientes', 'Newest' ),
                'price_asc' => posu_t( 'Precio de menor a mayor', 'Price low to high' ),
                'price_desc' => posu_t( 'Precio de mayor a menor', 'Price high to low' ),
                'popular' => posu_t( 'Más vendidos', 'Best selling' ),
                'rating' => posu_t( 'Mejor valorados', 'Top rated' ),
                'title' => posu_t( 'Nombre de A a Z', 'Name A to Z' ),
            );
        case 'rating':
            return array( 4 => posu_t( '4 estrellas o más', '4 stars and above' ), 3 => posu_t( '3 estrellas o más', '3 stars and above' ), 2 => posu_t( '2 estrellas o más', '2 stars and above' ), 1 => posu_t( '1 estrella o más', '1 star and above' ) );
    }
    return array();
}

function posu_sf_amount( $value ) {
    if ( ! is_string( $value ) || ! preg_match( '/^\d{1,15}(?:[.,]\d{1,6})?$/D', $value ) ) { return ''; }
    return str_replace( ',', '.', $value );
}

function posu_sf_values( $id, $rows ) {
    $raw = $_GET['posusf'][ $id ] ?? array();
    $raw = is_array( $raw ) ? wp_unslash( $raw ) : array();
    $values = array();
    foreach ( $rows as $key => $row ) {
        $source = $row['source'];
        $input = $raw[ $key ] ?? '';
        if ( 'price' === $source ) {
            $range = array(
                'min' => posu_sf_amount( $input['min'] ?? '' ),
                'max' => posu_sf_amount( $input['max'] ?? '' ),
            );
            if ( 'slider' === $row['mode'] && array_filter( $range, 'strlen' ) && ( $bounds = posu_sf_price_bounds() ) ) {
                foreach ( $range as &$amount ) {
                    if ( '' === $amount ) { continue; }
                    if ( (float) $amount < (float) $bounds['min'] ) { $amount = $bounds['min']; }
                    if ( (float) $amount > (float) $bounds['max'] ) { $amount = $bounds['max']; }
                }
                unset( $amount );
            }
            $values[ $key ] = $range;
        } elseif ( posu_sf_is_terms( $source ) ) {
            $terms = posu_sf_term_ids( $input, $row['multiple'] ? 100 : 1 );
            $values[ $key ] = $row['limit_terms'] ? array_values( array_intersect( $terms, $row['terms'] ) ) : $terms;
        } elseif ( is_string( $input ) ) {
            if ( 'search' === $source ) {
                $values[ $key ] = wp_html_excerpt( sanitize_text_field( $input ), 120 );
            } elseif ( 'sale' === $source && '1' === $input ) {
                $values[ $key ] = '1';
            } elseif ( array_key_exists( $input, posu_sf_choices( $source ) ) ) {
                $values[ $key ] = $input;
            }
        }
    }
    return $values;
}

function posu_sf_filter_query( $query, $values, $rows ) {
    $tax = array();
    $lookup = array();
    foreach ( $values as $key => $value ) {
        if ( '' === $value || array() === $value ) { continue; }
        $source = $rows[ $key ]['source'];
        switch ( $source ) {
            case 'search':
                $query->set( 's', trim( $query->get( 's' ) . ' ' . $value ) );
                break;
            case 'price':
                if ( '' !== $value['min'] || '' !== $value['max'] ) { $lookup['price'] = $value; }
                break;
            case 'sort':
                if ( 'newest' === $value ) {
                    $query->set( 'orderby', array( 'date' => 'DESC', 'ID' => 'DESC' ) );
                } elseif ( 'title' === $value ) {
                    $query->set( 'orderby', array( 'title' => 'ASC', 'ID' => 'ASC' ) );
                } else {
                    $lookup['sort'] = $value;
                }
                break;
            case 'stock':
            case 'rating':
            case 'sale':
                $lookup[ $source ] = $value;
                break;
            default:
                $tax[] = array( 'taxonomy' => $source, 'field' => 'term_id', 'terms' => $value, 'include_children' => is_taxonomy_hierarchical( $source ) );
                break;
        }
    }
    if ( $tax ) {
        $existing = $query->get( 'tax_query' );
        if ( is_array( $existing ) && $existing ) { array_unshift( $tax, $existing ); }
        $query->set( 'tax_query', array( 'relation' => 'AND' ) + $tax );
    }
    if ( $lookup ) {
        $query->set( 'suppress_filters', false );
        $query->set( '_posu_sf_lookup', $lookup );
    }
}

// Match WooCommerce catalog range semantics for variable products.
add_filter( 'posts_clauses', static function( $clauses, $query ) {
    $lookup = $query->get( '_posu_sf_lookup' );
    if ( ! is_array( $lookup ) || ! $lookup || ! posu_sf_enabled() ) { return $clauses; }
    global $wpdb;
    $clauses['join'] .= " LEFT JOIN {$wpdb->wc_product_meta_lookup} AS posu_sf_product ON {$wpdb->posts}.ID = posu_sf_product.product_id ";
    if ( isset( $lookup['price'] ) ) {
        $min = posu_sf_amount( $lookup['price']['min'] ?? '' );
        $max = posu_sf_amount( $lookup['price']['max'] ?? '' );
        if ( '' !== $min && '' !== $max && (float) $min > (float) $max ) { list( $min, $max ) = array( $max, $min ); }
        if ( '' !== $min ) { $clauses['where'] .= $wpdb->prepare( ' AND posu_sf_product.max_price >= %f', $min ); }
        if ( '' !== $max ) { $clauses['where'] .= $wpdb->prepare( ' AND posu_sf_product.min_price <= %f', $max ); }
    }
    if ( isset( $lookup['stock'] ) ) { $clauses['where'] .= $wpdb->prepare( ' AND posu_sf_product.stock_status = %s', $lookup['stock'] ); }
    if ( isset( $lookup['rating'] ) ) { $clauses['where'] .= $wpdb->prepare( ' AND posu_sf_product.average_rating >= %d', $lookup['rating'] ); }
    if ( isset( $lookup['sale'] ) ) { $clauses['where'] .= ' AND posu_sf_product.onsale = 1'; }
    $sort = array(
        'price_asc'  => 'posu_sf_product.min_price ASC, posu_sf_product.product_id ASC',
        'price_desc' => 'posu_sf_product.max_price DESC, posu_sf_product.product_id DESC',
        'popular'    => 'posu_sf_product.total_sales DESC, posu_sf_product.product_id DESC',
        'rating'     => 'posu_sf_product.average_rating DESC, posu_sf_product.rating_count DESC, posu_sf_product.product_id DESC',
    );
    $clauses['orderby'] = $sort[ $lookup['sort'] ?? '' ] ?? $clauses['orderby'];
    return $clauses;
}, 100, 2 );

add_action( 'elementor/element/loop-grid/section_query/before_section_end', static function( $widget ) {
    if ( ! posu_sf_enabled() ) { return; }
    // The product skin reserves this query key internally but does not expose a control for it.
    if ( $widget->get_controls( 'product_query_query_id' ) ) { return; }
    $widget->add_control( 'product_query_query_id', array(
        'label' => 'Smart Filter',
        'type' => \Elementor\Controls_Manager::SELECT,
        'options' => posu_sf_group_options( true ),
        'condition' => array( '_skin' => 'product' ),
        'description' => posu_t( 'Selecciona el mismo grupo en el widget Smart Filter de esta página.', 'Select the same group in the Smart Filter widget on this page.' ),
    ) );
} );

// Product Loop Grid queries have two entry points in Elementor. Both keep the original query.
add_action( 'elementor/frontend/widget/before_render', static function( $widget ) {
    if ( ! posu_sf_enabled() ) { return; }
    $template = posu_sf_loop_template_id( $widget );
    if ( $template ) { $widget->add_render_attribute( '_wrapper', 'data-posu-sf-template', $template ); }
    $id = posu_sf_grid_group( $widget );
    if ( $id && posu_sf_group( $id ) ) {
        $widget->add_render_attribute( '_wrapper', 'data-posu-sf-grid', $id );
    }
} );

function posu_sf_elementor_args( $args, $widget ) {
    if ( ! $widget || ! posu_sf_enabled() || ! in_array( 'product', (array) ( $args['post_type'] ?? '' ), true ) ) { return $args; }
    $id = posu_sf_grid_group( $widget );
    if ( ! $id || ! ( $rows = posu_sf_group( $id ) ) ) { return $args; }
    $query = new WP_Query();
    $query->query_vars = $args;
    posu_sf_filter_query( $query, posu_sf_values( $id, $rows ), $rows );
    return $query->query_vars;
}
add_filter( 'elementor/query/query_args', 'posu_sf_elementor_args', 100, 2 );

// The Current Query hook lacks a widget argument, so use the widget currently rendering.
function posu_sf_current_widget( $widget = null, $done = false ) {
    static $widgets = array();
    if ( $done ) { unset( $widgets[ spl_object_id( $widget ) ] ); }
    elseif ( $widget && posu_sf_enabled() ) { $widgets[ spl_object_id( $widget ) ] = $widget; }
    return end( $widgets );
}
add_action( 'elementor/frontend/widget/before_render', 'posu_sf_current_widget', 1 );
add_action( 'elementor/frontend/widget/after_render', static function( $widget ) { posu_sf_current_widget( $widget, true ); } );
add_filter( 'elementor/query/get_query_args/current_query', static function( $args ) {
    return posu_sf_elementor_args( $args, posu_sf_current_widget() );
}, 100 );

add_action( 'elementor/query/query_results', static function( $query, $widget ) {
    if ( ! posu_sf_enabled() || 'loop-grid' !== $widget->get_name() ||
        ! in_array( 'product', (array) $query->get( 'post_type' ), true ) ) { return; }
    $widget->add_render_attribute( '_wrapper', 'data-posu-sf-count', max( $query->found_posts, $query->post_count ), true );
}, 100, 2 );

add_filter( 'elementor/frontend/widget/should_render', static function( $render, $widget ) {
    return $render || ( posu_sf_enabled() && ( posu_sf_loop_template_id( $widget ) || posu_sf_group( posu_sf_grid_group( $widget ) ) ) );
}, 1, 2 );

// Elementor's previous/next links do not copy custom filter parameters.
add_filter( 'elementor/posts/wp_link_page', static function( $url ) {
    $groups = $_GET['posusf'] ?? array();
    if ( ! is_array( $groups ) || ! posu_sf_enabled() ) { return $url; }
    $state = array();
    foreach ( array_slice( array_keys( $groups ), 0, 20 ) as $id ) {
        if ( ! is_int( $id ) || $id < 1 ) { continue; }
        foreach ( posu_sf_values( $id, posu_sf_group( $id ) ) as $source => $value ) {
            if ( is_array( $value ) ) {
                $value = array_filter( $value, static function( $item ) { return '' !== $item; } );
            }
            if ( '' !== $value && array() !== $value ) { $state[ $id ][ $source ] = $value; }
        }
    }
    $params = array_filter( array( 'posusf' => $state, 'posusf_grid' => posu_sf_grid_targets() ) );
    return $params ? add_query_arg( urlencode_deep( $params ), $url ) : $url;
} );
